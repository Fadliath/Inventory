<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    use HasFactory;

    protected $table = 'detail_pembelians';

    protected $fillable = [
        'pembelian_id',
        'barang_id',
        'unit_id',
        'jumlah',
        'harga',
        'subtotal',
    ];

    public function pembelian()
    {
        return $this->belongsTo(\App\Models\Pembelian::class, 'pembelian_id');
    }

    public function barang()
    {
        return $this->belongsTo(\App\Models\Barang::class, 'barang_id');
    }

    public function unit()
    {
        return $this->belongsTo(\App\Models\Unit::class, 'unit_id');
    }
}
