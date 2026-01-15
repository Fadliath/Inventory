<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['nama_unit' => 'pcs', 'keterangan' => 'Pieces / Biji'],
            ['nama_unit' => 'dus', 'keterangan' => 'Dus / Box'],
            ['nama_unit' => 'meter', 'keterangan' => 'Meter'],
            ['nama_unit' => 'roll', 'keterangan' => 'roll'],
        ];

        foreach ($units as $u) {
            Unit::create($u);
        }
    }
}
