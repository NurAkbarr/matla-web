<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PromoQuiz extends Model
{
    use HasFactory;

    public const LANDING_CACHE_KEY = 'home_featured_promo_quiz';
    public const TABLES_READY_CACHE_KEY = 'promo_quiz_tables_ready';

    protected $table = 'promo_quizzes';

    protected $fillable = [
        'title',
        'slug',
        'topic',
        'promo_tagline',
        'description',
        'estimated_minutes',
        'is_active',
        'is_featured_home',
        'created_by',
    ];

    protected $casts = [
        'estimated_minutes' => 'integer',
        'is_active' => 'boolean',
        'is_featured_home' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearLandingCache());
        static::deleted(fn () => static::clearLandingCache());
    }

    public static function clearLandingCache(): void
    {
        Cache::forget(self::LANDING_CACHE_KEY);
    }

    public static function tablesReady(): bool
    {
        try {
            if (Cache::get(self::TABLES_READY_CACHE_KEY) === true) {
                return true;
            }

            $ready = Schema::hasTable('promo_quizzes')
                && Schema::hasTable('promo_quiz_questions')
                && Schema::hasTable('promo_quiz_attempts');

            if ($ready) {
                Cache::put(self::TABLES_READY_CACHE_KEY, true, 3600);
            }

            return $ready;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'quiz-matla';
        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public static function getLandingFeatured(): ?self
    {
        if (!static::tablesReady()) {
            return null;
        }

        $payload = Cache::remember(self::LANDING_CACHE_KEY, 1800, function () {
            $query = static::query()
                ->where('is_active', true)
                ->whereHas('questions')
                ->withCount('questions')
                ->with(['questions' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);

            $featured = (clone $query)
                ->where('is_featured_home', true)
                ->latest('updated_at')
                ->first() ?? $query->latest('created_at')->first();

            if (!$featured) {
                return false;
            }

            return [
                'quiz' => $featured->getRawOriginal(),
                'questions_count' => (int) $featured->questions_count,
                'questions' => $featured->questions->map->getRawOriginal()->all(),
            ];
        });

        if (!is_array($payload) || empty($payload['quiz'])) {
            return null;
        }

        $quiz = (new static())->newFromBuilder($payload['quiz']);
        $quiz->setAttribute('questions_count', (int) ($payload['questions_count'] ?? 0));
        $quiz->setRelation('questions', PromoQuizQuestion::hydrate($payload['questions'] ?? []));

        return $quiz;
    }

    public function getDisplayTitleAttribute(): string
    {
        $title = trim((string) ($this->title ?? ''));

        if ($title !== '' && strtoupper($title) !== 'N/A') {
            return $title;
        }

        $topic = trim((string) ($this->topic ?? ''));

        return $topic !== ''
            ? "Sejauh Mana Pemahaman {$topic} Anda?"
            : 'Uji Pemahaman Anda Bersama Matla Islamic Academy';
    }

    public function questions(): HasMany
    {
        return $this->hasMany(PromoQuizQuestion::class, 'promo_quiz_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(PromoQuizAttempt::class, 'promo_quiz_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
