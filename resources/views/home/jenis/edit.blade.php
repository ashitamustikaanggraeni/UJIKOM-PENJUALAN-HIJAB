@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Edit Data Jenis</h3>
                    <a class="btn btn-primary" href="{{ route('jenis.index') }}">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card-body bg-light">
                    <form action="{{ route('jenis.update', $jenis->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Jenis</label>
                            <input type="text" class="form-control" name="nama_jenis"
                                placeholder="Masukkan nama jenis"
                                value="{{ $jenis->nama_jenis }}" />
                            @error('nama_jenis')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-success px-4"><i class="fas fa-check"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
