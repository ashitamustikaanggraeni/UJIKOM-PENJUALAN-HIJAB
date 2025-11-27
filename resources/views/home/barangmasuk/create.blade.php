@extends('layouts.master')
@section('content')
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
    <h3 class="mb-0">Tambah Barang Masuk</h3>
     <a class="btn btn-primary" href="{{ route('barangmasuk.index') }}">
         <i class="fas fa-arrow-left"></i> Kembali</a>
     </div>
    <div class="card-body">
        <form action="{{ route('barangmasuk.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Barang</label>
                <select name="id_barang" class="form-control" required>
                    <option value="">Pilih Barang</option>
                    @foreach ($barang as $b)
                        <option value="{{ $b->id }}">{{ $b->namabarang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Supplier</label>
                <select name="id_supplier" class="form-control" required>
                    <option value="">Pilih Supplier</option>
                    @foreach ($supplier as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" required>
            </div>
             <button type="submit" class="btn btn-success px-4"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
@endsection
