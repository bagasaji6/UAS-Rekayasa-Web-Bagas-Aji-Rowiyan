<?php

namespace Database\Factories;

use App\Models\Koleksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Koleksi>
 */
class KoleksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gambar' => 'koleksi/contoh.jpg',
            'nama_koleksi' => fake()->words(3, true),
            'tahun' => fake()->numberBetween(1500, now()->year),
            'kategori' => fake()->randomElement(['Arkeologi', 'Tekstil', 'Seni', 'Maritim']),
            'lokasi_penyimpanan' => 'Galeri Utama',
            'asal_koleksi' => fake()->city(),
            'deskripsi' => fake()->paragraph(),
        ];
    }
}
