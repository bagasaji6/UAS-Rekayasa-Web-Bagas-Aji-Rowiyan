<?php

namespace Database\Seeders;

use App\Models\Koleksi;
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
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Museum',
                'password' => 'admin123',
            ],
        );

        if (! Koleksi::query()->exists()) {
            $this->call(KoleksiSeeder::class);
        }
    }
}
