<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Unit;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori berdasarkan nama
        $kategoriElektronik = Kategori::where('nama_kategori', 'Elektronik')->first();
        $kategoriPerlengkapan = Kategori::where('nama_kategori', 'Perlengkapan Rumah')->first();
        $kategoriKomputer = Kategori::where('nama_kategori', 'Komputer')->first();

        //ambil unit berdasarkan nama
        $unitMeter = Unit::where('nama_unit', 'meter')->first();
        $unitPcs = Unit::where('nama_unit', 'pcs')->first();
        

        $data = [

            // ================= ELEKTRONIK =================
            [
                'kode' => 'ELE-001',
                'nama_barang' => 'Kabel NYA 1.5mm',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 100,
                'unit_id' => $unitMeter->id,
                'harga_modal' => 3500,
                'harga_jual' => 5000,
            ],
            [
                'kode' => 'ELE-002',
                'nama_barang' => 'Stop Kontak 4 Lubang',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 50,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 28000,
                'harga_jual' => 35000,
            ],
            [
                'kode' => 'ELE-003',
                'nama_barang' => 'Steker Arde Broco',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 50,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 14000,
                'harga_jual' => 18500,
            ],
            [
                'kode' => 'ELE-004',
                'nama_barang' => 'Kabel Serabut 4mm',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 50,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 4000,
                'harga_jual' => 6000,
            ],
            [
                'kode' => 'ELE-005',
                'nama_barang' => 'Kabel Kawat Tunggal 6mm',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 50,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 6000,
                'harga_jual' => 8000,
            ],
            [
                'kode' => 'ELE-006',
                'nama_barang' => 'Kabel Telepon Indoor 1 Pair',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 50,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 1000,
                'harga_jual' => 3000,
            ],
            [
                'kode' => 'ELE-007',
                'nama_barang' => 'Heatshrink Isolasi Selongsong Besar',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 50,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 2000,
                'harga_jual' => 4000,
            ],
            [
                'kode' => 'ELE-008',
                'nama_barang' => 'Kabel Jembo 25mm',
                'kategori_id' => $kategoriElektronik->id,
                'stok' => 100,
                'unit_id' => $unitMeter->id,
                'harga_modal' => 60000,
                'harga_jual' => 62000,
            ],

            // ================= PERLENGKAPAN RUMAH =================
            [
                'kode' => 'PER-001',
                'nama_barang' => 'Lampu LED 12 Watt',
                'kategori_id' => $kategoriPerlengkapan->id,
                'stok' => 80,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 20000,
                'harga_jual' => 25000,
            ],
            [
                'kode' => 'PER-002',
                'nama_barang' => 'Saklar Tunggal',
                'kategori_id' => $kategoriPerlengkapan->id,
                'stok' => 60,
                'unit_id' => $unitPcs->id,
                'harga_modal' => 12000,
                'harga_jual' => 17000,
            ],

            // ================= KOMPUTER =================
            [
                'kode' => 'KOM-001',
                'nama_barang' => 'Kabel LAN RJ45 Cat5e',
                'kategori_id' => $kategoriKomputer->id,
                'stok' => 200,
                'unit_id' => $unitMeter->id,
                'harga_modal' => 2500,
                'harga_jual' => 4000,
            ],
            // [
            //     'kode' => 'KOM-002',
            //     'nama_barang' => 'Flashdisk USB 16GB',
            //     'kategori_id' => $kategoriKomputer->id,
            //     'stok' => 40,
            //     'unit_id' => $unitPcs->id,
            //     'harga_modal' => 45000,
            //     'harga_jual' => 60000,
            // ],
        ];

        foreach ($data as $item) {
            Barang::create($item);
        }
    }
}
