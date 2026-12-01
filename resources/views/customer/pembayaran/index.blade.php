<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Saya - NetSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .navbar {
            background-color: #2563eb;
        }

        .transaction-card {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
        }

        .transaction-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-table th {
            background-color: #f8fafc;
            white-space: nowrap;
        }

        .transaction-total {
            background-color: #eff6ff;
            border-radius: 8px;
        }

        .text-price {
            color: #1d4ed8;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark">
        <div class="container">
            <span class="navbar-brand fw-bold">NetSpace</span>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-5">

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

                <div class="card transaction-card shadow-sm mb-4">

                    <div class="card-header transaction-header p-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                            <div>
                                <div class="text-muted small">
                                    Kode Penyewaan
                                </div>

                                <div class="fw-bold">
                                    {{ $item->kode_penyewaan }}
                                </div>
                            </div>

                            <div class="text-md-end">
                                <div class="text-muted small">
                                    Tanggal Penyewaan
                                </div>

                                <div class="fw-semibold">
                                    {{ $item->tgl_penyewaan->format('d-m-Y H:i') }}
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-body p-3">

                        <h6 class="fw-bold mb-3">
                            Rincian PC yang Dipesan
                        </h6>

                        <div class="table-responsive">
                            <table class="table table-bordered detail-table align-middle">

                                <thead>
                                    <tr>
                                        <th width="50">No.</th>
                                        <th>Nama PC</th>
                                        <th>Waktu Mulai</th>
                                        <th>Durasi</th>
                                        <th>Harga per Jam</th>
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

                                            <td>
                                                {{ $detail->durasi }} jam
                                            </td>

                                            <td>
                                                Rp{{ number_format((float) $detail->harga_per_jam, 0, ',', '.') }}
                                            </td>

                                            <td class="fw-semibold">
                                                Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Belum ada rincian PC.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                        <div class="row justify-content-end mt-3">
                            <div class="col-md-5 col-lg-4">

                                <div class="transaction-total p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">
                                            Total Pembayaran
                                        </span>

                                        <span class="text-price fs-5">
                                            Rp{{ number_format((float) $item->total_biaya, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-between small">
                                        <span>Status Penyewaan</span>

                                        <span class="fw-semibold">
                                            {{ ucfirst(str_replace('_', ' ', $item->status_penyewaan)) }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between small mt-2">
                                        <span>Status Pembayaran</span>

                                        <span>
                                            @if (!$item->pembayaran)
                                                <span class="badge bg-secondary">
                                                    Belum Dibayar
                                                </span>
                                            @elseif ($item->pembayaran->status_pembayaran === 'menunggu')
                                                <span class="badge bg-warning text-dark">
                                                    Menunggu Verifikasi
                                                </span>
                                            @elseif ($item->pembayaran->status_pembayaran === 'disetujui')
                                                <span class="badge bg-success">
                                                    Disetujui
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    Ditolak
                                                </span>
                                            @endif
                                        </span>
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

            <div class="alert alert-info">
                Anda belum memiliki data penyewaan.
            </div>

        @endif

    </main>

</body>
</html>
