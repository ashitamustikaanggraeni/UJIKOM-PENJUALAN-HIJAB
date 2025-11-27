@extends('layouts.master')
@section('content')
<section class="content">
    <div class="invoice-wrapper">
        <div class="invoice">
            @php
                $penjualan = $detailpenjualan->first()->penjualan ?? null;
                $namaPelanggan = $penjualan->nama_pelanggan ?? '-';
                $kasir = $penjualan->user->name ?? 'Kasir';
                $tanggal = $penjualan->tgl ? \Carbon\Carbon::parse($penjualan->tgl)->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
            @endphp

            <h2>{{ $penjualan->nama_toko ?? 'TOKO ASHITA HIJAB' }}</h2>
            <small>{{ $penjualan->alamat_toko ?? 'Jl. Surga No. 45, Akhirat' }}</small>
            <div class="divider"></div>
            <!-- Info Transaksi -->
            <table>
                <tr>
                    <td><strong>Tanggal</strong></td>
                    <td class="text-end">{{ $tanggal }}</td>
                </tr>
                <tr>
                    <td><strong>Kasir</strong></td>
                    <td class="text-end">{{ $kasir }}</td>
                </tr>
                <tr>
                    <td><strong>Pelanggan</strong></td>
                    <td class="text-end">{{ $namaPelanggan }}</td>
                </tr>
                <tr>
                    <td><strong>Status</strong></td>
                    <td class="text-end">{{ ucfirst($penjualan->status ?? '-') }}</td>
                </tr>
                @if($penjualan->metode_pembayaran ?? false)
                <tr>
                    <td><strong>Metode</strong></td>
                    <td class="text-end">{{ $penjualan->metode_pembayaran }}</td>
                </tr>
                @endif
            </table>
            <div class="divider"></div>
            <!-- Barang -->
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach ($detailpenjualan as $d)
                        @php
                        
                            $subtotal = $d->barang->harga * $d->jumlah;
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>{{ $d->barang->namabarang }}</td>
                            <td>x{{ $d->jumlah }}</td>
                            <td>Rp {{ number_format($subtotal,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="divider"></div>

            <!-- Total -->
            <table class="totals">
                <tr>
                    <td>Total Awal</td>
                    <td class="text-end">Rp {{ number_format($penjualan->total_awal,0,',','.') }}</td>
                </tr>
                <tr>
                    <td>Diskon</td>
                    <td class="text-end">{{ $penjualan->diskon }}%</td>
                </tr>
                <tr>
                    <td>Total Akhir</td>
                    <td class="text-end">Rp {{ number_format($penjualan->total_akhir,0,',','.') }}</td>
                </tr>
                <tr>
                    <td>Bayar</td>
                    <td class="text-end">Rp {{ number_format($penjualan->bayar,0,',','.') }}</td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td class="text-end">Rp {{ number_format($penjualan->kembali,0,',','.') }}</td>
                </tr>
                <tr>
                    <td>Total Barang</td>
                    <td class="text-end">{{ $detailpenjualan->sum('jumlah') }} pcs</td>
                </tr>
            </table>
            <div class="divider"></div>

            <div class="footer">
                <p>Terima kasih telah berbelanja!</p>
            </div>
            <button class="btn-print" onclick="window.print()">
                <i class="fa-solid fa-receipt"></i>
                Cetak Struk
            </button>
        </div>
    </div>
</section>
<style>
    .invoice-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 0;
    }

    .invoice {
        width: 370px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        padding: 25px 20px;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    .invoice h2 {
        text-align: center;
        margin-bottom: 5px;
        font-size: 22px;
        font-weight: 700;
    }

    .invoice small {
        display: block;
        text-align: center;
        font-size: 12px;
        color: #555;
    }

    .divider {
        border-bottom: 1px dashed #aaa;
        margin: 12px 0;
    }

    table {
        width: 100%;
        font-size: 14px;
    }

    th {
        text-align: left;
        color: #777;
        font-size: 13px;
    }

    td {
        padding: 4px 0;
    }

    .totals td {
        font-size: 15px;
        font-weight: 600;
    }

    .footer {
        text-align: center;
        margin-top: 15px;
        font-size: 13px;
    }

    .btn-print {
        width: 100%;
        padding: 12px;
        border: none;
        background: #000;
        color: #fff;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 10px;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .btn-print:hover {
        opacity: 0.85;
    }
</style>

@endsection
