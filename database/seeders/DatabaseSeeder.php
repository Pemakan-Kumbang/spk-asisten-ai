<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Akun admin: admin@spk.test dengan kata sandi "password" (hanya untuk dipakai di laptop sendiri).
     * Data yang diisi: hasil kuesioner asli (KuesionerSeeder). Data simulasi lama tetap ada di SpkSimulasiSeeder
     * dan hanya dipakai oleh pengujian otomatis.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin SPK',
            'email' => 'admin@spk.test',
        ]);

        $this->call(KuesionerSeeder::class);
    }
}
