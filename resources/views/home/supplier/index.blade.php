@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Data Supplier</h3>
                <a class="btn btn-primary" href="{{ route('supplier.create') }}">
                    <i class="fas fa-plus"></i> Tambah Supplier
                </a>
            </div>

            <div class="card-body bg-light">
                <table id="example1" class="table table-bordered table-striped table-hover align-middle text-center">
                    <thead class="table-dark text-white">
                        <tr>
                            <th>#</th>
                            <th>Nama Supplier</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($supplier as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->telepon }}</td>
                            <td>{{ $s->alamat }}</td>
                            <td>
                                <a href="{{ route('supplier.edit', $s->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>  Edit</a>
                                <form action="{{ route('supplier.destroy', $s->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
@endsection
