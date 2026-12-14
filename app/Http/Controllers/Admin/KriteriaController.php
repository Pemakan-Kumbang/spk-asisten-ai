<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TipeKriteria;
use App\Http\Controllers\Controller;
use App\Http\Requests\KriteriaRequest;
use App\Models\Kriteria;
use App\Services\SawService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Kelola kriteria dan skor kepentingannya oleh admin.
 */
class KriteriaController extends Controller
{
    /**
     * Daftar kriteria beserta bobot yang dihitung dari skor.
     */
    public function index(): View
    {
        $daftarKriteria = Kriteria::query()->orderBy('id')->get();

        return view('admin.kriteria.index', [
            'daftarKriteria' => $daftarKriteria,
            'totalSkor' => $daftarKriteria->sum('skor'),
            'minimal' => SawService::MINIMAL_KRITERIA,
        ]);
    }

    /**
     * Form tambah kriteria.
     */
    public function create(): View
    {
        return view('admin.kriteria.create', [
            'kriteria' => new Kriteria(['tipe' => TipeKriteria::Benefit, 'skor' => 3]),
            'daftarTipe' => TipeKriteria::cases(),
        ]);
    }

    /**
     * Simpan kriteria baru, lalu arahkan ke tabel penilaian untuk mengisi nilainya.
     */
    public function store(KriteriaRequest $request): RedirectResponse
    {
        $kriteria = Kriteria::create($request->validated());

        return redirect()->route('admin.penilaian.edit')
            ->with('status', "Kriteria {$kriteria->kode} ditambahkan. Isi nilai semua alternatif pada kriteria ini.");
    }

    /**
     * Form ubah kriteria.
     */
    public function edit(Kriteria $kriteria): View
    {
        return view('admin.kriteria.edit', [
            'kriteria' => $kriteria,
            'daftarTipe' => TipeKriteria::cases(),
        ]);
    }

    /**
     * Simpan perubahan kriteria.
     */
    public function update(KriteriaRequest $request, Kriteria $kriteria): RedirectResponse
    {
        $kriteria->update($request->validated());

        return redirect()->route('admin.kriteria.index')
            ->with('status', "Kriteria {$kriteria->kode} diperbarui.");
    }

    /**
     * Hapus kriteria beserta semua nilainya.
     */
    public function destroy(Kriteria $kriteria): RedirectResponse
    {
        $kriteria->delete();

        return redirect()->route('admin.kriteria.index')
            ->with('status', "Kriteria {$kriteria->kode} dihapus.");
    }
}
