<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PromoQuiz;
use App\Models\PromoQuizAttempt;
use App\Models\PromoQuizQuestion;
use App\Services\PromoQuizExcelService;
use App\Services\PromoQuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminPromoQuizController extends Controller
{
    public function index(Request $request)
    {
        if (!PromoQuiz::tablesReady()) {
            return view('backend.admin.promo_quiz.index', [
                'tablesReady' => false,
                'quizzes' => collect(),
                'search' => '',
                'statusFilter' => 'all',
            ]);
        }

        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $quizzes = PromoQuiz::query()
            ->withCount(['questions', 'attempts'])
            ->withAvg('attempts', 'score')
            ->when($statusFilter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($statusFilter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('topic', 'LIKE', "%{$search}%")
                        ->orWhere('promo_tagline', 'LIKE', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured_home')
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('backend.admin.promo_quiz.index', [
            'tablesReady' => true,
            'quizzes' => $quizzes,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create()
    {
        if (!PromoQuiz::tablesReady()) {
            return redirect()->route('backend.admin.promo-quiz.index');
        }

        $existingTopics = PromoQuiz::query()
            ->select('topic')
            ->distinct()
            ->orderBy('topic')
            ->pluck('topic');

        return view('backend.admin.promo_quiz.create', [
            'quiz' => new PromoQuiz([
                'estimated_minutes' => 3,
                'is_active' => true,
                'is_featured_home' => false,
            ]),
            'existingTopics' => $existingTopics,
        ]);
    }

    public function store(Request $request)
    {
        if (!PromoQuiz::tablesReady()) {
            return redirect()->route('backend.admin.promo-quiz.index');
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:100'],
            'promo_tagline' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured_home' => ['nullable', 'boolean'],
        ]);

        $topic = trim($validated['topic']);
        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '' || strtoupper($title) === 'N/A') {
            $title = "Sejauh Mana Pemahaman {$topic} Anda?";
        }

        $isFeatured = $request->boolean('is_featured_home');
        $isActive = $request->boolean('is_active');

        $quiz = DB::transaction(function () use ($validated, $title, $topic, $isActive, $isFeatured) {
            if ($isFeatured) {
                PromoQuiz::query()->update(['is_featured_home' => false]);
            }

            return PromoQuiz::create([
                'title' => $title,
                'slug' => PromoQuiz::generateUniqueSlug($title),
                'topic' => $topic,
                'promo_tagline' => $validated['promo_tagline'],
                'description' => $validated['description'] ?? null,
                'estimated_minutes' => (int) $validated['estimated_minutes'],
                'is_active' => $isActive,
                'is_featured_home' => $isFeatured,
                'created_by' => Auth::id(),
            ]);
        });

        PromoQuiz::clearLandingCache();

        return redirect()
            ->route('backend.admin.promo-quiz.questions', $quiz)
            ->with('success', 'Quiz berhasil dibuat. Silakan tambahkan soal-soalnya di bawah ini.');
    }

    public function edit(PromoQuiz $quiz)
    {
        $existingTopics = PromoQuiz::query()
            ->select('topic')
            ->distinct()
            ->orderBy('topic')
            ->pluck('topic');

        return view('backend.admin.promo_quiz.edit', [
            'quiz' => $quiz,
            'existingTopics' => $existingTopics,
        ]);
    }

    public function update(Request $request, PromoQuiz $quiz)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:100'],
            'promo_tagline' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured_home' => ['nullable', 'boolean'],
        ]);

        $topic = trim($validated['topic']);
        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '' || strtoupper($title) === 'N/A') {
            $title = "Sejauh Mana Pemahaman {$topic} Anda?";
        }

        $isFeatured = $request->boolean('is_featured_home');
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($quiz, $validated, $title, $topic, $isActive, $isFeatured) {
            if ($isFeatured) {
                PromoQuiz::where('id', '!=', $quiz->id)->update(['is_featured_home' => false]);
            }

            $slug = $quiz->title !== $title
                ? PromoQuiz::generateUniqueSlug($title, $quiz->id)
                : $quiz->slug;

            $quiz->update([
                'title' => $title,
                'slug' => $slug,
                'topic' => $topic,
                'promo_tagline' => $validated['promo_tagline'],
                'description' => $validated['description'] ?? null,
                'estimated_minutes' => (int) $validated['estimated_minutes'],
                'is_active' => $isActive,
                'is_featured_home' => $isFeatured,
            ]);
        });

        PromoQuiz::clearLandingCache();

        return redirect()
            ->route('backend.admin.promo-quiz.index')
            ->with('success', 'Perubahan quiz berhasil disimpan.');
    }

    public function destroy(PromoQuiz $quiz)
    {
        $quiz->delete();

        return redirect()
            ->route('backend.admin.promo-quiz.index')
            ->with('success', 'Quiz beserta seluruh soal dan riwayatnya telah dihapus.');
    }

    public function toggleActive(PromoQuiz $quiz)
    {
        $quiz->update(['is_active' => !$quiz->is_active]);

        return back()->with('success', $quiz->is_active ? 'Quiz diaktifkan.' : 'Quiz dinonaktifkan.');
    }

    public function setFeatured(PromoQuiz $quiz)
    {
        DB::transaction(function () use ($quiz) {
            PromoQuiz::query()->update(['is_featured_home' => false]);
            $quiz->update([
                'is_featured_home' => true,
                'is_active' => true,
            ]);
        });

        PromoQuiz::clearLandingCache();

        return back()->with('success', "Quiz \"{$quiz->title}\" ditetapkan sebagai quiz utama di Landing Page.");
    }

    public function questions(PromoQuiz $quiz)
    {
        $questions = $quiz->questions()->get();
        $nextOrder = ((int) $questions->max('sort_order')) + 1;

        return view('backend.admin.promo_quiz.questions', [
            'quiz' => $quiz,
            'questions' => $questions,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function storeQuestion(Request $request, PromoQuiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => ['required', 'string', 'max:2000'],
            'option_a' => ['required', 'string', 'max:500'],
            'option_b' => ['required', 'string', 'max:500'],
            'option_c' => ['required', 'string', 'max:500'],
            'option_d' => ['required', 'string', 'max:500'],
            'correct_option' => ['required', 'in:a,b,c,d'],
            'explanation' => ['required', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $quiz->questions()->create($validated);

        return redirect()
            ->route('backend.admin.promo-quiz.questions', $quiz)
            ->with('success', 'Soal baru berhasil ditambahkan.');
    }

    public function updateQuestion(Request $request, PromoQuiz $quiz, PromoQuizQuestion $question)
    {
        abort_unless((int) $question->promo_quiz_id === (int) $quiz->id, 404);

        $validated = $request->validate([
            'question_text' => ['required', 'string', 'max:2000'],
            'option_a' => ['required', 'string', 'max:500'],
            'option_b' => ['required', 'string', 'max:500'],
            'option_c' => ['required', 'string', 'max:500'],
            'option_d' => ['required', 'string', 'max:500'],
            'correct_option' => ['required', 'in:a,b,c,d'],
            'explanation' => ['required', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $question->update($validated);

        return redirect()
            ->route('backend.admin.promo-quiz.questions', $quiz)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroyQuestion(PromoQuiz $quiz, PromoQuizQuestion $question)
    {
        abort_unless((int) $question->promo_quiz_id === (int) $quiz->id, 404);

        $question->delete();

        return redirect()
            ->route('backend.admin.promo-quiz.questions', $quiz)
            ->with('success', 'Soal berhasil dihapus.');
    }

    public function downloadQuestionTemplate(PromoQuizExcelService $excelService)
    {
        $spreadsheet = $excelService->buildTemplateSpreadsheet();

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'template-soal-quiz-matla.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importQuestions(Request $request, PromoQuiz $quiz, PromoQuizExcelService $excelService)
    {
        $validated = $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
            'import_mode' => ['required', 'in:append,replace'],
        ], [
            'excel_file.required' => 'Pilih file Excel terlebih dahulu.',
            'excel_file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
            'excel_file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $mode = $validated['import_mode'];
        $startingOrder = $mode === 'replace'
            ? 1
            : ((int) $quiz->questions()->max('sort_order')) + 1;

        try {
            $result = $excelService->parseAndValidate(
                $request->file('excel_file')->getRealPath(),
                $startingOrder
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal membaca file Excel import soal quiz: ' . $e->getMessage(), ['exception' => $e]);

            return redirect()
                ->route('backend.admin.promo-quiz.questions', $quiz)
                ->with('import_errors', [
                    'File tidak dapat dibaca. Pastikan formatnya benar (.xlsx, .xls, atau .csv) dan tidak terproteksi password.',
                ]);
        }

        if (!empty($result['errors'])) {
            $errors = $result['errors'];
            if (count($errors) > 15) {
                $remaining = count($errors) - 15;
                $errors = array_slice($errors, 0, 15);
                $errors[] = "Dan {$remaining} kesalahan lainnya. Perbaiki file lalu unggah ulang.";
            }

            return redirect()
                ->route('backend.admin.promo-quiz.questions', $quiz)
                ->with('import_errors', $errors);
        }

        $now = now();
        $payloads = array_map(function (array $row) use ($quiz, $now) {
            return [
                'promo_quiz_id' => $quiz->id,
                'question_text' => $row['question_text'],
                'option_a' => $row['option_a'],
                'option_b' => $row['option_b'],
                'option_c' => $row['option_c'],
                'option_d' => $row['option_d'],
                'correct_option' => $row['correct_option'],
                'explanation' => $row['explanation'],
                'sort_order' => $row['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $result['rows']);

        DB::transaction(function () use ($quiz, $mode, $payloads) {
            if ($mode === 'replace') {
                $quiz->questions()->delete();
            }

            PromoQuizQuestion::insert($payloads);
        });

        PromoQuiz::clearLandingCache();

        $count = count($payloads);
        $message = $mode === 'replace'
            ? "Berhasil mengganti seluruh soal dengan {$count} soal baru dari Excel."
            : "Berhasil mengimpor {$count} soal baru dari Excel.";

        return redirect()
            ->route('backend.admin.promo-quiz.questions', $quiz)
            ->with('success', $message);
    }

    public function attempts(Request $request)
    {
        if (!PromoQuiz::tablesReady()) {
            return view('backend.admin.promo_quiz.attempts', [
                'tablesReady' => false,
                'quizzes' => collect(),
                'attempts' => collect(),
                'selectedQuizId' => '',
                'selectedPredicate' => '',
                'stats' => [
                    'total' => 0,
                    'avg_score' => 0,
                    'avg_duration' => 0,
                    'today' => 0,
                ],
                'predicateDistribution' => [],
            ]);
        }

        $selectedQuizId = (string) $request->query('quiz_id', '');
        $selectedPredicate = (string) $request->query('predicate', '');

        $quizzes = PromoQuiz::query()->orderBy('title')->get(['id', 'title', 'topic']);

        $baseQuery = PromoQuizAttempt::query()
            ->when($selectedQuizId !== '', fn ($q) => $q->where('promo_quiz_id', (int) $selectedQuizId));

        $totalAttempts = (clone $baseQuery)->count();
        $avgScore = $totalAttempts > 0 ? round((float) (clone $baseQuery)->avg('score'), 1) : 0;
        $avgDuration = $totalAttempts > 0 ? (int) round((float) (clone $baseQuery)->avg('duration_seconds')) : 0;
        $todayAttempts = (clone $baseQuery)->whereDate('completed_at', today())->count();

        $rawDistribution = (clone $baseQuery)
            ->selectRaw('predicate, COUNT(*) as total')
            ->groupBy('predicate')
            ->pluck('total', 'predicate')
            ->toArray();

        $predicateDistribution = [];
        foreach (PromoQuizService::allPredicatesOrder() as $pred) {
            $count = (int) ($rawDistribution[$pred] ?? 0);
            $predicateDistribution[] = [
                'predicate' => $pred,
                'count' => $count,
                'percent' => $totalAttempts > 0 ? round(($count / $totalAttempts) * 100, 1) : 0,
            ];
        }

        $attempts = (clone $baseQuery)
            ->with('quiz:id,title,slug,topic')
            ->when($selectedPredicate !== '', fn ($q) => $q->where('predicate', $selectedPredicate))
            ->latest('completed_at')
            ->paginate(20)
            ->withQueryString();

        return view('backend.admin.promo_quiz.attempts', [
            'tablesReady' => true,
            'quizzes' => $quizzes,
            'attempts' => $attempts,
            'selectedQuizId' => $selectedQuizId,
            'selectedPredicate' => $selectedPredicate,
            'stats' => [
                'total' => $totalAttempts,
                'avg_score' => $avgScore,
                'avg_duration' => $avgDuration,
                'today' => $todayAttempts,
            ],
            'predicateDistribution' => $predicateDistribution,
        ]);
    }
}
