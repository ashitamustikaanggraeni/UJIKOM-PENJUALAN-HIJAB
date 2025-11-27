<?php

namespace Database\Seeders;

use App\Models\Jenis;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Jenis::create([
            'nama_jenis' => 'Katun'
        ]);

        Jenis::create([
            'nama_jenis' => 'Kaos'
        ]);

        Jenis::create([
            'nama_jenis' => 'Jersey'
        ]);
    }
}
