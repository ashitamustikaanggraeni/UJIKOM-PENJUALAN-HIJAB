@extends('layouts.master')
@section('content')
<div class="row">
    <div class="col-sm-12"></div>
</div>
<section class="content">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Edit Data Barang</h3>
                    <a class="btn btn-primary" href="{{ route('barang.index') }}">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card-body bg-light">
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Barang</label>
                            <select class="form-select" name="id_jenis" id="id_jenis">
                                <!-- Placeholder option yang benar -->
                                <option value="" disabled>Pilih Jenis</option>
                                @foreach ($jenis as $j)
                                    <option value="{{ $j->id }}" {{ $j->id == $barang->id_jenis ? 'selected' : '' }}>
                                        {{ $j->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_jenis')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" class="form-control" name="namabarang"
                                value="{{ old('namabarang', $barang->namabarang) }}" placeholder="Masukkan nama barang">
                            @error('namabarang')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga</label>
                            <input type="number" class="form-control" name="harga"
                                value="{{ old('harga', $barang->harga) }}" placeholder="Masukkan harga barang">
                            @error('harga')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Satuan</label>
                            <input type="text" class="form-control" name="satuan"
                                value="{{ old('satuan', $barang->satuan) }}" placeholder="Masukkan satuan barang">
                            @error('satuan')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" class="form-control" name="stok"
                                value="{{ old('stok', $barang->stok) }}" placeholder="Masukkan stok barang">
                            @error('stok')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                         <div class="mb-3">
                         @if (isset($barang->photo) && !empty($barang->photo))
                        <img src="{{ url('image/' . $barang->photo) }}" alt="" class="rounded"
                         style="width: 100px; max-width: 100px; height: auto;">
                         @else
                         <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                           style="width: 100px; max-width: 100px; height: auto;">
                         @endif
                           <label for="" class="form-label">Photo</label>
                         <input type="file" class="form-control" name="photo" id="photo"
                         aria-describedby="helpId" placeholder="" />
                           </div>
                            <button type="submit" class="btn btn-success px-4"> <i class="fas fa-check"></i> Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
