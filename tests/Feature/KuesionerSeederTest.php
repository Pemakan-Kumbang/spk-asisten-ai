<?php

use App\Services\SawService;
use Database\Seeders\KuesionerSeeder;

beforeEach(function () {
    $this->seed(KuesionerSeeder::class);
});

test('data kuesioner menghasilkan peringkat yang sama dengan laporan', function () {
    $hasil = app(SawService::class)->hitungDariDatabase()['hasil'];

    expect($hasil['galat'])->toBe([])
        ->and($hasil['peringkat'])->toBe(['A3', 'A2', 'A1', 'A4', 'A5'])
        ->and($hasil['nilaiV']['A3'])->toEqualWithDelta(0.9521, 0.0001)
        ->and($hasil['nilaiV']['A2'])->toEqualWithDelta(0.9454, 0.0001)
        ->and($hasil['nilaiV']['A1'])->toEqualWithDelta(0.9272, 0.0001)
        ->and($hasil['nilaiV']['A4'])->toEqualWithDelta(0.9036, 0.0001)
        ->and($hasil['nilaiV']['A5'])->toEqualWithDelta(0.9022, 0.0001);
});

test('kartu alasan peringkat pertama menyebut google gemini', function () {
    $layanan = app(SawService::class);
    $ringkasan = $layanan->ringkasan($layanan->hitungDariDatabase());

    expect($ringkasan['nama'])->toBe('Google Gemini')
        ->and($ringkasan['namaKedua'])->toBe('Claude');

    $this->get(route('rekomendasi.index'))->assertOk()->assertSee('Google Gemini');
});
