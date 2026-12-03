
@extends('layouts.app')

@section('title', 'Pembayaran Saya')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Pembayaran Saya</h3>
        <p class="text-muted mb-0">
            Lihat rincian penyewaan PC dan status pembayaran Anda.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($penyewaan->count() > 0)

        @foreach ($penyewaan as $item)
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">

                <div class="card-header bg-white p-3">
                    <div class="d-flex flex-wrap justify-content-between gap-3">
                        <div>
                            <small class="text-muted">Kode Penyewaan</small>
                            <div class="fw-bold">
                                {{ $item->kode_penyewaan }}
                            </div>
                        </div>

                        <div class="text-md-end">
                            <small class="text-muted">Tanggal Penyewaan</small>
                            <div class="fw-semibold">
                                {{ $item->tgl_penyewaan->format('d-m-Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-3">

                    <h6 class="fw-bold mb-3">Rincian PC yang Dipesan</h6>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama PC</th>
                                    <th>Waktu Mulai</th>
                                    <th>Durasi</th>
                                    <th>Harga/Jam</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($item->detailPenyewaan as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="fw-semibold">
                                            {{ $detail->pc->nama_pc ?? 'PC tidak tersedia' }}
                                        </td>
                                        <td>
                                            {{ $detail->waktu_mulai
                                                ? $detail->waktu_mulai->format('d-m-Y H:i')
                                                : '-' }}
                                        </td>
                                        <td>{{ $detail->durasi }} jam</td>
                                        <td>
                                            Rp{{ number_format((float) $detail->harga_per_jam, 0, ',', '.') }}
                                        </td>
                                        <td class="fw-semibold">
                                            Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            Belum ada rincian PC.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end mt-3">
                        <div class="col-md-6 col-lg-4">

                            <div class="bg-light rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Total Pembayaran</span>
                                    <h5 class="fw-bold text-primary mb-0">
                                        Rp{{ number_format((float) $item->total_biaya, 0, ',', '.') }}
                                    </h5>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Status Penyewaan</span>
                                    <strong>
                                        {{ ucfirst(str_replace('_', ' ', $item->status_penyewaan)) }}
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Status Pembayaran</span>

                                    @if (!$item->pembayaran)
                                        <span class="badge bg-secondary">Belum Dibayar</span>
                                    @elseif ($item->pembayaran->status_pembayaran === 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                    @elseif ($item->pembayaran->status_pembayaran === 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3">
                                @if (!$item->pembayaran || $item->pembayaran->status_pembayaran === 'ditolak')
                                    <form
                                        action="{{ route('customer.pembayaran.kirim', $item->idpenyewaan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Kirim pembayaran untuk penyewaan ini?')"
                                    >
                                        @csrf

                                        <button type="submit" class="btn btn-primary w-100">
                                            {{ $item->pembayaran ? 'Kirim Ulang Pembayaran' : 'Kirim Pembayaran' }}
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>
                    </div>

                    @if ($item->pembayaran && $item->pembayaran->alasan_penolakan)
                        <div class="alert alert-danger mt-3 mb-0">
                            <strong>Alasan Penolakan:</strong>
                            {{ $item->pembayaran->alasan_penolakan }}
                        </div>
                    @endif

                </div>
            </div>
        @endforeach

        <div class="d-flex justify-content-end">
            {{ $penyewaan->links() }}
        </div>

    @else
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-credit-card fs-1 text-primary"></i>
                </div>

                <h5 class="fw-bold">Belum Ada Pembayaran</h5>
                <p class="text-muted mb-0">
                    Anda belum memiliki data penyewaan.
                    Silakan lakukan pemesanan PC terlebih dahulu.
                </p>

                <a href="{{ route('customer.penyewaan.index') }}"
                   class="btn btn-primary mt-3">
                    Lihat Katalog PC
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
