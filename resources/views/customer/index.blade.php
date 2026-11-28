
@extends('layouts.app')

@section('title', 'Dashboard Customer')

@section('content')
<div class="container-fluid">

    {{-- Welcome --}}
    <div class="mb-4">
        <h4 class="fw-bold">
            Selamat Datang, {{ Auth::user()->name }}!
        </h4>
        <p class="text-muted">
            Selamat datang di NetSpace. Kelola penyewaan PC dan pantau aktivitas Anda di sini.
        </p>
    </div>

    {{-- Informasi Customer --}}
    <div class="row">

        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3><i class="bi bi-pc-display"></i></h3>
                    <p>Booking PC</p>
                </div>
                <i class="small-box-icon bi bi-calendar-check"></i>
                <a href="#" class="small-box-footer">
                    Lihat Booking <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3><i class="bi bi-wallet2"></i></h3>
                    <p>Pembayaran</p>
                </div>
                <i class="small-box-icon bi bi-cash-stack"></i>
                <a href="{{ route('customer.pembayaran.index') }}" class="small-box-footer">
                    Lihat Pembayaran <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3><i class="bi bi-clock-history"></i></h3>
                    <p>Perpanjangan Sesi</p>
                </div>
                <i class="small-box-icon bi bi-hourglass-split"></i>
                <a href="{{ route('customer.perpanjangan.index') }}" class="small-box-footer">
                    Lihat Perpanjangan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

    </div>

    {{-- Informasi --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="bi bi-info-circle me-2"></i>
                Informasi NetSpace
            </h3>
        </div>

        <div class="card-body">
            <p>
                NetSpace merupakan sistem penyewaan PC warnet yang memudahkan
                customer dalam melakukan booking, pembayaran, dan perpanjangan sesi.
            </p>

            <p class="mb-0 text-muted">
                Gunakan menu yang tersedia untuk mengelola aktivitas penyewaan Anda.
            </p>
        </div>
    </div>

</div>
@endsection
