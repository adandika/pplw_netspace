
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="page-heading">
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, {{ auth()->user()->name }}! Berikut ringkasan aktivitas operasional NetSpace.</p>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat stat-blue">
            <div>
                <p>Total PC</p>
                <h3>{{ $totalPc }}</h3>
                <span>Seluruh komputer</span>
            </div>
            <i class="bi bi-pc-display"></i>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat stat-green">
            <div>
                <p>PC Tersedia</p>
                <h3>-</h3>
                <span>Status ketersediaan PC</span>
            </div>
            <i class="bi bi-check-circle"></i>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat stat-orange">
            <div>
                <p>PC Digunakan</p>
                <h3>-</h3>
                <span>PC sedang digunakan</span>
            </div>
            <i class="bi bi-display"></i>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat stat-purple">
            <div>
                <p>Total Penyewaan</p>
                <h3>{{ $totalPenyewaan }}</h3>
                <span>Seluruh transaksi</span>
            </div>
            <i class="bi bi-receipt"></i>
        </div>
    </div>

</div>

{{-- GRAFIK DAN RINGKASAN --}}
<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="dashboard-panel h-100">

            <div class="panel-heading">
                <div>
                    <h5>Revenue Overview</h5>
                    <p>Ringkasan pendapatan operasional</p>
                </div>

                <span class="panel-icon">
                    <i class="bi bi-graph-up"></i>
                </span>
            </div>

            <div class="chart-placeholder">
                <i class="bi bi-bar-chart-line"></i>
                <h6>Belum Ada Data Pendapatan</h6>
                <p>Grafik akan ditampilkan setelah tersedia data transaksi pembayaran.</p>
            </div>

        </div>
    </div>

    <div class="col-lg-4">
        <div class="dashboard-panel h-100">

            <div class="panel-heading">
                <div>
                    <h5>System Overview</h5>
                    <p>Menu operasional NetSpace</p>
                </div>
            </div>

            <div class="system-list">

                <a href="{{ route('admin.area_warnet.index') }}">
                    <span class="system-icon blue">
                        <i class="bi bi-geo-alt"></i>
                    </span>
                    <span>Area Warnet</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

                <a href="{{ route('admin.pc.index') }}">
                    <span class="system-icon green">
                        <i class="bi bi-pc-display"></i>
                    </span>
                    <span>Manajemen PC</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

                <a href="{{ route('admin.sesi.index') }}">
                    <span class="system-icon orange">
                        <i class="bi bi-clock-history"></i>
                    </span>
                    <span>Manajemen Sesi</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

                <a href="{{ route('admin.perpanjangan.index') }}">
                    <span class="system-icon purple">
                        <i class="bi bi-hourglass-split"></i>
                    </span>
                    <span>Perpanjangan</span>
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>

            </div>

        </div>
    </div>

</div>

{{-- TRANSAKSI TERBARU --}}
<div class="dashboard-panel">

    <div class="panel-heading">
        <div>
            <h5>Recent Transactions</h5>
            <p>Daftar aktivitas penyewaan terbaru</p>
        </div>

        <a href="{{ route('admin.pembayaran.index') }}" class="panel-link">
            Lihat Pembayaran <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table dashboard-table align-middle mb-0">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Penyewaan</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penyewaanTerbaru as $index => $penyewaan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">
                            {{ $penyewaan->kode_penyewaan }}
                        </td>
                        <td>
                            {{ $penyewaan->user->name ?? '-' }}
                        </td>
                        <td>
                            {{ $penyewaan->tgl_penyewaan
                                ? \Carbon\Carbon::parse($penyewaan->tgl_penyewaan)->format('d/m/Y')
                                : '-' }}
                        </td>
                        <td>
                            <span class="status-label">
                                {{ ucfirst($penyewaan->status_penyewaan) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-table">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada aktivitas penyewaan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

@push('scripts')
<style>
    .dashboard-stat {
        min-height: 145px;
        padding: 22px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 3px 12px rgba(30, 60, 100, 0.05);
    }

    .dashboard-stat p {
        font-size: 14px;
        margin-bottom: 9px;
        font-weight: 500;
    }

    .dashboard-stat h3 {
        font-size: 29px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .dashboard-stat span {
        font-size: 12px;
        opacity: 0.8;
    }

    .dashboard-stat > i {
        font-size: 42px;
        opacity: 0.25;
    }

    .stat-blue {
        background: #1769d2;
        color: white;
    }

    .stat-green {
        background: #e6f7ed;
        color: #198754;
    }

    .stat-orange {
        background: #fff3dc;
        color: #a56b00;
    }

    .stat-purple {
        background: #eeeaff;
        color: #6650b8;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #e5eaf3;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(30, 60, 100, 0.04);
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .panel-heading h5 {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .panel-heading p {
        font-size: 12px;
        color: #8995a8;
        margin: 0;
    }

    .panel-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf2ff;
        color: #1769d2;
        border-radius: 8px;
    }

    .chart-placeholder {
        min-height: 250px;
        background: #f8faff;
        border: 1px dashed #d9e3f2;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px;
    }

    .chart-placeholder > i {
        font-size: 42px;
        color: #8aafe5;
        margin-bottom: 12px;
    }

    .chart-placeholder h6 {
        font-size: 14px;
        font-weight: 700;
    }

    .chart-placeholder p {
        font-size: 12px;
        color: #8995a8;
        max-width: 300px;
        margin-bottom: 0;
    }

    .system-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .system-list a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 9px;
        color: #34445d;
        border-radius: 8px;
        font-size: 13px;
    }

    .system-list a:hover {
        background: #f4f7fc;
        color: #1769d2;
    }

    .system-list a > i {
        color: #9aa6b8;
        font-size: 12px;
    }

    .system-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .system-icon.blue {
        background: #eaf2ff;
        color: #1769d2;
    }

    .system-icon.green {
        background: #e6f7ed;
        color: #198754;
    }

    .system-icon.orange {
        background: #fff3dc;
        color: #a56b00;
    }

    .system-icon.purple {
        background: #eeeaff;
        color: #6650b8;
    }

    .panel-link {
        color: #1769d2;
        font-size: 12px;
        font-weight: 600;
    }

    .dashboard-table thead th {
        background: #f6f8fc;
        color: #53627a;
        font-size: 12px;
        font-weight: 600;
        padding: 13px;
        border-bottom: 1px solid #e5eaf3;
    }

    .dashboard-table tbody td {
        font-size: 13px;
        padding: 14px 13px;
        color: #53627a;
    }

    .status-label {
        display: inline-block;
        background: #eaf2ff;
        color: #1769d2;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
    }

    .empty-table {
        text-align: center;
        padding: 35px !important;
        color: #8995a8 !important;
    }

    .empty-table i {
        display: block;
        font-size: 30px;
        margin-bottom: 8px;
    }

    .empty-table p {
        margin: 0;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .dashboard-stat {
            min-height: 120px;
        }

        .panel-heading {
            gap: 10px;
        }
    }
</style>
@endpush
