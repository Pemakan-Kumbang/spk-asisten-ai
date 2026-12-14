<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenilaianRequest;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Mengisi matriks keputusan X: nilai setiap alternatif pada setiap kriteria.
 */
class PenilaianController extends Controller
{
    /**
     * Tabel isian nilai.
     */
    public function edit(): View
    {
        $nilaiTersimpan = [];

        foreach (Penilaian::all() as $penilaian) {
            $nilaiTersimpan[$penilaian->alternatif_id][$penilaian->kriteria_id] = $penilaian->nilai;
        }

        return view('admin.penilaian.edit', [
            'daftarKriteria' => Kriteria::query()->orderBy('id')->get(),
            'daftarAlternatif' => Alternatif::query()->orderBy('id')->get(),
            'nilaiTersimpan' => $nilaiTersimpan,
        ]);
    }

    /**
     * Simpan semua nilai sekaligus. Baris atau kolom yang id-nya tidak ada diabaikan.
     */
    public function update(PenilaianRequest $request): RedirectResponse
    {
        $idAlternatif = Alternatif::query()->pluck('id')->map(fn ($id): int => (int) $id)->all();
        $idKriteria = Kriteria::query()->pluck('id')->map(fn ($id): int => (int) $id)->all();

        foreach ($request->validated('nilai') as $alternatifId => $baris) {
            if (! in_array((int) $alternatifId, $idAlternatif, true)) {
                continue;
            }

            foreach ($baris as $kriteriaId => $nilai) {
                if (! in_array((int) $kriteriaId, $idKriteria, true)) {
                    continue;
                }

                Penilaian::updateOrCreate(
                    ['alternatif_id' => (int) $alternatifId, 'kriteria_id' => (int) $kriteriaId],
                    ['nilai' => $nilai],
                );
            }
        }

        return redirect()->route('admin.penilaian.edit')->with('status', 'Nilai tersimpan.');
    }
}
