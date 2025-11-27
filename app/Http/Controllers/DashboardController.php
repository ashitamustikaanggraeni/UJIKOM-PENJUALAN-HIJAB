<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startWeek = Carbon::now()->startOfWeek();
        $startMonth = Carbon::now()->startOfMonth();

        // Statistik Penjualan
        $totalHariIni = Penjualan::whereDate('created_at', $today)->sum('total_akhir');
        $totalMingguIni = Penjualan::where('created_at', '>=', $startWeek)->sum('total_akhir');
        $totalBulanIni = Penjualan::where('created_at', '>=', $startMonth)->sum('total_akhir');

        // Total Barang
        $totalBarang = Barang::count();

        // Barang dengan stok rendah (<20)
        $stokRendah = Barang::where('stok', '<', 20)->get();

        // Barang stok terkecil / terbaru untuk grid
        $barangStokTerkecil = Barang::orderBy('stok', 'asc')->take(5)->get();

        // Top 5 produk terlaris
        $topProduk = DetailPenjualan::with('barang')
            ->selectRaw('id_barang, SUM(jumlah) as total_jual')
            ->groupBy('id_barang')
            ->orderByDesc('total_jual')
            ->take(5)
            ->get();

        // Penjualan terbaru
        $penjualanTerbaru = Penjualan::with('detailpenjualan.barang')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Data chart penjualan 7 hari terakhir
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = Penjualan::whereDate('created_at', $date)->sum('total_akhir');
        }

        // Top Kasir
        $topKasir = Penjualan::with('user')
            ->selectRaw('id_kasir, SUM(total_akhir) as total_jual')
            ->groupBy('id_kasir')
            ->orderByDesc('total_jual')
            ->take(5)
            ->get();

        // Kirim semua variabel ke view
        return view('home.dashboard', compact(
            'totalHariIni',
            'totalMingguIni',
            'totalBulanIni',
            'totalBarang',
            'stokRendah',
            'topProduk',
            'penjualanTerbaru',
            'chartLabels',
            'chartData',
            'topKasir',
            'barangStokTerkecil'
        ));
    }
}
