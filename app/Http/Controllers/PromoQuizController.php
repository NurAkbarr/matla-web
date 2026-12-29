<?php

namespace App\Http\Controllers;

use App\Models\PromoQuiz;
use App\Models\PromoQuizAttempt;
use App\Services\PromoQuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PromoQuizController extends Controller
{
    private const SESSION_COOLDOWN_SECONDS = 30;
    private const SESSION_MAX_ATTEMPTS_PER_QUIZ = 5;

    public function index(Request $request)
    {
        if (!PromoQuiz::tablesReady()) {
            return view('quiz.index', [
                'quizzes' => collect(),
                'topics' => collect(),
                'activeTopic' => '',
                'tablesReady' => false,
            ]);
        }

        $activeTopic = trim((string) $request->query('topik', ''));

        $allActive = PromoQuiz::query()
            ->where('is_active', true)
            ->whereHas('questions')
            ->withCount('questions')
            ->orderByDesc('is_featured_home')
            ->latest('updated_at')
            ->get();

        // Jika hanya ada 1 quiz aktif & tidak sedang memfilter topik, langsung arahkan ke halaman quiz
        if ($allActive->count() === 1 && $activeTopic === '') {
            return redirect()->route('quiz.show', $allActive->first()->slug);
        }

        $topics = $allActive->pluck('topic')->filter()->unique()->values();

        $quizzes = $activeTopic !== ''
            ? $allActive->filter(fn ($q) => mb_strtolower($q->topic) === mb_strtolower($activeTopic))->values()
            : $allActive;

        return view('quiz.index', [
            'quizzes' => $quizzes,
            'topics' => $topics,
            'activeTopic' => $activeTopic,
            'tablesReady' => true,
        ]);
    }

    public function show(string $slug, Request $request)
    {
        if (!PromoQuiz::tablesReady()) {
            return redirect()->route('quiz.index');
        }

        $quiz = PromoQuiz::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Hanya ambil kolom publik (TANPA correct_option dan TANPA explanation)
        $questions = $quiz->questions()
            ->select([
                'id',
                'promo_quiz_id',
                'question_text',
                'option_a',
                'option_b',
                'option_c',
                'option_d',
                'sort_order',
            ])
            ->get();

        if ($questions->isEmpty()) {
            return redirect()->route('quiz.index')->with('error', 'Quiz ini belum memiliki soal yang tersedia.');
        }

        // Catat waktu mulai di session server untuk perhitungan durasi akurat
        $startedKey = 'promo_quiz_started.' . $quiz->id;
        if (!$request->session()->has($startedKey)) {
            $request->session()->put($startedKey, now()->timestamp);
        }

        // Prefill jawaban Soal #1 jika peserta langsung mengklik opsi dari kartu interaktif di Landing Page
        $prefillAnswers = [];
        $initialStep = 0;
        $firstChoice = strtolower(trim((string) $request->query('q1', '')));
        if (in_array($firstChoice, ['a', 'b', 'c', 'd'], true)) {
            $firstQuestion = $questions->first();
            $prefillAnswers[(string) $firstQuestion->id] = $firstChoice;
            if ($questions->count() > 1) {
                $initialStep = 1; // Langsung lanjut ke Soal #2
            }
        }

        $clientQuestions = $questions->values()->map(fn ($q, $idx) => [
            'id' => $q->id,
            'number' => $idx + 1,
            'text' => $q->question_text,
            'options' => [
                ['key' => 'a', 'label' => 'A', 'text' => $q->option_a],
                ['key' => 'b', 'label' => 'B', 'text' => $q->option_b],
                ['key' => 'c', 'label' => 'C', 'text' => $q->option_c],
                ['key' => 'd', 'label' => 'D', 'text' => $q->option_d],
            ],
        ]);

        // Info batas pengerjaan & cooldown di session (untuk feedback yang jelas)
        $sessionAttempts = (int) $request->session()->get('promo_quiz_attempts.' . $quiz->id, 0);
        $lastSubmitAt = (int) $request->session()->get('promo_quiz_last_submit', 0);
        $cooldownRemaining = max(0, self::SESSION_COOLDOWN_SECONDS - (now()->timestamp - $lastSubmitAt));

        return view('quiz.take', [
            'quiz' => $quiz,
            'questions' => $questions,
            'clientQuestions' => $clientQuestions,
            'prefillAnswers' => $prefillAnswers,
            'initialStep' => $initialStep,
            'sessionAttempts' => $sessionAttempts,
            'maxSessionAttempts' => self::SESSION_MAX_ATTEMPTS_PER_QUIZ,
            'cooldownRemaining' => $cooldownRemaining,
        ]);
    }

    public function submit(string $slug, Request $request)
    {
        if (!PromoQuiz::tablesReady()) {
            return redirect()->route('quiz.index');
        }

        // 1. Proteksi Honeypot (field tersembunyi harus kosong)
        if (filled($request->input('website_url'))) {
            return redirect()->route('quiz.show', $slug)
                ->with('error', 'Permintaan tidak valid. Silakan coba lagi.');
        }

        $quiz = PromoQuiz::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with('questions')
            ->firstOrFail();

        if ($quiz->questions->isEmpty()) {
            return redirect()->route('quiz.index')->with('error', 'Quiz ini belum memiliki soal.');
        }

        // 2. Proteksi Cooldown antar submit per session
        $nowTs = now()->timestamp;
        $lastSubmitAt = (int) $request->session()->get('promo_quiz_last_submit', 0);
        if ($lastSubmitAt > 0 && ($nowTs - $lastSubmitAt) < self::SESSION_COOLDOWN_SECONDS) {
            $wait = self::SESSION_COOLDOWN_SECONDS - ($nowTs - $lastSubmitAt);
            return back()->withInput()->with('error', "Mohon tunggu {$wait} detik sebelum mengirimkan jawaban kembali.");
        }

        // 3. Proteksi batas pengerjaan per quiz per session
        $attemptsKey = 'promo_quiz_attempts.' . $quiz->id;
        $sessionAttempts = (int) $request->session()->get($attemptsKey, 0);
        if ($sessionAttempts >= self::SESSION_MAX_ATTEMPTS_PER_QUIZ) {
            return back()->with('error', 'Anda telah mencapai batas pengerjaan untuk quiz ini pada sesi saat ini. Silakan coba kembali nanti.');
        }

        // 4. Validasi jawaban seluruh soal
        $submittedAnswers = $request->input('answers', []);
        if (!is_array($submittedAnswers)) {
            return back()->with('error', 'Format jawaban tidak valid.');
        }

        $normalizedAnswers = [];
        $missingNumbers = [];
        $correctCount = 0;

        foreach ($quiz->questions->values() as $idx => $question) {
            $rawChoice = $submittedAnswers[$question->id] ?? $submittedAnswers[(string) $question->id] ?? null;
            $choice = is_string($rawChoice) ? strtolower(trim($rawChoice)) : null;

            if (!in_array($choice, ['a', 'b', 'c', 'd'], true)) {
                $missingNumbers[] = $idx + 1;
                continue;
            }

            $normalizedAnswers[(string) $question->id] = $choice;
            if ($choice === strtolower($question->correct_option)) {
                $correctCount++;
            }
        }

        if (!empty($missingNumbers)) {
            $list = implode(', ', $missingNumbers);
            return back()->withInput()->with('error', "Masih ada soal yang belum dijawab (Nomor {$list}). Lengkapi semua soal terlebih dahulu.");
        }

        // 5. Hitung durasi di server + hitung nilai & predikat HSI
        $startedKey = 'promo_quiz_started.' . $quiz->id;
        $startedAt = (int) $request->session()->get($startedKey, $nowTs - 10);
        $durationSeconds = max(1, min(3600, $nowTs - $startedAt));

        $totalQuestions = $quiz->questions->count();
        $score = (int) round(($correctCount / $totalQuestions) * 100);
        $predicate = PromoQuizService::predicateForScore($score);

        $token = Str::random(32);

        $attempt = PromoQuizAttempt::create([
            'promo_quiz_id' => $quiz->id,
            'result_token' => $token,
            'score' => $score,
            'predicate' => $predicate,
            'correct_count' => $correctCount,
            'total_questions' => $totalQuestions,
            'duration_seconds' => $durationSeconds,
            'answers_json' => $normalizedAnswers,
            'ip_hash' => hash('sha256', (string) $request->ip() . '|' . (string) config('app.key')),
            'session_id' => $request->session()->getId(),
            'completed_at' => now(),
        ]);

        // Update tracker anti-spam di session
        $request->session()->put('promo_quiz_last_submit', $nowTs);
        $request->session()->put($attemptsKey, $sessionAttempts + 1);
        $request->session()->forget($startedKey);

        return redirect()->route('quiz.result', [
            'slug' => $quiz->slug,
            'token' => $attempt->result_token,
        ]);
    }

    public function result(string $slug, string $token)
    {
        if (!PromoQuiz::tablesReady()) {
            return redirect()->route('quiz.index');
        }

        $quiz = PromoQuiz::query()
            ->where('slug', $slug)
            ->with('questions')
            ->firstOrFail();

        $attempt = PromoQuizAttempt::query()
            ->where('promo_quiz_id', $quiz->id)
            ->where('result_token', $token)
            ->firstOrFail();

        $answersMap = is_array($attempt->answers_json) ? $attempt->answers_json : [];

        $reviewItems = $quiz->questions->values()->map(function ($question, $idx) use ($answersMap) {
            $chosen = $answersMap[(string) $question->id] ?? null;
            $correct = strtolower($question->correct_option);

            return [
                'number' => $idx + 1,
                'question' => $question,
                'chosen' => $chosen,
                'correct' => $correct,
                'is_correct' => $chosen !== null && strtolower($chosen) === $correct,
                'options' => $question->publicOptions(),
            ];
        });

        $predicateMeta = PromoQuizService::predicateMeta($attempt->score);
        $quizUrl = route('quiz.show', $quiz->slug);
        $waAdminUrl = PromoQuizService::buildAdminWhatsAppUrl($quiz->title, $attempt->score, $attempt->predicate);
        $waShareUrl = PromoQuizService::buildShareWhatsAppUrl($quiz->title, $attempt->score, $attempt->predicate, $quizUrl);

        $otherQuizzes = PromoQuiz::query()
            ->where('is_active', true)
            ->where('id', '!=', $quiz->id)
            ->whereHas('questions')
            ->withCount('questions')
            ->latest('updated_at')
            ->take(3)
            ->get();

        return view('quiz.result', [
            'quiz' => $quiz,
            'attempt' => $attempt,
            'reviewItems' => $reviewItems,
            'predicateMeta' => $predicateMeta,
            'waAdminUrl' => $waAdminUrl,
            'waShareUrl' => $waShareUrl,
            'otherQuizzes' => $otherQuizzes,
        ]);
    }
}
