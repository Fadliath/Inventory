<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'nama_unit',
        'keterangan',
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'unit_id');
    }

    public function detail_pembelians()
    {
        return $this->hasMany(Pembelian::class, 'unit_id');
    }
}
