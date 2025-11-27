@extends('layouts.master')
@section('content')
<div class="container-fluid mt-4">

    <!-- Quick Action Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-center hover-scale cursor-pointer"
                 style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color:white;"
                 onclick="window.location='{{ route('penjualan.create') }}'">
                <div class="card-body py-4">
                    <i class="fas fa-plus fa-2x mb-2"></i>
                    <h5 class="mb-0">Tambah Penjualan</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center hover-scale cursor-pointer"
                 style="background: linear-gradient(135deg, #047857, #10b981); color:white;"
                 onclick="window.location='{{ route('barang.create') }}'">
                <div class="card-body py-4">
                    <i class="fas fa-box fa-2x mb-2"></i>
                    <h5 class="mb-0">Tambah Barang</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center hover-scale cursor-pointer"
                 style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color:white;"
                 onclick="window.location='{{ route('penjualan.index') }}'">
                <div class="card-body py-4">
                    <i class="fas fa-receipt fa-2x mb-2"></i>
                    <h5 class="mb-0">Checkout Hari Ini</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow text-white" style="background:#1e40af;">
                <div class="card-body">
                    <h6>Total Hari Ini</h6>
                    <h3>Rp {{ number_format($totalHariIni ?? 0,0,',','.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow text-white" style="background:#0f766e;">
                <div class="card-body">
                    <h6>Total Minggu Ini</h6>
                    <h3>Rp {{ number_format($totalMingguIni ?? 0,0,',','.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow text-white" style="background:#d97706;">
                <div class="card-body">
                    <h6>Total Bulan Ini</h6>
                    <h3>Rp {{ number_format($totalBulanIni ?? 0,0,',','.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Stok Rendah (dengan foto) -->
    @php $stokLimit = $stokRendah->filter(fn($b) => $b->stok < 20); @endphp
    @if($stokLimit->count() > 0)
    <div class="card mb-4 shadow border-danger">
        <div class="card-header text-white" style="background:#dc2626;">⚠️ Stok Rendah (Kurang dari 20)</div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                @foreach($stokLimit as $barang)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $barang->photo ? url('image/'.$barang->photo) : url('image/nophoto.jpg') }}"
                                 alt="{{ $barang->namabarang }}"
                                 class="rounded"
                                 style="width: 40px; height: 40px; object-fit: cover;">
                            {{ $barang->namabarang }}
                        </div>
                        <span class="badge rounded-pill text-white" style="background:#dc2626;">{{ $barang->stok }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- Top Produk (dengan foto) -->
    <div class="card mb-4 shadow">
        <div class="card-header text-white" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
            Top 5 Produk Paling Laris
        </div>
        <div class="card-body">
            <table class="table table-hover table-striped align-middle">
                <thead style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color:white;">
                    <tr>
                        <th>Foto</th>
                        <th>Produk</th>
                        <th>Terjual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProduk as $tp)
                        <tr>
                            <td>
                                <img src="{{ $tp->barang->photo ? url('image/'.$tp->barang->photo) : url('image/nophoto.jpg') }}"
                                     alt="{{ $tp->barang->namabarang ?? 'Tidak Ada Foto' }}"
                                     class="rounded"
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            </td>
                            <td>{{ $tp->barang->namabarang ?? 'Produk Tidak Ditemukan' }}</td>
                            <td>{{ $tp->total_jual }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Kasir -->
    <div class="card mb-4 shadow">
        <div class="card-header text-white" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
            Top Kasir
        </div>
        <div class="card-body">
            <table class="table table-hover table-striped">
                <thead style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color:white;">
                    <tr>
                        <th>Nama Kasir</th>
                        <th>Total Jual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topKasir as $kasir)
                        <tr>
                            <td>{{ $kasir->user->name ?? 'Kasir Tidak Ditemukan' }}</td>
                            <td>Rp {{ number_format($kasir->total_jual,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
