<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'id_kasir',
        'nama_pelanggan',
        'tgl',
        'total_awal',
        'diskon',
        'total_akhir',
        'bayar',
        'kembali',
        'status',
    ];

    // Relasi ke user/kasir
    public function user()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }

    // Relasi ke detail penjualan
    public function detailpenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan');
    }
}
