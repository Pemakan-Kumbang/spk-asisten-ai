<?php

namespace Database\Factories;

use App\Models\Alternatif;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alternatif>
 */
class AlternatifFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => 'A'.fake()->unique()->numberBetween(1, 999),
            'nama' => fake()->company(),
            'keterangan' => fake()->sentence(),
        ];
    }
}
