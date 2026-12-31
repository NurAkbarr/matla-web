<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoQuizQuestion extends Model
{
    use HasFactory;

    protected $table = 'promo_quiz_questions';

    protected $fillable = [
        'promo_quiz_id',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'explanation',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => PromoQuiz::clearLandingCache());
        static::deleted(fn () => PromoQuiz::clearLandingCache());
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(PromoQuiz::class, 'promo_quiz_id');
    }

    /**
     * Options array safe to expose to the client browser (excludes correct_option and explanation).
     */
    public function publicOptions(): array
    {
        return [
            'a' => $this->option_a,
            'b' => $this->option_b,
            'c' => $this->option_c,
            'd' => $this->option_d,
        ];
    }

    public function getOptionText(?string $key): ?string
    {
        if (!$key) {
            return null;
        }

        return match (strtolower($key)) {
            'a' => $this->option_a,
            'b' => $this->option_b,
            'c' => $this->option_c,
            'd' => $this->option_d,
            default => null,
        };
    }
}
