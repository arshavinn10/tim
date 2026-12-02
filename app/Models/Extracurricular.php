<?php

namespace App\Models;

final class Extracurricular
{
    public function __construct(
        public readonly string $slug,
        public readonly string $title,
        public readonly string $text,
    ) {
    }

    /**
     * @return array<int, self>
     */
    public static function all(): array
    {
        return [
            new self('paskibra', 'PASKIBRA', 'Membentuk karakter disiplin, tanggung jawab, dan jiwa kepemimpinan.'),
            new self('tahfidz', 'TAHFIDZ', 'Membangun generasi Qurani yang berakhlak dan berprestasi.'),
            new self('pramuka', 'PRAMUKA', 'Melatih kemandirian, kecakapan hidup, dan kerja sama.'),
            new self('pmr', 'PMR', 'Belajar kepedulian, kesehatan, dan pertolongan pertama.'),
            new self('kir', 'KIR', 'Mengembangkan budaya riset dan karya ilmiah siswa.'),
            new self('english-club', 'ENGLISH CLUB', 'Meningkatkan kemampuan komunikasi bahasa Inggris.'),
            new self('basket', 'BASKET', 'Membangun kebugaran, strategi, dan sportivitas.'),
            new self('voli', 'VOLI', 'Melatih kekompakan, konsentrasi, dan semangat juang.'),
        ];
    }

    public static function findBySlug(string $slug): ?self
    {
        foreach (self::all() as $extracurricular) {
            if ($extracurricular->slug === $slug) {
                return $extracurricular;
            }
        }

        return null;
    }
}
