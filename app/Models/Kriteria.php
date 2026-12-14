<?php

namespace App\Models;

use App\Enums\TipeKriteria;
use Database\Factories\KriteriaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Kriteria penilaian (C1–C6).
 *
 * Kolom skor berisi rata-rata tingkat kepentingan dari kuesioner (skala 1–5).
 * Bobot tidak disimpan, tetapi dihitung otomatis: w = skor / jumlah semua skor.
 */
#[Fillable(['kode', 'nama', 'tipe', 'satuan', 'skor', 'sumber_data'])]
class Kriteria extends Model
{
    /** @use HasFactory<KriteriaFactory> */
    use HasFactory;

    /**
     * Nama tabel ditulis langsung karena kata Indonesia tidak dijamakkan dengan "s".
     */
    protected $table = 'kriteria';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipe' => TipeKriteria::class,
            'skor' => 'float',
        ];
    }

    /**
     * Semua nilai alternatif pada kriteria ini.
     *
     * @return HasMany<Penilaian, $this>
     */
    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
