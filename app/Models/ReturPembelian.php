<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturPembelian extends Model
{
    protected $fillable = [
        'kode_retur',
        'pembelian_id',
        'supplier_id',
        'user_id',
        'tanggal',
        'alasan',
        'status',
    ];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailReturPembelian::class, 'retur_pembelian_id');
    }
}
