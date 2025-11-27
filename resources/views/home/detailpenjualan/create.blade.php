@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header text-white d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(90deg, #0d1b2a, #1b263b);">
                    <div>
                        <h3 class="mb-0 fw-bold">Halaman Tambah Detail Penjualan</h3>
                        <small>pelanggan <strong>{{ $id_penjualan->id }}</strong></small>
                    </div>
                </div>

                <div class="card-body bg-light" style="padding: 30px;">
                    <form action="{{ route('detailpenjualan.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Barang & Harga</label>
                            <select class="form-control shadow-sm" name="id_barang" id="id_barang">
                                <option value="">Pilih Barang & Harga</option>
                                @foreach ($barang as $b)
                                    <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">
                                        {{ $b->namabarang }} - Rp{{ number_format($b->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_barang')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">ID Penjualan</label>
                            <input type="text" class="form-control shadow-sm bg-white"
                                   value="{{ $id_penjualan->id }}" readonly>
                            <input type="hidden" name="id_penjualan" value="{{ $id_penjualan->id }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" class="form-control shadow-sm" name="jumlah" id="jumlah"
                                   value="{{ old('jumlah') }}" placeholder="Masukkan jumlah barang">
                                   @if (session('error'))
                                   <p> stok barang tidak mencukupi</p>
                                   @endif
                            @error('jumlah')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Subtotal (Rp)</label>
                            <input type="number" class="form-control shadow-sm bg-white" name="subtotal" id="subtotal"
                                   value="{{ old('subtotal') }}" readonly>
                            @error('subtotal')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-3">
                            <a class="btn btn-primary"
                               href="{{ route('detailpenjualan.index', $id_penjualan->id) }}">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                             <button type="submit" class="btn btn-success px-4"><i class="fas fa-save"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectBarang = document.getElementById('id_barang');
        const inputJumlah = document.getElementById('jumlah');
        const inputSubtotal = document.getElementById('subtotal');
        let hargaBarang = 0;

        selectBarang.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            hargaBarang = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
            hitungSubtotal();
        });

        inputJumlah.addEventListener('input', hitungSubtotal);

        function hitungSubtotal() {
            const jumlah = parseFloat(inputJumlah.value) || 0;
            const subtotal = jumlah * hargaBarang;
            inputSubtotal.value = subtotal.toFixed(0);
        }
    });
</script>
@endsection
