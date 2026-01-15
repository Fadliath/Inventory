<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Elektronik', 'keterangan' => 'Peralatan elektronik dan kelistrikan'],
            ['nama_kategori' => 'Perlengkapan Rumah', 'keterangan' => 'Peralatan dan perlengkapan rumah'],
            ['nama_kategori' => 'Komputer', 'keterangan' => 'Peralatan dan aksesoris komputer'],
        ];

        foreach ($kategoris as $c) {
            Kategori::create($c);
        }
    }
}
