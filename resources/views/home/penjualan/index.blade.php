@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row justify-content-center" style="margin-top:50px;">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0">

                <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                    <h3 class="mb-0">Penjualan</h3>
                    <a class="btn btn-primary" href="{{ route('penjualan.create') }}">
                        <i class="fas fa-plus"></i> Tambah Penjualan
                    </a>
                </div>

                <div class="card-body bg-light table-responsive">
                    <table id="example1" class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Kasir</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total Awal</th>
                                <th>Diskon</th>
                                <th>Total Akhir</th>
                                <th>Bayar</th>
                                <th>Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($penjualan as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->user->name ?? 'N/A' }}</td>
                                <td>{{ $p->nama_pelanggan }}</td>
                                <td>{{ $p->tgl ? \Carbon\Carbon::parse($p->tgl)->format('d-m-Y') : '-' }}</td>
                                <td>{{ number_format($p->total_awal, 0, ',', '.') }}</td>
                                <td>{{ $p->diskon }}%</td>
                                <td>{{ number_format($p->total_akhir, 0, ',', '.') }}</td>
                                <td>{{ number_format($p->bayar, 0, ',', '.') }}</td>
                                <td>{{ number_format($p->kembali, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge
                                        @if($p->status == 'selesai') bg-success
                                        @elseif($p->status == 'proses') bg-warning
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if ($p->status == 'proses')
                                        <a class="btn btn-warning btn-sm" href="{{ route('detailpenjualan.index', $p->id) }}">
                                            <i class="fas fa-edit"></i> Lengkapi Transaksi
                                        </a>
                                    @else
                                        <a class="btn btn-success btn-sm" href="{{ route('penjualan.struk', $p->id) }}">
                                            <i class="fas fa-print"></i> Cetak
                                        </a>
                                    @endif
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
