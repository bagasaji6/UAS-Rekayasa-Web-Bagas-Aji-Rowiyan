<?php

namespace App\Models;

use Database\Factories\KoleksiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Koleksi extends Model
{
    /** @use HasFactory<KoleksiFactory> */
    use HasFactory;

    protected $primaryKey = 'id_koleksi';

    protected $fillable = [
        'gambar',
        'nama_koleksi',
        'tahun',
        'kategori',
        'lokasi_penyimpanan',
        'asal_koleksi',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
        ];
    }
}
