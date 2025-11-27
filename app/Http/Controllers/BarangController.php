<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua barang, urut A–Z berdasarkan nama barang, tanpa merubah isi datanya
        $barang = Barang::with('Jenis')->orderBy('namabarang', 'asc')->get();
        return view('home.barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $jenis = Jenis::all();
        return view('home.barang.create', compact('jenis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_jenis' => 'required',
            'namabarang' => 'required|max:45',
            'harga' => 'required',
            'satuan' => 'required',
            'stok' => 'required',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:4096'
        ]);

        if (!empty($request->photo)) {
            $fileName = 'photo-' . uniqid() . '.' . $request->photo->extension();
            $request->photo->move(public_path('image'), $fileName);
        } else {
            $fileName = 'nophoto.jpg';
        }

        Barang::create([
            'id_jenis' => $request->id_jenis,
            'namabarang' => $request->namabarang,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'photo' => $fileName
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil disimpan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jenis = Jenis::all();
        $barang = Barang::find($id);
        return view('home.barang.edit', compact('barang', 'jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_jenis' => 'required',
            'namabarang' => 'required|max:45',
            'harga' => 'required',
            'satuan' => 'required',
            'stok' => 'required',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:4096'
        ]);

        $barang = Barang::findOrFail($id);

        if (!empty($request->photo)) {
            if ($barang->photo && $barang->photo != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->photo))) {
                unlink(public_path('image/' . $barang->photo));
            }

            $fileName = 'photo-' . uniqid() . '.' . $request->photo->extension();
            $request->photo->move(public_path('image'), $fileName);
        } else {
            $fileName = $barang->photo;
        }

        $barang->update([
            'id_jenis' => $request->id_jenis,
            'namabarang' => $request->namabarang,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'photo' => $fileName
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::find($id);
        if ($barang->photo && $barang->photo != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->photo))) {
            unlink(public_path('image/' . $barang->photo));
        }
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
