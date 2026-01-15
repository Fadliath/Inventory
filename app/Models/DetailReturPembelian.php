<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailReturPembelian extends Model
{
    use HasFactory;

    protected $table = 'detail_retur_pembelians';

    protected $fillable = [
        'retur_pembelian_id',
        'barang_id',
        'jumlah',
        'harga',
        'subtotal',
    ];

    public function barang()
    {
        return $this->belongsTo(\App\Models\Barang::class, 'barang_id');
    }

    public function retur()
    {
        return $this->belongsTo(\App\Models\ReturPembelian::class, 'retur_pembelian_id');
    }
}
