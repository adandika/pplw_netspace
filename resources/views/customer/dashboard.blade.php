
@extends('layouts.app')

@section('title', 'Dashboard Customer')

@section('content')
<style>
    .customer-dashboard {
        color: #172b4d;
    }

    .welcome-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .welcome-section h3 {
        font-weight: 800;
        margin-bottom: 5px;
    }

    .welcome-section p {
        color: #8492a6;
        margin: 0;
    }

    .dashboard-panel {
        background: #fff;
        border: 1px solid #edf1f7;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(30, 60, 100, .04);
        height: 100%;
    }

    .active-station {
        background: linear-gradient(135deg, #0754b8, #1976ed);
        color: white;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(23, 105, 210, .2);
    }

    .station-label {
        font-size: 11px;
        letter-spacing: 1px;
        opacity: .8;
        text-transform: uppercase;
    }

    .station-name {
        font-size: 30px;
        font-weight: 800;
        margin: 12px 0 4px;
    }

    .station-info {
        font-size: 13px;
        opacity: .85;
    }

    .station-detail {
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 12px;
        padding: 15px;
        height: 100%;
    }

    .station-detail small {
        display: block;
        opacity: .75;
        margin-bottom: 7px;
    }

    .station-detail strong {
        font-size: 20px;
    }

    .section-heading {
        font-size: 17px;
        font-weight: 750;
        margin-bottom: 16px;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px;
        border: 1px solid #edf1f7;
        border-radius: 13px;
        text-decoration: none;
        color: #24334a;
        margin-bottom: 12px;
        transition: .2s;
    }

    .quick-action:hover {
        border-color: #1769d2;
        background: #f6f9ff;
        color: #1769d2;
        transform: translateY(-2px);
    }

    .quick-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: #eaf2ff;
        color: #1769d2;
        font-size: 20px;
        flex-shrink: 0;
    }

    .quick-action strong {
        display: block;
        font-size: 14px;
    }

    .quick-action small {
        color: #8492a6;
        font-size: 12px;
    }

    .pc-card {
        border: 1px solid #edf1f7;
        border-radius: 14px;
        padding: 15px;
        height: 100%;
        transition: .2s;
    }

    .pc-card:hover {
        border-color: #1769d2;
        box-shadow: 0 5px 15px rgba(30, 60, 100, .07);
    }

    .pc-icon {
        height: 105px;
        border-radius: 10px;
        background: #f1f5fc;
        display: grid;
        place-items: center;
        color: #1769d2;
        font-size: 48px;
        margin-bottom: 13px;
    }

    .pc-card h6 {
        font-weight: 750;
        margin-bottom: 5px;
    }

    .pc-card p {
        color: #8492a6;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .pc-price {
        color: #1769d2;
        font-weight: 800;
        font-size: 14px;
    }

    .status-available {
        display: inline-block;
        background: #e5f8ed;
        color: #159653;
        border-radius: 20px;
        padding: 4px 9px;
        font-size: 10px;
        font-weight: 700;
    }

    .promo-banner {
        background: linear-gradient(110deg, #e9efff, #dce8ff);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .promo-banner h6 {
        color: #1457b0;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .promo-banner p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .promo-icon {
        font-size: 38px;
        color: #1769d2;
    }

    .empty-station {
        background: #f5f8fd;
        border-radius: 14px;
        padding: 28px 15px;
        text-align: center;
    }

    .empty-station i {
        font-size: 35px;
        color: #1769d2;
    }

    @media(max-width: 768px) {
        .welcome-section {
            align-items: flex-start;
        }

        .station-name {
            font-size: 25px;
        }

        .promo-banner {
            align-items: flex-start;
        }
    }
</style>

<div class="container-fluid customer-dashboard">

    {{-- WELCOME --}}
    <div class="welcome-section">
        <div>
            <h3>
                Welcome Back, {{ Auth::user()->name }}! 👋
            </h3>
            <p>Ready for another great gaming session?</p>
        </div>

        <div class="d-none d-md-flex align-items-center gap-2">
            <span class="badge rounded-pill text-bg-light p-2">
                <i class="bi bi-person-circle me-1"></i>
                Customer
            </span>
        </div>
    </div>

    {{-- ACTIVE STATION --}}
    @php
        $detailAktif = $penyewaanAktif?->detailPenyewaan
            ->first(fn ($detail) => $detail->sesi &&
                $detail->sesi->status_sesi !== 'selesai');
    @endphp

    @if($detailAktif)
        <div class="active-station mb-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="station-label">Active Station</span>
                    <h2 class="station-name">
                        {{ $detailAktif->pc->nama_pc ?? 'PC Aktif' }}
                    </h2>
                    <div class="station-info">
                        {{ $detailAktif->pc->kategori->nama_kategori ?? 'PC' }}
                        ·
                        {{ $detailAktif->pc->area->nama_area ?? 'Area Warnet' }}
                    </div>
                </div>

                <span class="badge bg-success rounded-pill">
                    <i class="bi bi-circle-fill me-1"></i>
                    LIVE CONNECTED
                </span>
            </div>

            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <div class="station-detail">
                        <small>Durasi Penyewaan</small>
                        <strong>{{ $detailAktif->durasi }} Jam</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="station-detail">
                        <small>Biaya Sesi</small>
                        <strong>
                            Rp {{ number_format($detailAktif->subtotal, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('customer.perpanjangan.index') }}"
                class="btn btn-light fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>
                    Extend Session
                </a>
            </div>

            <form action="{{ route('customer.sesi.checkout', $detailAktif->sesi->idsesi) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="btn btn-danger fw-semibold"
                            onclick="return confirm('Apakah Anda yakin ingin mengakhiri sesi {{ $detailAktif->pc->nama_pc ?? 'PC ini' }} sekarang?')">
                        <i class="bi bi-stop-circle me-1"></i>
                        End Session
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="dashboard-panel mb-4">
            <div class="empty-station">
                <i class="bi bi-pc-display"></i>
                <h6 class="fw-bold mt-2">Belum Ada Sesi Aktif</h6>
                <p class="text-muted small mb-3">
                    Booking PC sekarang dan mulai pengalaman gaming Anda.
                </p>
                <a href="{{ route('customer.penyewaan.index') }}"
                   class="btn btn-primary btn-sm px-4">
                    <i class="bi bi-calendar-plus me-1"></i>
                    Book a PC
                </a>
            </div>
        </div>
    @endif

    {{-- QUICK ACTIONS --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="dashboard-panel">
                <div class="d-flex justify-content-between">
                    <h5 class="section-heading">Quick Actions</h5>
                    <small class="text-muted">Tap to launch</small>
                </div>

                <a href="{{ route('customer.penyewaan.index') }}"
                   class="quick-action">
                    <div class="quick-icon">
                        <i class="bi bi-pc-display"></i>
                    </div>
                    <div class="flex-grow-1">
                        <strong>Book a PC</strong>
                        <small>Find and reserve available PCs</small>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </a>

                <a href="{{ route('customer.pembayaran.index') }}"
                   class="quick-action mb-0">
                    <div class="quick-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="flex-grow-1">
                        <strong>View Transactions</strong>
                        <small>View payment and booking history</small>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-panel">
                <h5 class="section-heading">Your Activity</h5>

                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-muted">
                        <i class="bi bi-calendar-check me-2"></i>
                        Total Booking
                    </span>
                    <strong>{{ $totalPenyewaan }}</strong>
                </div>

                <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                    <span class="text-muted">
                        <i class="bi bi-wallet2 me-2"></i>
                        Menunggu Pembayaran
                    </span>
                    <strong class="text-warning">{{ $menungguPembayaran }}</strong>
                </div>

                <div class="d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted">
                        <i class="bi bi-controller me-2"></i>
                        Sesi Berlangsung
                    </span>
                    <strong class="text-success">{{ $sedangBerlangsung }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- AVAILABLE PCS --}}
    <div class="dashboard-panel mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="section-heading mb-1">Available PCs</h5>
                <small class="text-muted">
                    Find and choose your perfect setup
                </small>
            </div>

            <a href="{{ route('customer.penyewaan.index') }}"
               class="text-primary text-decoration-none fw-semibold small">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if($pcTersedia->isEmpty())
            <div class="text-center py-4">
                <i class="bi bi-pc-display fs-1 text-muted"></i>
                <p class="text-muted mt-2 mb-0">
                    Belum ada PC yang tersedia saat ini.
                </p>
            </div>
        @else
            <div class="row g-3">
                @foreach($pcTersedia as $pc)
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="pc-card">
                            <div class="pc-icon">
                                <i class="bi bi-pc-display-horizontal"></i>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6>{{ $pc->nama_pc }}</h6>
                                <span class="status-available">Available</span>
                            </div>

                            <p class="mb-2">
                                {{ $pc->kategori->nama_kategori ?? 'Standard' }}
                                ·
                                {{ $pc->area->nama_area ?? 'Area' }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="pc-price">
                                    Rp {{ number_format($pc->harga_per_jam, 0, ',', '.') }}/hr
                                </span>
                            </div>

                            <a href="{{ route('customer.penyewaan.index') }}"
                               class="btn btn-primary btn-sm w-100 mt-3">
                                Book
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- PROMO BANNER --}}
    <div class="promo-banner mb-4">
        <div>
            <h6>
                <i class="bi bi-gift-fill me-1"></i>
                Enjoy Your Gaming Session!
            </h6>
            <p>
                Temukan PC yang sesuai dan nikmati pengalaman gaming bersama NetSpace.
            </p>
        </div>

        <i class="bi bi-controller promo-icon"></i>
    </div>

    {{-- RECENT TRANSACTIONS --}}
    <div class="dashboard-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="section-heading mb-0">Recent Transactions</h5>
            <a href="{{ route('customer.pembayaran.index') }}"
               class="text-primary text-decoration-none small fw-semibold">
                View History
            </a>
        </div>

        @if($penyewaanTerbaru->isEmpty())
            <div class="text-center py-4">
                <i class="bi bi-receipt fs-1 text-muted"></i>
                <p class="text-muted mt-2 mb-0">
                    Belum ada transaksi.
                </p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penyewaanTerbaru as $item)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $item->kode_penyewaan }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->tgl_penyewaan)->format('d M Y') }}
                                </td>
                                <td>
                                    Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if(!$item->pembayaran)
                                        <span class="badge bg-secondary">Belum Bayar</span>
                                    @elseif($item->pembayaran->status_pembayaran == 'disetujui')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($item->pembayaran->status_pembayaran == 'menunggu')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
