<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\User;

class PenjualanController extends Controller
{

    public function index()
    {
        $penjualan = Penjualan::with('user')->get();
        foreach ($penjualan as $p) {
            $totalAwal = DetailPenjualan::where('id_penjualan', $p->id)->sum('subtotal');
            $p->total_awal = $totalAwal;
            $p->total_akhir = $totalAwal - ($totalAwal * $p->diskon / 100);
        }
        return view('home.penjualan.index', compact('penjualan'));
    }


    public function create()
    {
        $user = User::all();
        return view('home.penjualan.create', compact('user'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'id_kasir' => 'required',
            'nama_pelanggan' => 'required|max:45',
            'tgl' => 'required|date',
        ]);

        $penjualan = Penjualan::create([
            'id_kasir' => $request->id_kasir,
            'nama_pelanggan' => $request->nama_pelanggan,
            'tgl' => $request->tgl,
            'total_awal' => 0,
            'diskon' => 0,
            'total_akhir' => 0,
            'bayar' => 0,
            'kembali' => 0,
            'status' => 'proses',
        ]);
        return redirect()->route('detailpenjualan.index', $penjualan->id) ->with('success', 'Penjualan berhasil dibuat, silahkan tambahkan barang.');
    }


    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus');
    }


    public function struk($id)
    {
        $detailpenjualan = DetailPenjualan::where('id_penjualan', $id)->get();
        return view('home.penjualan.struk', compact('detailpenjualan'));
    }


}
