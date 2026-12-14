<?php

namespace Database\Seeders;

use App\Enums\TipeKriteria;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Data SIMULASI untuk mencoba aplikasi.
 *
 * Skor kriteria mengikuti "bobot awal untuk keperluan simulasi" di proposal bagian 1.7.
 * Nilai alternatif dan harga adalah angka karangan, bukan hasil uji.
 * Ganti lewat halaman admin setelah data kuesioner dan pengujian tersedia.
 */
class SpkSimulasiSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarKriteria = [
            ['kode' => 'C1', 'nama' => 'Akurasi dan kualitas kode', 'tipe' => TipeKriteria::Benefit, 'satuan' => 'skala 1–5', 'skor' => 5, 'sumber_data' => 'Uji soal kelompok'],
            ['kode' => 'C2', 'nama' => 'Kualitas penjelasan', 'tipe' => TipeKriteria::Benefit, 'satuan' => 'skala 1–5', 'skor' => 4, 'sumber_data' => 'Uji soal kelompok'],
            ['kode' => 'C3', 'nama' => 'Biaya', 'tipe' => TipeKriteria::Cost, 'satuan' => 'ribu Rp/bulan', 'skor' => 4, 'sumber_data' => 'Harga resmi paket berbayar termurah'],
            ['kode' => 'C4', 'nama' => 'Aksesibilitas', 'tipe' => TipeKriteria::Benefit, 'satuan' => 'skala 1–5', 'skor' => 3, 'sumber_data' => 'Kuesioner mahasiswa'],
            ['kode' => 'C5', 'nama' => 'Dukungan IDE dan bahasa pemrograman', 'tipe' => TipeKriteria::Benefit, 'satuan' => 'skala 1–5', 'skor' => 2, 'sumber_data' => 'Dokumentasi resmi'],
            ['kode' => 'C6', 'nama' => 'Waktu respons', 'tipe' => TipeKriteria::Cost, 'satuan' => 'detik', 'skor' => 2, 'sumber_data' => 'Uji soal kelompok'],
        ];

        $daftarAlternatif = [
            ['kode' => 'A1', 'nama' => 'ChatGPT', 'keterangan' => 'Asisten percakapan serbaguna'],
            ['kode' => 'A2', 'nama' => 'Claude', 'keterangan' => 'Asisten percakapan serbaguna'],
            ['kode' => 'A3', 'nama' => 'Google Gemini', 'keterangan' => 'Asisten percakapan serbaguna'],
            ['kode' => 'A4', 'nama' => 'GitHub Copilot', 'keterangan' => 'Terintegrasi di editor kode'],
            ['kode' => 'A5', 'nama' => 'Microsoft Copilot', 'keterangan' => 'Terintegrasi ekosistem Microsoft'],
        ];

        /** Urutan nilai: C1, C2, C3, C4, C5, C6. */
        $matriksX = [
            'A1' => [4, 4, 320, 5, 3, 8],
            'A2' => [4, 4, 320, 3, 3, 9],
            'A3' => [4, 4, 300, 4, 3, 7],
            'A4' => [4, 3, 160, 3, 5, 5],
            'A5' => [3, 3, 320, 4, 2, 9],
        ];

        $kriteria = collect($daftarKriteria)->map(fn (array $data): Kriteria => Kriteria::create($data));

        foreach ($daftarAlternatif as $data) {
            $alternatif = Alternatif::create($data);

            foreach ($kriteria as $urutan => $itemKriteria) {
                Penilaian::create([
                    'alternatif_id' => $alternatif->id,
                    'kriteria_id' => $itemKriteria->id,
                    'nilai' => $matriksX[$alternatif->kode][$urutan],
                ]);
            }
        }
    }
}
