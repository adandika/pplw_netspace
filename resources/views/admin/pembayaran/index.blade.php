<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran | NetSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Verifikasi Pembayaran</h3>
            <p class="text-muted mb-0">Kelola pembayaran penyewaan PC NetSpace.</p>
        </div>

        <a href="{{ route('admin.home') }}" class="btn btn-outline-secondary">
            Kembali
        </a>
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

    <div class="card border-0 shadow-sm">
        <div class="card-body">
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
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($pembayaran->currentPage() - 1) * $pembayaran->perPage() }}
                                </td>

                                <td>
                                    {{ $item->penyewaan->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->penyewaan->kode_penyewaan ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($item->status_pembayaran === 'menunggu')
                                        <span class="badge text-bg-warning">Menunggu</span>
                                    @elseif ($item->status_pembayaran === 'disetujui')
                                        <span class="badge text-bg-success">Disetujui</span>
                                    @else
                                        <span class="badge text-bg-danger">Ditolak</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->verifier->name ?? '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.pembayaran.show', $item->idpembayaran) }}"
                                       class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pembayaran->links() }}
            </div>
        </div>
    </div>
</div>

</body>
</html>
