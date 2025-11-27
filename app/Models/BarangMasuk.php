<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class BarangMasuk extends Model
{
    protected $fillable = [
        'id_barang',
        'id_supplier',
        'jumlah',
        'tanggal_masuk',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }
}
