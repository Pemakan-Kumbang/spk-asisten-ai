<?php

namespace App\Enums;

/**
 * Jenis kriteria pada metode SAW.
 *
 * Benefit: semakin besar nilainya semakin baik (contoh: akurasi).
 * Cost: semakin kecil nilainya semakin baik (contoh: biaya, waktu respons).
 */
enum TipeKriteria: string
{
    case Benefit = 'benefit';
    case Cost = 'cost';

    /**
     * Label yang ditampilkan di halaman.
     */
    public function label(): string
    {
        return match ($this) {
            self::Benefit => 'Benefit',
            self::Cost => 'Cost',
        };
    }
}
