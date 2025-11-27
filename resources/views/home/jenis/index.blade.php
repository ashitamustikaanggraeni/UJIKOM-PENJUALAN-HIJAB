@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Data Jenis</h3>
                    <a class="btn btn-primary" href="{{ route('jenis.create') }}">
                        <i class="fas fa-plus"></i> Tambah Jenis
                    </a>
                </div>

                <div class="card-body bg-light">
                    <table id="example1" class="table table-bordered table-striped table-hover align-middle text-center">
                        <thead class="table-dark text-white">
                            <tr>
                                <th>#</th>
                                <th>Nama Jenis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jenis as $j)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $j->nama_jenis }}</td>
                                <td>
                                    <a class="btn btn-warning" href="{{ route('jenis.edit', $j->id) }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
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
