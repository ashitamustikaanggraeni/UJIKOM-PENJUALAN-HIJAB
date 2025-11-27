<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangmasuk = BarangMasuk::with(['barang', 'supplier'])->latest()->get();
        return view('home.barangmasuk.index', compact('barangmasuk'));
    }

    public function create()
    {
        $barang = Barang::all();
        $supplier = Supplier::all();
        return view('home.barangmasuk.create', compact('barang', 'supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'id_supplier' => 'required',
            'jumlah' => 'required|integer',
            'tanggal_masuk' => 'required|date',
        ]);

        $bm = BarangMasuk::create([
            'id_barang' => $request->id_barang,
            'id_supplier' => $request->id_supplier,
            'jumlah' => $request->jumlah,
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);


        $barang = Barang::find($request->id_barang);
        $barang->stok += $request->jumlah;
        $barang->save();
        return redirect()->route('barangmasuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    public function edit(string $id)
    {

    }

     public function update(Request $request, string $id)
    {

    }

    public function destroy(string $id)
    {

    }
}

