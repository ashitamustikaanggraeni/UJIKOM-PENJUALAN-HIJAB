<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use App\Models\Penjualan;

class DetailPenjualanController extends Controller
{
    public function index($id)
    {
        $id_penjualan = Penjualan::find($id);
        if (!$id_penjualan) {
            return redirect()->route('penjualan.index')->with('error', 'Penjualan tidak ditemukan');
        }

        $detailpenjualan = DetailPenjualan::where('id_penjualan', $id)->get();

        return view('home.detailpenjualan.index', [
            'id_penjualan' => $id_penjualan,
            'detailpenjualan' => $detailpenjualan
        ]);
    }


    public function create($id)
    {
        $id_penjualan = Penjualan::find($id);
        if (!$id_penjualan) {
            return redirect()->route('penjualan.index')->with('error', 'Penjualan tidak ditemukan');
        }

        $barang = Barang::all();

        return view('home.detailpenjualan.create', compact('id_penjualan', 'barang'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barangs,id',
            'id_penjualan' => 'required|exists:penjualans,id',
            'jumlah' => 'required|numeric|min:1',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $barang = Barang::findOrFail($request->id_barang);

        if ($barang->stok < $request->jumlah) {
            return redirect()->back()->withErrors(['jumlah' => 'Stok barang tidak mencukupi']);
        }

        $barang->decrement('stok', $request->jumlah);

        DetailPenjualan::create([
            'id_barang' => $request->id_barang,
            'id_penjualan' => $request->id_penjualan,
            'jumlah' => $request->jumlah,
            'subtotal' => $request->subtotal,
        ]);

        return redirect()->route('detailpenjualan.index', $request->id_penjualan);

    }


    public function edit($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $barang = Barang::all();
        $id_penjualan = $detail->id_penjualan;

        return view('home.detailpenjualan.edit', compact('detail', 'barang', 'id_penjualan'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'id_barang' => 'required|exists:barangs,id',
            'id_penjualan' => 'required|exists:penjualans,id',
            'jumlah' => 'required|numeric|min:1',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $detail = DetailPenjualan::findOrFail($id);
        $detail->update($request->only('id_barang', 'id_penjualan', 'jumlah', 'subtotal'));

        return redirect()->route('detailpenjualan.index', $request->id_penjualan) ->with('success', 'Detail penjualan berhasil diperbarui');
    }


    public function destroy($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $id_penjualan = $detail->id_penjualan;
        $detail->delete();
        return redirect()->route('detailpenjualan.index', $id_penjualan)->with('success', 'Detail penjualan berhasil dihapus');
    }


    public function checkout($id)
    {
        $id_penjualan = Penjualan::findOrFail($id);
        $totalAwal = DetailPenjualan::where('id_penjualan', $id)->sum('subtotal');
        $totalAkhir = $totalAwal - ($totalAwal * ($id_penjualan->diskon ?? 0) / 100);
        return view('home.detailpenjualan.checkout', compact('id_penjualan', 'totalAwal', 'totalAkhir'));
    }

    public function actioncheckout(Request $request, $id)
    {
        $request->validate([
            'diskon' => 'required|numeric|min:0|max:99',
            'bayar' => 'required|numeric|min:0',
        ]);

        $id_penjualan = Penjualan::findOrFail($id);
        $totalAwal = DetailPenjualan::where('id_penjualan', $id)->sum('subtotal');
        $totalAkhir = $totalAwal * (100 - $request->diskon) / 100;
        $kembali = max($request->bayar - $totalAkhir, 0);

        $id_penjualan->update([
            'diskon' => $request->diskon,
            'total_awal' => $totalAwal,
            'total_akhir' => $totalAkhir,
            'bayar' => $request->bayar,
            'kembali' => $kembali,
            'status' => 'selesai',
        ]);
        return redirect()->route('penjualan.index')->with('success', 'Checkout berhasil disimpan!');
    }


    public function updateCheckout(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        $totalAwal = DetailPenjualan::where('id_penjualan', $id)->sum('subtotal');
        $diskon = $request->diskon ?? 0;
        $totalAkhir = $totalAwal - ($totalAwal * $diskon / 100);
        $bayar = $request->bayar ?? 0;
        $kembali = max($bayar - $totalAkhir, 0);

        $penjualan->update([
            'diskon' => $diskon,
            'total_awal' => $totalAwal,
            'total_akhir' => $totalAkhir,
            'bayar' => $bayar,
            'kembali' => $kembali,
            'status' => 'selesai',
        ]);
        return redirect()->route('penjualan.index')->with('success', 'Checkout berhasil disimpan!');
    }
}
