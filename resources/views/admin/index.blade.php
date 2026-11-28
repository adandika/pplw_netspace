
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Selamat Datang, Admin!</h4>
        <p class="text-muted">
            Berikut ringkasan aktivitas operasional NetSpace.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row">

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>-</h3>
                    <p>Total PC</p>
                </div>
                <i class="small-box-icon bi bi-pc-display"></i>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>-</h3>
                    <p>PC Tersedia</p>
                </div>
                <i class="small-box-icon bi bi-check-circle"></i>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>-</h3>
                    <p>PC Digunakan</p>
                </div>
                <i class="small-box-icon bi bi-pc-display-horizontal"></i>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>-</h3>
                    <p>Total Penyewaan</p>
                </div>
                <i class="small-box-icon bi bi-receipt"></i>
            </div>
        </div>

    </div>

    {{-- Informasi Dashboard --}}
    <div class="row">

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Aktivitas Penyewaan Terbaru
                    </h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Penyewaan</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        Data aktivitas akan ditampilkan di sini.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Informasi Sistem
                    </h3>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Area Warnet</span>
                        <i class="bi bi-geo-alt text-primary"></i>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Manajemen Sesi</span>
                        <i class="bi bi-clock-history text-primary"></i>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Perpanjangan</span>
                        <i class="bi bi-calendar-plus text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
