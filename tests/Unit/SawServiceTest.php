<?php

use App\Enums\TipeKriteria;
use App\Services\SawService;

/**
 * Contoh pemilihan laptop dari materi Pertemuan 5 (SAW).
 *
 * @return array{0: list<array<string, mixed>>, 1: list<array<string, string>>, 2: array<string, array<string, float>>}
 */
function contohLaptopPertemuanLima(): array
{
    $kriteria = [];

    foreach ([['C1', TipeKriteria::Cost, 30], ['C2', TipeKriteria::Benefit, 25], ['C3', TipeKriteria::Benefit, 20], ['C4', TipeKriteria::Benefit, 15], ['C5', TipeKriteria::Cost, 10]] as [$kode, $tipe, $skor]) {
        $kriteria[] = ['kode' => $kode, 'nama' => $kode, 'tipe' => $tipe, 'skor' => (float) $skor];
    }

    $matriks = ['A' => [9, 8, 8, 3, 1.8], 'B' => [12, 16, 10, 4, 1.5], 'C' => [16, 16, 12, 5, 2.2], 'D' => [8, 8, 6, 2, 1.4]];
    $alternatif = [];
    $nilai = [];

    foreach ($matriks as $kode => $baris) {
        $alternatif[] = ['kode' => $kode, 'nama' => "Laptop {$kode}"];

        foreach ($baris as $urutan => $x) {
            $nilai[$kode]['C'.($urutan + 1)] = (float) $x;
        }
    }

    return [$kriteria, $alternatif, $nilai];
}

test('hasil SAW sama dengan contoh laptop di materi pertemuan 5', function () {
    [$kriteria, $alternatif, $nilai] = contohLaptopPertemuanLima();

    $hasil = (new SawService)->hitung($kriteria, $alternatif, $nilai);

    expect($hasil['galat'])->toBe([])
        ->and(round($hasil['nilaiV']['A'], 3))->toBe(0.693)
        ->and(round($hasil['nilaiV']['B'], 3))->toBe(0.830)
        ->and(round($hasil['nilaiV']['C'], 3))->toBe(0.814)
        ->and(round($hasil['nilaiV']['D'], 3))->toBe(0.685)
        ->and($hasil['peringkat'])->toBe(['B', 'C', 'A', 'D']);
});

test('jumlah bobot selalu 1', function () {
    [$kriteria, $alternatif, $nilai] = contohLaptopPertemuanLima();

    $hasil = (new SawService)->hitung($kriteria, $alternatif, $nilai);

    expect(array_sum($hasil['bobot']))->toEqualWithDelta(1.0, 1e-9);
});

test('normalisasi benefit memakai max dan cost memakai min', function () {
    [$kriteria, $alternatif, $nilai] = contohLaptopPertemuanLima();

    $hasil = (new SawService)->hitung($kriteria, $alternatif, $nilai);

    expect($hasil['acuan']['C1'])->toBe(8.0)
        ->and($hasil['acuan']['C2'])->toBe(16.0)
        ->and($hasil['matriksR']['A']['C1'])->toEqualWithDelta(8 / 9, 1e-9)
        ->and($hasil['matriksR']['A']['C2'])->toEqualWithDelta(8 / 16, 1e-9);
});

test('perhitungan ditolak bila alternatif kurang dari 3', function () {
    [$kriteria, $alternatif, $nilai] = contohLaptopPertemuanLima();

    $hasil = (new SawService)->hitung($kriteria, array_slice($alternatif, 0, 2), $nilai);

    expect($hasil['galat'])->toContain('Alternatif minimal 3, saat ini ada 2.')
        ->and($hasil['peringkat'])->toBe([]);
});

test('perhitungan ditolak bila kriteria kurang dari 4', function () {
    [$kriteria, $alternatif, $nilai] = contohLaptopPertemuanLima();

    $hasil = (new SawService)->hitung(array_slice($kriteria, 0, 3), $alternatif, $nilai);

    expect($hasil['galat'])->toContain('Kriteria minimal 4, saat ini ada 3.');
});

test('perhitungan ditolak bila ada nilai kosong atau nol', function () {
    [$kriteria, $alternatif, $nilai] = contohLaptopPertemuanLima();
    $nilai['A']['C1'] = 0.0;
    unset($nilai['B']['C2']);

    $hasil = (new SawService)->hitung($kriteria, $alternatif, $nilai);

    expect($hasil['galat'])->toHaveCount(2)
        ->and($hasil['nilaiV'])->toBe([]);
});
