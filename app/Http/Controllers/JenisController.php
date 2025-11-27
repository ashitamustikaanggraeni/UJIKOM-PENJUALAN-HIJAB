<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jenis;

class JenisController extends Controller
{
    public function index()
    {
      $jenis=Jenis::All();
      return view('home.jenis.index', compact('jenis'));
    }

    public function create()
    {
     return view('home.jenis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
            'nama_jenis'  => 'required|max:45',
            ]
        );

        Jenis::create([
            'nama_jenis'  => $request->nama_jenis,
        ]);
        return redirect()->route('jenis.index')->with('success', 'Jenis berhasil di simpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jenis = Jenis::find($id);
        return view('home.jenis.edit', compact('jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
            'nama_jenis'  => 'required|max:45',
            ]
        );


        $jenis = Jenis::find($id);
        $jenis ->update([
            'nama_jenis'  => $request->nama_jenis,
        ]);
        return redirect()->route('jenis.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
      $jenis = Jenis::find($id);
      $jenis->delete();
      return redirect()->route('jenis.index');
    }
}
