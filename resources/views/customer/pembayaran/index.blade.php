<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Saya - NetSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary">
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
            <p class="text-muted">
                Lihat penyewaan dan kirim pembayaran untuk penyewaan Anda.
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

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Kode Penyewaan</th>
                                    <th>Waktu Mulai</th>
                                    <th>Durasi</th>
                                    <th>Total Biaya</th>
                                    <th>Status Penyewaan</th>
                                    <th>Status Pembayaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($penyewaan as $item)
                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $item->kode_penyewaan }}
                                        </td>

                                        <td>
                                            {{ $item->waktu_mulai->format('d-m-Y H:i') }}
                                        </td>

                                        <td>
                                            {{ $item->durasi }} jam
                                        </td>

                                        <td>
                                            Rp{{ number_format((float) $item->total_biaya, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            {{ ucfirst(str_replace('_', ' ', $item->status_penyewaan)) }}
                                        </td>

                                        <td>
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
                                        </td>

                                        <td>
                                            @if (!$item->pembayaran || $item->pembayaran->status_pembayaran === 'ditolak')
                                                <form
                                                    action="{{ route('customer.pembayaran.kirim', $item->idpenyewaan) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Kirim pembayaran untuk penyewaan ini?')"
                                                >
                                                    @csrf

                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        {{ $item->pembayaran ? 'Kirim Ulang' : 'Kirim Pembayaran' }}
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>

                                    @if ($item->pembayaran && $item->pembayaran->alasan_penolakan)
                                        <tr>
                                            <td colspan="7">
                                                <div class="alert alert-danger mb-0 py-2">
                                                    <strong>Alasan penolakan:</strong>
                                                    {{ $item->pembayaran->alasan_penolakan }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    {{ $penyewaan->links() }}

                </div>
            </div>

        @else

            <div class="alert alert-info">
                Anda belum memiliki data penyewaan.
            </div>

        @endif

    </main>

</body>
</html>
