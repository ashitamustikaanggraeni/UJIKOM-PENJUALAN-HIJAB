<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Barang::create([
            'id_jenis' => 1,
            'namabarang' => 'Segita Varisha',
            'harga' => 25000,
            'satuan' => 'pcs',
            'stok' => 100,
            'photo' => 'VARISHA.jpg',
        ]);


        Barang::create([
            'id_jenis' => 1,
            'namabarang' => 'Segita Jadul',
            'harga' => 20000,
            'satuan' => 'pcs',
            'stok' => 100,
            'photo' => 'JADUL.jpg',
        ]);

        Barang::create([
            'id_jenis' => 1,
            'namabarang' => 'Bergo',
            'harga' => 15000,
            'satuan' => 'pcs',
            'stok' => 100,
            'photo' => 'BERGO.jpg',
        ]);

         Barang::create([
            'id_jenis' => 2,
            'namabarang' => 'Pasmina Kaos',
            'harga' => 35000,
            'satuan' => 'pcs',
            'stok' => 200,
            'photo' => 'nophoto.jpg',
        ]);

         Barang::create([
            'id_jenis' => 2,
            'namabarang' => 'Pasmina Dubai',
            'harga' => 45000,
            'satuan' => 'pcs',
            'stok' => 200,
            'photo' => 'nophoto.jpg',
        ]);

         Barang::create([
            'id_jenis' => 2,
            'namabarang' => 'Pasmina Ceruty Crochet',
            'harga' => 35000,
            'satuan' => 'pcs',
            'stok' => 200,
            'photo' => 'nophoto.jpg',
        ]);


         Barang::create([
            'id_jenis' => 2,
            'namabarang' => 'Pasmina Vicose',
            'harga' => 70000,
            'satuan' => 'pcs',
            'stok' => 200,
            'photo' => 'nophoto.jpg',
        ]);

         Barang::create([
            'id_jenis' => 2,
            'namabarang' => 'Pasmina Voal',
            'harga' => 70000,
            'satuan' => 'pcs',
            'stok' => 200,
            'photo' => 'nophoto.jpg',
        ]);


         Barang::create([
            'id_jenis' => 2,
            'namabarang' => 'Pasmina Viscose Gradasi',
            'harga' => 80000,
            'satuan' => 'pcs',
            'stok' => 200,
            'photo' => 'nophoto.jpg',
        ]);
    }
}
