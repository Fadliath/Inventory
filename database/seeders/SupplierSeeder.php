<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['nama_supplier' => 'CV. Sumber Listrik', 
            'telepon' => '0812-1111-2222', 
            'alamat' => 'Jl. Merdeka No.1, Jakarta',
            'fax' => '021-1234567', 
            'email' => 'info@sumberlistrik.co.id', 
            'npwp' => '01.234.567.8-901.000'
            ],
            ['nama_supplier' => 'Toko Dharma Jaya', 
            'telepon' => '3143121 - 31924601', 
            'alamat' => 'Jalan Kenari II No. 1F',
            'fax' => '3926411', 
            'email' => '', 
            'npwp' => '06.632.216.5-011-000'
            ],
            ['nama_supplier' => 'Mulia Electric', 
            'telepon' => '021-3984-5877', 
            'alamat' => 'Jl. Kramat Raya No.101, Jakarta Pusat',
            'fax' => '021-3984-5877', 
            'email' => '', 
            'npwp' => ''
            ],
            ['nama_supplier' => 'Tri Makmur', 
            'telepon' => '021-310-0084', 
            'alamat' => 'Plaza Kenari Lama Lantai Dasar Blok AKS No. 99-100, Jakarta Pusat',
            'fax' => '021-3190-7028', 
            'email' => 'trimakmur99100@gmail.com', 
            'npwp' => ''
            ],
        ];

        foreach ($suppliers as $s) {
            Supplier::create($s);
        }
    }
}
