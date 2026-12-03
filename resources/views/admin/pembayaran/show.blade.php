
@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Pembayaran</h3>
            <p class="text-muted mb-0">
                Informasi pembayaran dan daftar PC yang disewa.
            </p>
        </div>

        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-receipt text-primary me-2"></i>
                Informasi Pembayaran
            </h5>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <tr>
                        <th width="230" class="text-muted fw-semibold">ID Pembayaran</th>
                        <td>{{ $pembayaran->idpembayaran }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Kode Penyewaan</th>
                        <td>{{ $pembayaran->penyewaan->kode_penyewaan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Customer</th>
                        <td>{{ $pembayaran->penyewaan->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Tanggal Pembayaran</th>
                        <td>
                            {{ $pembayaran->tgl_pembayaran
                                ? $pembayaran->tgl_pembayaran->format('d-m-Y H:i')
                                : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Jumlah Bayar</th>
                        <td class="fw-bold text-primary">
                            Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Status Pembayaran</th>
                        <td>
                            @if ($pembayaran->status_pembayaran === 'menunggu')
                                <span class="badge rounded-pill text-bg-warning">Menunggu</span>
                            @elseif ($pembayaran->status_pembayaran === 'disetujui')
                                <span class="badge rounded-pill text-bg-success">Disetujui</span>
                            @else
                                <span class="badge rounded-pill text-bg-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Diverifikasi Oleh</th>
                        <td>{{ $pembayaran->verifier->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Waktu Verifikasi</th>
                        <td>
                            {{ $pembayaran->waktu_verifikasi
                                ? $pembayaran->waktu_verifikasi->format('d-m-Y H:i')
                                : '-' }}
                        </td>
                    </tr>
                </table>
            </div>

        </div>
    </div>

    {{-- DAFTAR PC --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="mb-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-pc-display text-primary me-2"></i>
                    Daftar PC yang Disewa
                </h5>
                <p class="text-muted small mb-0">
                    Informasi komputer dan status sesi penyewaan.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama PC</th>
                            <th>Durasi</th>
                            <th>Harga Per Jam</th>
                            <th>Subtotal</th>
                            <th>Status Sesi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran->penyewaan->detailPenyewaan as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $detail->pc->nama_pc ?? 'PC tidak ditemukan' }}
                                </td>

                                <td>{{ $detail->durasi }} jam</td>

                                <td>
                                    Rp{{ number_format($detail->harga_per_jam, 0, ',', '.') }}
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if (!$detail->sesi)
                                        <span class="badge rounded-pill text-bg-secondary">
                                            Belum Check-in
                                        </span>
                                    @elseif ($detail->sesi->status_sesi === 'aktif')
                                        <span class="badge rounded-pill text-bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if (
                                        $pembayaran->status_pembayaran === 'disetujui'
                                        && in_array(
                                            $pembayaran->penyewaan->status_penyewaan,
                                            ['dikonfirmasi', 'berlangsung'],
                                            true
                                        )
                                        && !$detail->sesi
                                    )
                                        <form
                                            action="{{ route('admin.sesi.checkin', $detail->iddetail_penyewaan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin melakukan Check-in PC ini?')"
                                        >
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                                Check-in
                                            </button>
                                        </form>
                                    @elseif ($detail->sesi)
                                        <span class="text-muted small">Tidak tersedia</span>
                                    @else
                                        <span class="text-muted small">Menunggu persetujuan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-pc-display fs-1 text-muted d-block mb-2"></i>
                                    <h6 class="fw-semibold">Belum Ada PC</h6>
                                    <p class="text-muted small mb-0">
                                        Belum ada PC dalam penyewaan ini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- TINDAKAN VERIFIKASI --}}
    @if ($pembayaran->status_pembayaran === 'menunggu')
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-1">
                    <i class="bi bi-shield-check text-primary me-2"></i>
                    Tindakan Verifikasi
                </h5>
                <p class="text-muted small mb-4">
                    Tentukan keputusan terhadap pembayaran customer.
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-start">

                    <form
                        action="{{ route('admin.pembayaran.setujui', $pembayaran->idpembayaran) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle me-1"></i>
                            Setujui Pembayaran
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.pembayaran.tolak', $pembayaran->idpembayaran) }}"
                        method="POST"
                        class="flex-grow-1"
                        style="max-width: 450px;"
                    >
                        @csrf
                        @method('PATCH')

                        <div class="mb-2">
                            <label for="alasan_penolakan" class="form-label fw-semibold">
                                Alasan Penolakan
                            </label>

                            <input
                                type="text"
                                name="alasan_penolakan"
                                id="alasan_penolakan"
                                class="form-control @error('alasan_penolakan') is-invalid @enderror"
                                placeholder="Masukkan alasan penolakan"
                                value="{{ old('alasan_penolakan') }}"
                                required
                            >

                            @error('alasan_penolakan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menolak pembayaran ini?')"
                        >
                            <i class="bi bi-x-circle me-1"></i>
                            Tolak Pembayaran
                        </button>
                    </form>

                </div>
            </div>
        </div>
    @endif

</div>
@endsection
