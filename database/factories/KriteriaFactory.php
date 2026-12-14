<?php

namespace Database\Factories;

use App\Enums\TipeKriteria;
use App\Models\Kriteria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kriteria>
 */
class KriteriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => 'C'.fake()->unique()->numberBetween(1, 999),
            'nama' => fake()->words(2, true),
            'tipe' => fake()->randomElement(TipeKriteria::cases()),
            'satuan' => 'skala 1–5',
            'skor' => fake()->numberBetween(1, 5),
            'sumber_data' => null,
        ];
    }
}
