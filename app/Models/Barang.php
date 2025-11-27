<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected$fillable = [
        'id_jenis',
        'namabarang',
        'harga',
        'satuan',
        'stok',
        'photo'
    ];
    public function Jenis()
    {
        return $this->belongsTo(Jenis::class, 'id_jenis', 'id');
    }
}
