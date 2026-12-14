<?php

namespace App\Models;

use Database\Factories\AlternatifFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Alternatif yang dibandingkan, yaitu asisten AI (A1–A5).
 */
#[Fillable(['kode', 'nama', 'keterangan'])]
class Alternatif extends Model
{
    /** @use HasFactory<AlternatifFactory> */
    use HasFactory;

    /**
     * Nama tabel ditulis langsung karena kata Indonesia tidak dijamakkan dengan "s".
     */
    protected $table = 'alternatif';

    /**
     * Nilai alternatif ini pada setiap kriteria (isi matriks keputusan X).
     *
     * @return HasMany<Penilaian, $this>
     */
    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
