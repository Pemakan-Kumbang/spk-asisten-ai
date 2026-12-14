<?php

namespace Database\Seeders;

use App\Enums\TipeKriteria;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Data ASLI dari kuesioner mahasiswa PTI dan SI (10–11 Desember 2026).
 *
 * 30 respons masuk, 6 dikeluarkan karena nilai kepentingannya sama di semua kriteria,
 * sehingga dipakai 24 respons valid.
 *
 * Setiap angka ditulis sebagai "jumlah jawaban / jumlah responden" agar bisa dicocokkan
 * dengan sheet Rekap di spreadsheet verifikasi.
 * - Skor kriteria: jumlah tingkat kepentingan dari 24 responden, dibagi 24.
 * - Nilai alternatif: jumlah penilaian dari responden yang pernah memakai asisten AI tersebut,
 *   dibagi jumlah penilainya (ChatGPT 24, Claude 18, Google Gemini 19, GitHub Copilot 8, Microsoft Copilot 6).
 */
class KuesionerSeeder extends Seeder
{
    use WithoutModelEvents;

    private const SUMBER_DATA = 'Kuesioner mahasiswa PTI dan SI (24 responden valid)';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarKriteria = [
            ['kode' => 'C1', 'nama' => 'Akurasi dan kualitas kode', 'tipe' => TipeKriteria::Benefit, 'skor' => 93 / 24],
            ['kode' => 'C2', 'nama' => 'Kualitas penjelasan', 'tipe' => TipeKriteria::Benefit, 'skor' => 99 / 24],
            ['kode' => 'C3', 'nama' => 'Biaya', 'tipe' => TipeKriteria::Cost, 'skor' => 97 / 24],
            ['kode' => 'C4', 'nama' => 'Aksesibilitas', 'tipe' => TipeKriteria::Benefit, 'skor' => 101 / 24],
            ['kode' => 'C5', 'nama' => 'Dukungan IDE dan bahasa pemrograman', 'tipe' => TipeKriteria::Benefit, 'skor' => 99 / 24],
            ['kode' => 'C6', 'nama' => 'Waktu respons', 'tipe' => TipeKriteria::Cost, 'skor' => 101 / 24],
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
            'A1' => [83 / 24, 91 / 24, 79 / 24, 89 / 24, 82 / 24, 80 / 24],
            'A2' => [70 / 18, 69 / 18, 71 / 18, 69 / 18, 73 / 18, 63 / 18],
            'A3' => [64 / 19, 67 / 19, 57 / 19, 74 / 19, 75 / 19, 65 / 19],
            'A4' => [29 / 8, 28 / 8, 27 / 8, 28 / 8, 31 / 8, 31 / 8],
            'A5' => [22 / 6, 21 / 6, 23 / 6, 24 / 6, 22 / 6, 23 / 6],
        ];

        $kriteria = collect($daftarKriteria)->map(fn (array $data): Kriteria => Kriteria::create([
            ...$data,
            'satuan' => 'skala 1–5',
            'sumber_data' => self::SUMBER_DATA,
        ]));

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
