<?php

namespace App\Http\Controllers;

use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman untuk mahasiswa (tanpa login): rekomendasi, atur bobot sendiri, dan detail perhitungan.
 */
class RekomendasiController extends Controller
{
    public function __construct(private SawService $sawService) {}

    /**
     * Peringkat dengan bobot acuan dari kuesioner.
     */
    public function index(): View
    {
        $data = $this->sawService->hitungDariDatabase();

        return view('rekomendasi.index', $data + [
            'ringkasan' => $this->sawService->ringkasan($data),
        ]);
    }

    /**
     * Mahasiswa mengatur skor kepentingan sendiri. Data di database tidak berubah.
     */
    public function simulasi(Request $request): View
    {
        $skorPengguna = $this->skorDariRequest($request);

        return view('rekomendasi.simulasi', $this->sawService->hitungDariDatabase($skorPengguna) + [
            'skorPengguna' => $skorPengguna,
        ]);
    }

    /**
     * Semua langkah SAW dalam bentuk tabel, untuk dicocokkan dengan spreadsheet.
     */
    public function perhitungan(Request $request): View
    {
        $skorPengguna = $this->skorDariRequest($request);

        return view('rekomendasi.perhitungan', $this->sawService->hitungDariDatabase($skorPengguna) + [
            'skorPengguna' => $skorPengguna,
        ]);
    }

    /**
     * Membaca skor kepentingan dari URL, misalnya ?skor[C3]=5. Setiap skor harus 1 sampai 5.
     *
     * @return array<string, float>
     */
    private function skorDariRequest(Request $request): array
    {
        $validated = $request->validate([
            'skor' => ['nullable', 'array'],
            'skor.*' => ['numeric', 'between:1,5'],
        ]);

        return array_map('floatval', $validated['skor'] ?? []);
    }
}
