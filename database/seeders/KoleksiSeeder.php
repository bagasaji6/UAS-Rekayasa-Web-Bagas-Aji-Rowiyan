<?php

namespace Database\Seeders;

use App\Models\Koleksi;
use Illuminate\Database\Seeder;

class KoleksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $koleksi = [
            [
                'gambar' => 'https://images.unsplash.com/photo-1594736797933-d0501ba2fe65?auto=format&fit=crop&w=900&q=80',
                'nama_koleksi' => 'Prasasti Ciaruteun',
                'tahun' => 450,
                'kategori' => 'Arkeologi',
                'lokasi_penyimpanan' => 'Galeri Nusantara - Etalase A1',
                'asal_koleksi' => 'Kabupaten Bogor, Jawa Barat',
                'deskripsi' => 'Prasasti batu dari masa Kerajaan Tarumanagara yang memuat jejak sejarah awal Nusantara.',
            ],
            [
                'gambar' => 'https://images.unsplash.com/photo-1564399579883-451a5d44ec08?auto=format&fit=crop&w=900&q=80',
                'nama_koleksi' => 'Keris Naga Sasra',
                'tahun' => 1785,
                'kategori' => 'Senjata Tradisional',
                'lokasi_penyimpanan' => 'Galeri Jawa - Etalase B4',
                'asal_koleksi' => 'Yogyakarta',
                'deskripsi' => 'Keris pusaka dengan pamor khas dan gagang berbahan kayu pilihan.',
            ],
            [
                'gambar' => 'https://images.unsplash.com/photo-1564399579883-451a5d44ec08?auto=format&fit=crop&w=900&q=80',
                'nama_koleksi' => 'Gamelan Sekar Arum',
                'tahun' => 1924,
                'kategori' => 'Musik Tradisional',
                'lokasi_penyimpanan' => 'Galeri Suara - Ruang C2',
                'asal_koleksi' => 'Surakarta, Jawa Tengah',
                'deskripsi' => 'Satu set gamelan Jawa yang digunakan untuk pertunjukan karawitan tradisional.',
            ],
            [
                'gambar' => 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&w=900&q=80',
                'nama_koleksi' => 'Batik Kapal Seling',
                'tahun' => 1960,
                'kategori' => 'Tekstil',
                'lokasi_penyimpanan' => 'Galeri Tekstil - Lemari D3',
                'asal_koleksi' => 'Lasem, Jawa Tengah',
                'deskripsi' => 'Kain batik pesisir dengan motif kapal yang menggambarkan pengaruh budaya maritim.',
            ],
            [
                'gambar' => 'https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=900&q=80',
                'nama_koleksi' => 'Topeng Panji',
                'tahun' => 1842,
                'kategori' => 'Seni Pertunjukan',
                'lokasi_penyimpanan' => 'Galeri Seni - Etalase E2',
                'asal_koleksi' => 'Malang, Jawa Timur',
                'deskripsi' => 'Topeng kayu yang digunakan dalam pertunjukan cerita Panji pada masa lampau.',
            ],
            [
                'gambar' => 'https://images.unsplash.com/photo-1606608945037-bfd313ba72ae?auto=format&fit=crop&w=900&q=80',
                'nama_koleksi' => 'Perahu Layar Phinisi',
                'tahun' => 1978,
                'kategori' => 'Maritim',
                'lokasi_penyimpanan' => 'Galeri Maritim - Ruang F1',
                'asal_koleksi' => 'Bulukumba, Sulawesi Selatan',
                'deskripsi' => 'Miniatur perahu phinisi yang menunjukkan keahlian pelaut dan pembuat kapal Bugis.',
            ],
        ];

        foreach ($koleksi as $item) {
            Koleksi::create($item);
        }
    }
}
