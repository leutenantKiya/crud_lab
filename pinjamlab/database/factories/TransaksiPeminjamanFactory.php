<?php

namespace Database\Factories;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use function Laravel\Prompts\table;

/**
 * @extends Factory<TransaksiPeminjaman>
 */
class TransaksiPeminjamanFactory extends Factory
{
    use HasFactory;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array{
        $status = fake()->randomElement(['dipinjam', 'dikembalikan']);
        $tanggalPinjam = fake()->dateTimeBetween('-1 month', 'now');
        return [
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'peralatan_id' => Peralatan::inRandomOrder()->value('id') ?? Peralatan::factory(),
            'jumlah' => fake()->numberBetween(1, 5),
            'tanggal_pinjam' => $tanggalPinjam,
            'tanggal_kembali' => $status === 'dikembalikan'
                ? fake()->dateTimeBetween($tanggalPinjam, '+7 days')
                : null,
                
            'status' => $status,
        ];
    }
}
