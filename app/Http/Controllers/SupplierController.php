<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::latest()->get();
        return view('home.supplier.index', compact('supplier'));
    }

    public function create()
    {
        return view('home.supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:45',
            'telepon' => 'required',
            'alamat' => 'required',
        ]);

         Supplier::create([
            'nama'  => $request->nama,
            'telepon'  => $request->telepon,
            'alamat'  => $request->alamat,
        ]);
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $supplier = Supplier::find($id);
        return view('home.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required|max:45',
            'telepon' => 'required',
            'alamat' => 'required',
        ]);

        $supplier = Supplier::find($id);
        $supplier ->update([
            'nama'  => $request->nama,
            'telepon'  => $request->telepon,
            'alamat'  => $request->alamat,
        ]);
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diupdate.');
    }

     public function destroy(string $id)
    {
      $supplier = Supplier::find($id);
      $supplier->delete();
      return redirect()->route('supplier.index')->with('success', 'supplier berhasil dihapus.');
    }
}
