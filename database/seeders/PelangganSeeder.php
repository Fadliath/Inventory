<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggans = [
            ['nama_pelanggan' => 'Sahrul', 
            'telepon' => '0821-1111-0001', 
            'alamat' => 'Jl. Joglo II No.1, Jakarta'
            ],
            ['nama_pelanggan' => 'Umum', 
            'telepon' => '', 
            'alamat' => ''
            ],
        ];

        foreach ($pelanggans as $p) {
            Pelanggan::create($p);
        }
    }
}
