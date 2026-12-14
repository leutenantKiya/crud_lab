<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->admin()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
        ]);

        User::factory(5)->create();
        Peralatan::factory(10)->create();
        TransaksiPeminjaman::factory(10)->create();
    }
}
