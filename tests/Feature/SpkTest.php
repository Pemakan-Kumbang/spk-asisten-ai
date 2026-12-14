<?php

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use Database\Seeders\SpkSimulasiSeeder;

beforeEach(function () {
    $this->seed(SpkSimulasiSeeder::class);
});

test('mahasiswa melihat peringkat dengan bobot kuesioner', function () {
    $this->get(route('rekomendasi.index'))
        ->assertOk()
        ->assertSee('GitHub Copilot')
        ->assertSee('0,890');
});

test('mahasiswa bisa mengatur bobot sendiri tanpa mengubah database', function () {
    $this->get(route('rekomendasi.simulasi', ['skor' => ['C3' => 5]]))
        ->assertOk()
        ->assertSee('0,895');

    expect(Kriteria::where('kode', 'C3')->first()->skor)->toBe(4.0);
});

test('skor bobot di luar 1 sampai 5 ditolak', function () {
    $this->get(route('rekomendasi.simulasi', ['skor' => ['C3' => 9]]))
        ->assertSessionHasErrors('skor.C3');
});

test('halaman perhitungan menampilkan jumlah bobot 1', function () {
    $this->get(route('rekomendasi.perhitungan'))
        ->assertOk()
        ->assertSee('Matriks ternormalisasi R')
        ->assertSee('1,000');
});

test('halaman admin tidak bisa dibuka tanpa login', function () {
    $this->get(route('admin.alternatif.index'))->assertRedirect(route('login'));
    $this->get(route('admin.penilaian.edit'))->assertRedirect(route('login'));
});

test('admin bisa login dengan email dan kata sandi yang benar', function () {
    $admin = User::factory()->create();

    $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('admin.alternatif.index'));

    $this->assertAuthenticatedAs($admin);
});

test('login gagal dengan kata sandi salah', function () {
    $admin = User::factory()->create();

    $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'salah'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('admin bisa menambah alternatif dan kodenya tidak boleh dobel', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.alternatif.store'), ['kode' => 'A6', 'nama' => 'Asisten Baru'])
        ->assertRedirect(route('admin.penilaian.edit'));

    $this->actingAs($admin)
        ->post(route('admin.alternatif.store'), ['kode' => 'A6', 'nama' => 'Lagi'])
        ->assertSessionHasErrors('kode');

    expect(Alternatif::where('kode', 'A6')->count())->toBe(1);
});

test('alternatif baru tanpa nilai membuat perhitungan berhenti dengan pesan', function () {
    Alternatif::factory()->create(['kode' => 'A6', 'nama' => 'Asisten Baru']);

    $this->get(route('rekomendasi.index'))
        ->assertOk()
        ->assertSee('Perhitungan belum bisa dijalankan.');
});

test('admin bisa menyimpan nilai dan nilai nol ditolak', function () {
    $admin = User::factory()->create();
    $alternatif = Alternatif::where('kode', 'A1')->first();
    $kriteria = Kriteria::where('kode', 'C1')->first();

    $this->actingAs($admin)
        ->put(route('admin.penilaian.update'), ['nilai' => [$alternatif->id => [$kriteria->id => 0]]])
        ->assertSessionHasErrors("nilai.{$alternatif->id}.{$kriteria->id}");

    $this->actingAs($admin)
        ->put(route('admin.penilaian.update'), ['nilai' => [$alternatif->id => [$kriteria->id => 3]]])
        ->assertRedirect(route('admin.penilaian.edit'));

    expect(Penilaian::where('alternatif_id', $alternatif->id)->where('kriteria_id', $kriteria->id)->first()->nilai)->toBe(3.0);
});

test('menghapus kriteria ikut menghapus nilainya', function () {
    $admin = User::factory()->create();
    $kriteria = Kriteria::where('kode', 'C6')->first();

    $this->actingAs($admin)
        ->delete(route('admin.kriteria.destroy', $kriteria))
        ->assertRedirect(route('admin.kriteria.index'));

    expect(Penilaian::where('kriteria_id', $kriteria->id)->count())->toBe(0);
});

test('halaman admin bisa dibuka setelah login', function () {
    $admin = User::factory()->create();
    $kriteria = Kriteria::first();
    $alternatif = Alternatif::first();

    foreach ([
        route('admin.alternatif.index'), route('admin.alternatif.create'), route('admin.alternatif.edit', $alternatif),
        route('admin.kriteria.index'), route('admin.kriteria.create'), route('admin.kriteria.edit', $kriteria),
        route('admin.penilaian.edit'),
    ] as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});
