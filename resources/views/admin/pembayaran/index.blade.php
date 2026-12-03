
@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Verifikasi Pembayaran</h3>
        <p class="text-muted mb-0">
            Kelola dan verifikasi pembayaran penyewaan PC NetSpace.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Pembayaran</p>
                            <h3 class="fw-bold mb-0">{{ $pembayaran->total() }}</h3>
                        </div>
                        <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="mb-4">
                <h5 class="fw-bold mb-1">Daftar Pembayaran</h5>
                <p class="text-muted small mb-0">
                    Periksa status pembayaran dan lakukan verifikasi.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Customer</th>
                            <th>Kode Penyewaan</th>
                            <th>Jumlah Bayar</th>
                            <th>Status</th>
                            <th>Verifikator</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran as $item)
                            <tr>
                                <td class="text-muted">
                                    {{ $loop->iteration + ($pembayaran->currentPage() - 1) * $pembayaran->perPage() }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->penyewaan->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->penyewaan->kode_penyewaan ?? '-' }}
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($item->status_pembayaran === 'menunggu')
                                        <span class="badge rounded-pill text-bg-warning">
                                            Menunggu
                                        </span>
                                    @elseif ($item->status_pembayaran === 'disetujui')
                                        <span class="badge rounded-pill text-bg-success">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="badge rounded-pill text-bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->verifier->name ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('admin.pembayaran.show', $item->idpembayaran) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-receipt fs-1 text-muted d-block mb-2"></i>
                                    <h6 class="fw-semibold">Belum Ada Pembayaran</h6>
                                    <p class="text-muted small mb-0">
                                        Data pembayaran akan muncul ketika customer melakukan pembayaran.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $pembayaran->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>
@endsection
