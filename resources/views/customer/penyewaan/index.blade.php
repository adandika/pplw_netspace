
@extends('layouts.app')

@section('title', 'Katalog PC')

@section('content')

<style>
    .catalog-page {
        color: #24334a;
    }

    .catalog-heading {
        margin-bottom: 25px;
    }

    .catalog-heading h3 {
        font-weight: 800;
        margin-bottom: 6px;
    }

    .catalog-heading p {
        color: #8492a6;
        margin: 0;
    }

    .catalog-intro {
        background: linear-gradient(115deg, #0754b8, #1976ed);
        color: white;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .catalog-intro h4 {
        font-weight: 800;
        margin-bottom: 7px;
    }

    .catalog-intro p {
        opacity: .85;
        margin: 0;
        font-size: 14px;
    }

    .catalog-intro-icon {
        font-size: 55px;
        opacity: .85;
    }

    .catalog-section-title {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .catalog-section-subtitle {
        color: #8492a6;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .pc-card {
        height: 100%;
        background: white;
        border: 1px solid #e9eef6;
        border-radius: 16px;
        overflow: hidden;
        transition: .2s;
        box-shadow: 0 4px 14px rgba(30, 60, 100, .035);
    }

    .pc-card:hover {
        transform: translateY(-3px);
        border-color: #1769d2;
        box-shadow: 0 8px 20px rgba(30, 60, 100, .08);
    }

    .pc-card-top {
        background: #edf4ff;
        padding: 23px;
        text-align: center;
        position: relative;
    }

    .pc-card-top i {
        font-size: 65px;
        color: #1769d2;
    }

    .pc-status {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #e3f8eb;
        color: #159653;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .pc-card-body {
        padding: 18px;
    }

    .pc-card-body h5 {
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .pc-category {
        color: #1769d2;
        font-size: 12px;
        font-weight: 700;
    }

    .pc-specification {
        color: #8492a6;
        font-size: 12px;
        line-height: 1.7;
        min-height: 40px;
        margin-top: 13px;
        white-space: pre-line;
    }

    .pc-area {
        font-size: 12px;
        color: #64748b;
        margin-top: 10px;
    }

    .pc-price {
        color: #1769d2;
        font-size: 19px;
        font-weight: 800;
    }

    .pc-price small {
        color: #8492a6;
        font-size: 12px;
        font-weight: 400;
    }

    .select-pc {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #1769d2;
        cursor: pointer;
    }

    .select-pc input {
        width: 17px;
        height: 17px;
        cursor: pointer;
    }

    .booking-settings {
        background: #f5f8fd;
        border: 1px solid #e5edf9;
        border-radius: 12px;
        padding: 15px;
        margin-top: 16px;
    }

    .booking-settings h6 {
        font-weight: 800;
        font-size: 13px;
        margin-bottom: 14px;
    }

    .booking-settings label {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .booking-settings .form-control {
        border-radius: 8px;
        font-size: 13px;
        border-color: #dce5f1;
    }

    .subtotal-box {
        background: white;
        padding: 10px 12px;
        border-radius: 9px;
        font-size: 12px;
    }

    .subtotal-pc {
        color: #1769d2;
        font-weight: 800;
    }

    .summary-card {
        background: white;
        border: 1px solid #e9eef6;
        border-radius: 16px;
        padding: 23px;
        box-shadow: 0 4px 14px rgba(30, 60, 100, .04);
        position: sticky;
        top: 20px;
    }

    .summary-card h5 {
        font-size: 17px;
        font-weight: 800;
    }

    .summary-total {
        background: #edf4ff;
        border-radius: 12px;
        padding: 16px;
    }

    .summary-total small {
        color: #64748b;
    }

    .summary-total h3 {
        color: #1769d2;
        font-weight: 800;
        margin: 5px 0 0;
    }

    .empty-catalog {
        background: white;
        border: 1px solid #e9eef6;
        border-radius: 16px;
        padding: 55px 20px;
        text-align: center;
    }

    .empty-catalog i {
        font-size: 55px;
        color: #1769d2;
    }

    .empty-catalog h5 {
        font-weight: 800;
        margin-top: 15px;
    }

    @media(max-width: 768px) {
        .catalog-intro {
            padding: 20px;
        }

        .catalog-intro-icon {
            font-size: 40px;
        }

        .summary-card {
            position: static;
        }
    }
</style>

<div class="container-fluid catalog-page">

    {{-- HEADER --}}
    <div class="catalog-heading">
        <h3>Katalog PC</h3>
        <p>Pilih perangkat gaming favoritmu dan tentukan jadwal penyewaan.</p>
    </div>

    {{-- INTRO BANNER --}}
    <div class="catalog-intro">
        <div>
            <h4>Find Your Gaming Station!</h4>
            <p>Pilih PC yang tersedia dan nikmati pengalaman gaming bersama NetSpace.</p>
        </div>
        <i class="bi bi-controller catalog-intro-icon"></i>
    </div>

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3">
            <strong><i class="bi bi-exclamation-circle me-1"></i> Pemesanan gagal</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.penyewaan.store') }}" method="POST">
        @csrf

        @if ($pc->isEmpty())

            <div class="empty-catalog">
                <i class="bi bi-pc-display-horizontal"></i>
                <h5>Belum Ada PC Tersedia</h5>
                <p class="text-muted mb-0">
                    Silakan kembali lagi nanti untuk melihat PC yang tersedia.
                </p>
            </div>

        @else

            <div class="row g-4">

                {{-- DAFTAR PC --}}
                <div class="col-xl-9">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="catalog-section-title">Available PCs</h5>
                            <p class="catalog-section-subtitle mb-0">
                                {{ $pc->count() }} PC tersedia untuk dipilih
                            </p>
                        </div>

                        <span class="badge rounded-pill text-bg-light px-3 py-2">
                            <i class="bi bi-pc-display me-1"></i>
                            NetSpace
                        </span>
                    </div>

                    <div class="row g-3">

                        @foreach ($pc as $item)

                            <div class="col-lg-6 col-md-6">

                                <div class="pc-card">

                                    {{-- PC IMAGE / ICON --}}
                                    <div class="pc-card-top">
                                        <span class="pc-status">
                                            <i class="bi bi-circle-fill me-1"></i>
                                            Available
                                        </span>

                                        <i class="bi bi-pc-display-horizontal"></i>
                                    </div>

                                    <div class="pc-card-body">

                                        {{-- PC NAME --}}
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <div>
                                                <h5>{{ $item->nama_pc }}</h5>

                                                <span class="pc-category">
                                                    {{ $item->kategori?->nama_kategori ?? 'Standard PC' }}
                                                </span>
                                            </div>

                                            <label class="select-pc">
                                                <input
                                                    type="checkbox"
                                                    class="pilih-pc"
                                                    name="pc_ids[]"
                                                    value="{{ $item->idpc }}"
                                                    id="pc{{ $item->idpc }}"
                                                    data-harga="{{ $item->harga_per_jam }}"
                                                    @checked(in_array($item->idpc, old('pc_ids', [])))
                                                >
                                                Pilih
                                            </label>
                                        </div>

                                        {{-- SPECIFICATION --}}
                                        <div class="pc-specification">
                                            <i class="bi bi-cpu me-1"></i>
                                            {{ $item->spesifikasi ?: 'Spesifikasi belum tersedia.' }}
                                        </div>

                                        <div class="pc-area">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            {{ $item->area?->nama_area ?? '-' }}
                                        </div>

                                        <hr>

                                        {{-- PRICE --}}
                                        <div class="pc-price">
                                            Rp{{ number_format((float) $item->harga_per_jam, 0, ',', '.') }}
                                            <small>/ jam</small>
                                        </div>

                                        {{-- BOOKING SETTINGS --}}
                                        <div
                                            class="booking-settings pengaturan-pc"
                                            id="pengaturan{{ $item->idpc }}"
                                            style="display: none;"
                                        >

                                            <h6>
                                                <i class="bi bi-calendar-check me-1 text-primary"></i>
                                                Pengaturan Penyewaan
                                            </h6>

                                            <div class="mb-3">
                                                <label class="form-label">Waktu Mulai</label>

                                                <input
                                                    type="datetime-local"
                                                    class="form-control waktu-mulai"
                                                    name="waktu_mulai[{{ $item->idpc }}]"
                                                    value="{{ old('waktu_mulai.' . $item->idpc) }}"
                                                    min="{{ now()->format('Y-m-d\TH:i') }}"
                                                >
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Durasi Penyewaan</label>

                                                <div class="input-group">
                                                    <input
                                                        type="number"
                                                        class="form-control durasi"
                                                        name="durasi[{{ $item->idpc }}]"
                                                        min="1"
                                                        step="1"
                                                        value="{{ old('durasi.' . $item->idpc, 1) }}"
                                                    >
                                                    <span class="input-group-text">Jam</span>
                                                </div>
                                            </div>

                                            <div class="subtotal-box d-flex justify-content-between">
                                                <span>Subtotal PC</span>
                                                <strong class="subtotal-pc">Rp0</strong>
                                            </div>

                                        </div>

                                    </div>
                                </div>

                            </div>

                        @endforeach

                    </div>
                </div>

                {{-- BOOKING SUMMARY --}}
                <div class="col-xl-3">

                    <div class="summary-card">

                        <h5>
                            <i class="bi bi-receipt me-2 text-primary"></i>
                            Booking Summary
                        </h5>

                        <p class="text-muted small">
                            Ringkasan PC yang kamu pilih.
                        </p>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small">Jumlah PC Dipilih</span>
                            <strong id="jumlah-pc">0 PC</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small">Status</span>
                            <span class="badge bg-primary" id="status-pilihan">
                                Belum Memilih
                            </span>
                        </div>

                        <hr>

                        <div class="summary-total">
                            <small>Total Biaya Penyewaan</small>
                            <h3 id="total-biaya">Rp0</h3>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100 mt-4 py-2 fw-semibold"
                            id="tombol-pesan"
                            disabled
                        >
                            <i class="bi bi-calendar-check me-2"></i>
                            Buat Pemesanan
                        </button>

                        <p class="text-muted text-center mt-3 mb-0"
                           style="font-size: 11px;">
                            <i class="bi bi-shield-check me-1"></i>
                            Pastikan jadwal sudah benar sebelum memesan.
                        </p>

                    </div>

                </div>

            </div>

        @endif

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxPC = document.querySelectorAll('.pilih-pc');
    const jumlahPC = document.getElementById('jumlah-pc');
    const totalBiaya = document.getElementById('total-biaya');
    const tombolPesan = document.getElementById('tombol-pesan');
    const statusPilihan = document.getElementById('status-pilihan');

    if (!checkboxPC.length) {
        return;
    }

    function formatRupiah(nilai) {
        return 'Rp' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(nilai);
    }

    function hitungTotal() {

        let jumlah = 0;
        let total = 0;

        checkboxPC.forEach(function (checkbox) {

            const id = checkbox.value;
            const pengaturan = document.getElementById('pengaturan' + id);

            const durasiInput = pengaturan.querySelector('.durasi');
            const waktuInput = pengaturan.querySelector('.waktu-mulai');
            const subtotalElement = pengaturan.querySelector('.subtotal-pc');

            if (checkbox.checked) {

                pengaturan.style.display = 'block';

                const harga = parseFloat(checkbox.dataset.harga) || 0;
                const durasi = Math.max(parseInt(durasiInput.value) || 0, 0);

                const subtotal = harga * durasi;

                subtotalElement.textContent = formatRupiah(subtotal);

                jumlah++;
                total += subtotal;

                waktuInput.required = true;
                durasiInput.required = true;

            } else {

                pengaturan.style.display = 'none';

                waktuInput.required = false;
                durasiInput.required = false;

                subtotalElement.textContent = 'Rp0';
            }

        });

        jumlahPC.textContent = jumlah + ' PC';
        totalBiaya.textContent = formatRupiah(total);

        tombolPesan.disabled = jumlah === 0;

        if (jumlah > 0) {
            statusPilihan.textContent = 'Dipilih';
            statusPilihan.className = 'badge bg-success';
        } else {
            statusPilihan.textContent = 'Belum Memilih';
            statusPilihan.className = 'badge bg-primary';
        }
    }

    checkboxPC.forEach(function (checkbox) {

        const id = checkbox.value;
        const pengaturan = document.getElementById('pengaturan' + id);

        checkbox.addEventListener('change', hitungTotal);

        pengaturan.querySelector('.durasi')
            .addEventListener('input', hitungTotal);

        pengaturan.querySelector('.waktu-mulai')
            .addEventListener('input', hitungTotal);

    });

    hitungTotal();

});
</script>
@endpush
