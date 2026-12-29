<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoQuizAttempt extends Model
{
    use HasFactory;

    protected $table = 'promo_quiz_attempts';

    protected $fillable = [
        'promo_quiz_id',
        'result_token',
        'score',
        'predicate',
        'correct_count',
        'total_questions',
        'duration_seconds',
        'answers_json',
        'ip_hash',
        'session_id',
        'completed_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'correct_count' => 'integer',
        'total_questions' => 'integer',
        'duration_seconds' => 'integer',
        'answers_json' => 'array',
        'completed_at' => 'datetime',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(PromoQuiz::class, 'promo_quiz_id');
    }

    public function getDurationFormattedAttribute(): string
    {
        $seconds = max(0, (int) $this->duration_seconds);
        $mins = intdiv($seconds, 60);
        $secs = $seconds % 60;

        if ($mins === 0) {
            return $secs . ' detik';
        }

        return $secs > 0 ? "{$mins} menit {$secs} detik" : "{$mins} menit";
    }
}
