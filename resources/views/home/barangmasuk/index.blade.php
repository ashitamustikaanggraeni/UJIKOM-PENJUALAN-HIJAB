@extends('layouts.master')
@section('content')
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
        <h4>Data Barang Masuk</h4>
        <a href="{{ route('barangmasuk.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Barang Masuk
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Barang</th>
                    <th>Supplier</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barangmasuk as $bm)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bm->barang->namabarang }}</td>
                    <td>{{ $bm->supplier->nama }}</td>
                    <td>{{ $bm->jumlah }}</td>
                    <td>{{ $bm->tanggal_masuk }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
