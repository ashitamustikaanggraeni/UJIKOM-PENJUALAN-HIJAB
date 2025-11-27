@extends('layouts.master')
@section('content')
<div class="row">
    <div class="col-sm-12"></div>
</div>
<section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                    <h3 class="mb-0">Data Barang</h3>
                    <a class="btn btn-primary" href="{{ route('barang.create') }}">
                        <i class="fas fa-plus"></i> Tambah Barang
                    </a>
                </div>

                <div class="card-body bg-light">
                    <table id="example1" class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Satuan</th>
                                <th>Stok</th>
                                <th>Photo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barang as $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $b->Jenis->nama_jenis }}</td>
                                <td>{{ $b->namabarang }}</td>
                                <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                                <td>{{ $b->satuan }}</td>
                                <td>{{ $b->stok }}</td>
                               <td>
                                  @empty($b->photo)
                                 <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                                 style="width: 100%; max-width: 100px; height: auto">
                                  @else
                                  <img src="{{ url('image') }}/{{ $b->photo }}" alt=""
                                  class="rounded"style="width: 100%; max-width: 100px; height: auto">
                                  @endempty
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a class="btn btn-warning btn-sm" href="{{ route('barang.edit', $b->id) }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
