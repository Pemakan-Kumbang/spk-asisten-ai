<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlternatifRequest;
use App\Models\Alternatif;
use App\Services\SawService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Kelola data alternatif (asisten AI) oleh admin.
 */
class AlternatifController extends Controller
{
    /**
     * Daftar alternatif.
     */
    public function index(): View
    {
        return view('admin.alternatif.index', [
            'daftarAlternatif' => Alternatif::query()->orderBy('id')->get(),
            'minimal' => SawService::MINIMAL_ALTERNATIF,
        ]);
    }

    /**
     * Form tambah alternatif.
     */
    public function create(): View
    {
        return view('admin.alternatif.create', ['alternatif' => new Alternatif]);
    }

    /**
     * Simpan alternatif baru, lalu arahkan ke tabel penilaian untuk mengisi nilainya.
     */
    public function store(AlternatifRequest $request): RedirectResponse
    {
        $alternatif = Alternatif::create($request->validated());

        return redirect()->route('admin.penilaian.edit')
            ->with('status', "Alternatif {$alternatif->nama} ditambahkan. Isi nilainya di tabel ini.");
    }

    /**
     * Form ubah alternatif.
     */
    public function edit(Alternatif $alternatif): View
    {
        return view('admin.alternatif.edit', ['alternatif' => $alternatif]);
    }

    /**
     * Simpan perubahan alternatif.
     */
    public function update(AlternatifRequest $request, Alternatif $alternatif): RedirectResponse
    {
        $alternatif->update($request->validated());

        return redirect()->route('admin.alternatif.index')
            ->with('status', "Alternatif {$alternatif->nama} diperbarui.");
    }

    /**
     * Hapus alternatif beserta semua nilainya.
     */
    public function destroy(Alternatif $alternatif): RedirectResponse
    {
        $alternatif->delete();

        return redirect()->route('admin.alternatif.index')
            ->with('status', "Alternatif {$alternatif->nama} dihapus.");
    }
}
