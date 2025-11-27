@extends('layouts.master')
@section('content')
<section class="content">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header text-white d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(90deg, #0d1b2a, #1b263b);">
                    <h3 class="mb-0 fw-bold">Halaman Checkout Barang</h3>
                </div>

                <div class="card-body bg-light" style="padding: 35px;">
                    <form action="{{ route('detailpenjualan.actioncheckout', $id_penjualan->id) }}"
                          method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Diskon (%)</label>
                            <input type="number" class="form-control shadow-sm" name="diskon" id="diskon"
                                   value="0" placeholder="Masukkan diskon (dalam %)" max="99">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Total Awal (Rp)</label>
                            <input type="number" class="form-control shadow-sm bg-white" id="totalAwal"
                                   value="{{ $totalAwal }}" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Total Akhir Setelah Diskon (Rp)</label>
                            <input type="number" class="form-control shadow-sm bg-white" id="totalAkhir"
                                   name="total_akhir"
                                   value="{{ $totalAkhir }}" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Bayar (Rp)</label>
                            <input type="number" class="form-control shadow-sm" name="bayar" id="bayar"
                                   placeholder="Masukkan jumlah bayar">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Kembali (Rp)</label>
                            <input type="number" class="form-control shadow-sm bg-white"
                                   name="kembali" id="kembali" value="0" readonly>
                        </div>

                        <div class="d-flex justify-content-end gap-3 mt-4">
                            <a class="btn btn-primary" href="{{ route('penjualan.index') }}">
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

<!-- SCRIPT DISKON, TOTAL AKHIR & KEMBALIAN -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const diskonInput = document.getElementById('diskon');
    const totalAwalInput = document.getElementById('totalAwal');
    const totalAkhirInput = document.getElementById('totalAkhir');
    const bayarInput = document.getElementById('bayar');
    const kembaliInput = document.getElementById('kembali');

    const totalAwal = parseFloat(totalAwalInput.value) || 0;

    function updateCheckout() {
        let diskon = parseFloat(diskonInput.value) || 0;
        let bayar = parseFloat(bayarInput.value) || 0;

        if (diskon > 99) {
            alert("Diskon maksimal 99%");
            diskonInput.value = 99;
            diskon = 99;
        }

        let totalAkhir = totalAwal * (100 - diskon) / 100;
        totalAkhirInput.value = totalAkhir.toFixed(0);

        let kembali = bayar - totalAkhir;
        kembaliInput.value = kembali >= 0 ? kembali.toFixed(0) : 0;
    }

    diskonInput.addEventListener('input', updateCheckout);
    bayarInput.addEventListener('input', updateCheckout);

});
</script>

@endsection
