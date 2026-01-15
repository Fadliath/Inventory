<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailReturPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detail_retur_penjualans';

    protected $fillable = [
        'retur_penjualan_id',
        'barang_id',
        'jumlah',
        'harga',
        'subtotal',
    ];

    public function retur()
    {
        return $this->belongsTo(ReturPenjualan::class, 'retur_penjualan_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
