<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenis extends Model
{
 protected$fillable = [
        'nama_jenis',
    ];
    public function Jenis()
    {
        return $this->hasMany(Jenis::class, 'id_jenis', 'id');
    }
}
