<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualans';

    protected $fillable = [
        'kode_penjualan',
        'user_id',
        'pelanggan_id',
        'tanggal',
        'total',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(\App\Models\Pelanggan::class, 'pelanggan_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function details()
    {
        return $this->hasMany(\App\Models\DetailPenjualan::class, 'penjualan_id');
    }

    public function retur()
    {
        return $this->hasMany(\App\Models\Retur::class, 'penjualan_id');
    }
}