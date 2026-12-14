<?php

namespace App\Services;

use App\Enums\TipeKriteria;
use App\Models\Alternatif;
use App\Models\Kriteria;

/**
 * Perhitungan metode Simple Additive Weighting (SAW).
 *
 * Langkah:
 * 1. Bobot: w = skor kriteria / jumlah semua skor.
 * 2. Normalisasi matriks X menjadi R. Benefit: r = x / max kolom. Cost: r = min kolom / x.
 * 3. Nilai preferensi: V = jumlah (w × r) untuk setiap alternatif.
 * 4. Peringkat: urutkan V dari yang terbesar.
 *
 * Bentuk data yang dipakai:
 * - kriteria: list<array{kode: string, nama: string, tipe: TipeKriteria, skor: float}>
 * - alternatif: list<array{kode: string, nama: string}>
 * - nilai: array<kode alternatif, array<kode kriteria, float>>
 */
class SawService
{
    public const MINIMAL_ALTERNATIF = 3;

    public const MINIMAL_KRITERIA = 4;

    /**
     * Mengambil data dari database lalu menjalankan perhitungan SAW.
     *
     * @param  array<string, float>  $skorPengguna  skor pengganti per kode kriteria, dipakai fitur "Atur bobot sendiri"
     * @return array{
     *     kriteria: list<array{kode: string, nama: string, tipe: TipeKriteria, satuan: ?string, sumber_data: ?string, skor: float}>,
     *     alternatif: list<array{kode: string, nama: string, keterangan: ?string}>,
     *     namaAlternatif: array<string, string>,
     *     hasil: array<string, mixed>
     * }
     */
    public function hitungDariDatabase(array $skorPengguna = []): array
    {
        $kriteriaModel = Kriteria::query()->orderBy('id')->get();
        $alternatifModel = Alternatif::query()->with('penilaian')->orderBy('id')->get();
        $kodeKriteriaPerId = $kriteriaModel->pluck('kode', 'id');

        $kriteria = $kriteriaModel->map(fn (Kriteria $item): array => [
            'kode' => $item->kode,
            'nama' => $item->nama,
            'tipe' => $item->tipe,
            'satuan' => $item->satuan,
            'sumber_data' => $item->sumber_data,
            'skor' => (float) ($skorPengguna[$item->kode] ?? $item->skor),
        ])->all();

        $alternatif = [];
        $nilai = [];

        foreach ($alternatifModel as $item) {
            $alternatif[] = ['kode' => $item->kode, 'nama' => $item->nama, 'keterangan' => $item->keterangan];

            foreach ($item->penilaian as $penilaian) {
                $kodeKriteria = $kodeKriteriaPerId[$penilaian->kriteria_id] ?? null;

                if ($kodeKriteria !== null) {
                    $nilai[$item->kode][$kodeKriteria] = $penilaian->nilai;
                }
            }
        }

        return [
            'kriteria' => $kriteria,
            'alternatif' => $alternatif,
            'namaAlternatif' => array_column($alternatif, 'nama', 'kode'),
            'hasil' => $this->hitung($kriteria, $alternatif, $nilai),
        ];
    }

