<?php

namespace Database\Factories;

use App\Models\Peralatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Peralatan>
 */
class PeralatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'kode_alat' => fake()->unique()->numerify('A####'),
            'nama_alat' => fake()->randomElement(
                ['PC', 'GPU', 'lab A', 'lab B', 'keyboard', 'kursi', 'meja', 'proyektor', 'kabel HDMI','mouse', 'headset']
            ),
            'kategori' => fake()->randomElement(
                ['alat', 'perabotan', 'perkabelan']
            ),
            'stok' => fake()->numberBetween(0, 20),
            'kondisi' => fake()->randomElement([
                'baik', 'rusak_ringan'
            ])
        ];
    }
}
