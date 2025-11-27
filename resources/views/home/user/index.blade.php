@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                    <h3 class="mb-0">Data User</h3>
                    <a class="btn btn-primary" href="{{ route('user.create') }}">
                        <i class="fas fa-plus"></i> Tambah User
                    </a>
                </div>
                <div class="card-body bg-light">
                    <table id="example1" class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nama User</th>
                                <th>Email</th>
                                
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user as $u)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a class="btn btn-warning btn-sm" href="{{ route('user.edit', $u->id) }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('user.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" style="display:inline;">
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
