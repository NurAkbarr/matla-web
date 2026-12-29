<?php

namespace App\Services;

class PromoQuizService
{
    public const ADMIN_WHATSAPP_NUMBER = '6287784538820';

    /**
     * Skala Predikat Nilai (Skala HSI):
     * 100     -> Mumtaz Murtafi'
     * 90-99   -> Mumtaz
     * 80-89   -> Jayyid Jiddan
     * 70-79   -> Jayyid
     * 50-69   -> Maqbul
     * 1-49    -> Rasib
     * 0       -> Ghayyib
     */
    public static function predicateForScore(int $score): string
    {
        $score = max(0, min(100, $score));

        return match (true) {
            $score === 100 => "Mumtaz Murtafi'",
            $score >= 90 => 'Mumtaz',
            $score >= 80 => 'Jayyid Jiddan',
            $score >= 70 => 'Jayyid',
            $score >= 50 => 'Maqbul',
            $score >= 1 => 'Rasib',
            default => 'Ghayyib',
        };
    }

    /**
     * Visual styling metadata for each HSI predicate medal.
     */
    public static function predicateMeta(int $score): array
    {
        $predicate = self::predicateForScore($score);

        return match ($predicate) {
            "Mumtaz Murtafi'" => [
                'predicate' => $predicate,
                'tagline' => 'MasyaAllah, capaian sempurna! Pemahaman Anda sangat kokoh.',
                'medal_bg' => 'bg-[#FEF7E6]',
                'medal_border' => 'border-[#E8C15A]',
                'medal_ring' => 'ring-[#FCA900]/25',
                'medal_text' => 'text-[#7C4D00]',
                'badge_class' => 'ui-badge-success',
            ],
            'Mumtaz' => [
                'predicate' => $predicate,
                'tagline' => 'Sangat istimewa! Bekal pemahaman Anda sudah sangat baik.',
                'medal_bg' => 'bg-[#ECF7F0]',
                'medal_border' => 'border-[#86C9A1]',
                'medal_ring' => 'ring-[#006837]/20',
                'medal_text' => 'text-[#0B4F30]',
                'badge_class' => 'ui-badge-success',
            ],
            'Jayyid Jiddan' => [
                'predicate' => $predicate,
                'tagline' => 'Sangat baik! Tinggal sedikit pendalaman lagi menuju sempurna.',
                'medal_bg' => 'bg-[#ECF7F0]',
                'medal_border' => 'border-[#B7DEC6]',
                'medal_ring' => 'ring-[#157347]/15',
                'medal_text' => 'text-[#0F5132]',
                'badge_class' => 'ui-badge-success',
            ],
            'Jayyid' => [
                'predicate' => $predicate,
                'tagline' => 'Baik! Dasar pemahaman sudah terbentuk dan siap ditingkatkan.',
                'medal_bg' => 'bg-[#EEF4FB]',
                'medal_border' => 'border-[#B6CEE9]',
                'medal_ring' => 'ring-[#1D4678]/15',
                'medal_text' => 'text-[#1D4678]',
                'badge_class' => 'ui-badge-dsn',
            ],
            'Maqbul' => [
                'predicate' => $predicate,
                'tagline' => 'Cukup baik. Simak pembahasan di bawah untuk memperkuat konsepnya.',
                'medal_bg' => 'bg-[#FEF7E6]',
                'medal_border' => 'border-[#F2D694]',
                'medal_ring' => 'ring-[#D97706]/15',
                'medal_text' => 'text-[#854D0E]',
                'badge_class' => 'ui-badge-warning',
            ],
            'Rasib' => [
                'predicate' => $predicate,
                'tagline' => 'Jangan berkecil hati. Pembahasan lengkap di bawah siap membantu Anda belajar.',
                'medal_bg' => 'bg-[#FEF2F2]',
                'medal_border' => 'border-[#F5C2C2]',
                'medal_ring' => 'ring-[#DC2626]/15',
                'medal_text' => 'text-[#B42318]',
                'badge_class' => 'ui-badge-danger',
            ],
            default => [
                'predicate' => 'Ghayyib',
                'tagline' => 'Langkah awal yang baik untuk mulai belajar secara terarah dari dasar.',
                'medal_bg' => 'bg-[#F2F5F3]',
                'medal_border' => 'border-[#C6D0CA]',
                'medal_ring' => 'ring-[#5F7068]/15',
                'medal_text' => 'text-[#43524B]',
                'badge_class' => 'ui-badge-neutral',
            ],
        };
    }

    public static function allPredicatesOrder(): array
    {
        return [
            "Mumtaz Murtafi'",
            'Mumtaz',
            'Jayyid Jiddan',
            'Jayyid',
            'Maqbul',
            'Rasib',
            'Ghayyib',
        ];
    }

    public static function buildAdminWhatsAppUrl(string $quizTitle, int $score, string $predicate): string
    {
        $text = "Assalamu'alaikum Admin Matla Islamic Academy.\n\n"
            . "Saya baru saja mengikuti quiz \"{$quizTitle}\" dengan hasil:\n"
            . "- Nilai: {$score}\n"
            . "- Predikat: {$predicate}\n\n"
            . "Saya ingin berkonsultasi mengenai program studi dan pendaftaran mahasiswa baru di MATLA. Mohon informasinya, terima kasih.";

        return 'https://wa.me/' . self::ADMIN_WHATSAPP_NUMBER . '?text=' . rawurlencode($text);
    }

    public static function buildShareWhatsAppUrl(string $quizTitle, int $score, string $predicate, string $quizUrl): string
    {
        $text = "Saya baru saja mencoba quiz \"{$quizTitle}\" di Matla Islamic Academy dan meraih predikat {$predicate} (Nilai {$score}).\n\n"
            . "Yuk uji pemahaman Anda juga di sini:\n{$quizUrl}";

        return 'https://wa.me/?text=' . rawurlencode($text);
    }
}