    /**
     * Menjalankan keempat langkah SAW.
     *
     * Jika data belum lengkap, perhitungan tidak dijalankan dan "galat" berisi alasannya.
     *
     * @param  list<array{kode: string, nama: string, tipe: TipeKriteria, skor: float}>  $kriteria
     * @param  list<array{kode: string, nama: string}>  $alternatif
     * @param  array<string, array<string, float|int|string|null>>  $nilai
     * @return array{
     *     galat: list<string>,
     *     bobot: array<string, float>,
     *     matriksX: array<string, array<string, float>>,
     *     acuan: array<string, float>,
     *     matriksR: array<string, array<string, float>>,
     *     nilaiV: array<string, float>,
     *     peringkat: list<string>
     * }
     */
    public function hitung(array $kriteria, array $alternatif, array $nilai): array
    {
        $hasil = [
            'galat' => [],
            'bobot' => [],
            'matriksX' => [],
            'acuan' => [],
            'matriksR' => [],
            'nilaiV' => [],
            'peringkat' => [],
        ];

        if (count($alternatif) < self::MINIMAL_ALTERNATIF) {
            $hasil['galat'][] = 'Alternatif minimal '.self::MINIMAL_ALTERNATIF.', saat ini ada '.count($alternatif).'.';
        }

        if (count($kriteria) < self::MINIMAL_KRITERIA) {
            $hasil['galat'][] = 'Kriteria minimal '.self::MINIMAL_KRITERIA.', saat ini ada '.count($kriteria).'.';
        }

        $totalSkor = array_sum(array_column($kriteria, 'skor'));

        if ($totalSkor <= 0) {
            $hasil['galat'][] = 'Skor kepentingan kriteria belum diisi.';
        }

        foreach ($alternatif as $itemAlternatif) {
            foreach ($kriteria as $itemKriteria) {
                $x = $nilai[$itemAlternatif['kode']][$itemKriteria['kode']] ?? null;

                if (! is_numeric($x) || $x <= 0) {
                    $hasil['galat'][] = "Nilai {$itemAlternatif['nama']} pada {$itemKriteria['kode']} belum diisi atau tidak lebih dari 0.";

                    continue;
                }

                $hasil['matriksX'][$itemAlternatif['kode']][$itemKriteria['kode']] = (float) $x;
            }
        }

        if ($hasil['galat'] !== []) {
            return $hasil;
        }

        foreach ($kriteria as $itemKriteria) {
            $kode = $itemKriteria['kode'];
            $hasil['bobot'][$kode] = $itemKriteria['skor'] / $totalSkor;

            $kolom = array_column($hasil['matriksX'], $kode);
            $hasil['acuan'][$kode] = $itemKriteria['tipe'] === TipeKriteria::Benefit ? max($kolom) : min($kolom);
        }

        foreach ($hasil['matriksX'] as $kodeAlternatif => $baris) {
            $nilaiV = 0.0;

            foreach ($kriteria as $itemKriteria) {
                $kode = $itemKriteria['kode'];
                $r = $itemKriteria['tipe'] === TipeKriteria::Benefit
                    ? $baris[$kode] / $hasil['acuan'][$kode]
                    : $hasil['acuan'][$kode] / $baris[$kode];

                $hasil['matriksR'][$kodeAlternatif][$kode] = $r;
                $nilaiV += $hasil['bobot'][$kode] * $r;
            }

            $hasil['nilaiV'][$kodeAlternatif] = $nilaiV;
        }

        $peringkat = array_map('strval', array_keys($hasil['nilaiV']));
        usort($peringkat, fn ($a, $b): int => $hasil['nilaiV'][$b] <=> $hasil['nilaiV'][$a]);
        $hasil['peringkat'] = $peringkat;

        return $hasil;
    }

    /**
     * Ringkasan untuk kartu "Mengapa?" di halaman rekomendasi.
     *
     * @param  array{kriteria: list<array{kode: string, nama: string}>, namaAlternatif: array<string, string>, hasil: array<string, mixed>}  $data  hasil dari hitungDariDatabase()
     * @return array{nama: string, nilaiV: float, namaKedua: ?string, selisih: ?float, unggul: list<string>, kelemahan: ?array{nama: string, r: float}}|null
     */
    public function ringkasan(array $data): ?array
    {
        $hasil = $data['hasil'];

        if ($hasil['galat'] !== [] || $hasil['peringkat'] === []) {
            return null;
        }

        $kodeTerbaik = $hasil['peringkat'][0];
        $kodeKedua = $hasil['peringkat'][1] ?? null;
        $unggul = [];
        $kelemahan = null;
        $kerugianTerbesar = 0.0;

        foreach ($data['kriteria'] as $itemKriteria) {
            $r = $hasil['matriksR'][$kodeTerbaik][$itemKriteria['kode']];
            $kerugian = $hasil['bobot'][$itemKriteria['kode']] * (1 - $r);

            if ($r >= 1 - 1e-9) {
                $unggul[] = $itemKriteria['nama'];
            } elseif ($kerugian > $kerugianTerbesar) {
                $kerugianTerbesar = $kerugian;
                $kelemahan = ['nama' => $itemKriteria['nama'], 'r' => $r];
            }
        }

        return [
            'nama' => $data['namaAlternatif'][$kodeTerbaik],
            'nilaiV' => $hasil['nilaiV'][$kodeTerbaik],
            'namaKedua' => $kodeKedua !== null ? $data['namaAlternatif'][$kodeKedua] : null,
            'selisih' => $kodeKedua !== null ? $hasil['nilaiV'][$kodeTerbaik] - $hasil['nilaiV'][$kodeKedua] : null,
            'unggul' => $unggul,
            'kelemahan' => $kelemahan,
        ];
    }
}
