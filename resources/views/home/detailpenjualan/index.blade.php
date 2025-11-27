@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header text-white d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(90deg, #0d1b2a, #1b263b);">
                    <h3 class="mb-0 fw-bold">Data Barang Detail Penjualan</h3>
                    <div>
                        <a class="btn btn-light text-dark me-2" href="{{ route('penjualan.index') }}">
                            <i class="fas fa-arrow-left"></i> Kembali ke Penjualan
                        </a>
                        <a class="btn btn-primary" href="{{ route('detailpenjualan.create', $id_penjualan->id) }}">
                            <i class="fas fa-plus"></i> Tambah
                        </a>
                    </div>
                </div>
                <div class="card-body bg-light" style="padding: 30px;">
                    <div class="table-responsive">
                        <table id="example1" class="table table-bordered table-hover align-middle text-center shadow-sm"
                            style="background: white; border-radius: 10px; overflow: hidden;">
                            <thead class="text-white" style="background: #1b263b;">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Barang</th>
                                    <th>Harga</th>
                                    <th>ID Penjualan</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detailpenjualan as $d)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $d->Barang->namabarang }}</td>
                                    <td>Rp {{ number_format($d->Barang->harga, 0, ',', '.') }}</td>
                                    <td>{{ $d->id_penjualan }}</td>
                                    <td>{{ $d->jumlah }}</td>
                                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end p-3" style="background: #0d1b2a;">
                    <a class="btn btn-danger fw-bold" href="{{ route('detailpenjualan.checkout', $id_penjualan->id) }}">
                        <i class="fas fa-shopping-cart"></i> Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
