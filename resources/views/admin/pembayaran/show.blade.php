<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran | NetSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('admin.pembayaran.index') }}"
           class="btn btn-outline-secondary mb-3">
            Kembali
        </a>

        <h3 class="fw-bold mb-1">Detail Pembayaran</h3>
        <p class="text-muted mb-0">Informasi pembayaran dan daftar PC yang disewa.</p>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Informasi Pembayaran</h5>

            <table class="table">
                <tr>
                    <th width="220">ID Pembayaran</th>
                    <td>{{ $pembayaran->idpembayaran }}</td>
                </tr>
                <tr>
                    <th>Kode Penyewaan</th>
                    <td>{{ $pembayaran->penyewaan->kode_penyewaan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Customer</th>
                    <td>{{ $pembayaran->penyewaan->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pembayaran</th>
                    <td>
                        {{ $pembayaran->tgl_pembayaran
                            ? $pembayaran->tgl_pembayaran->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
                <tr>
                    <th>Jumlah Bayar</th>
                    <td>
                        Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <th>Status Pembayaran</th>
                    <td>
                        @if ($pembayaran->status_pembayaran === 'menunggu')
                            <span class="badge text-bg-warning">Menunggu</span>
                        @elseif ($pembayaran->status_pembayaran === 'disetujui')
                            <span class="badge text-bg-success">Disetujui</span>
                        @else
                            <span class="badge text-bg-danger">Ditolak</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Diverifikasi Oleh</th>
                    <td>{{ $pembayaran->verifier->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Waktu Verifikasi</th>
                    <td>
                        {{ $pembayaran->waktu_verifikasi
                            ? $pembayaran->waktu_verifikasi->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- DAFTAR PC YANG DISEWA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar PC yang Disewa</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama PC</th>
                            <th>Durasi</th>
                            <th>Harga Per Jam</th>
                            <th>Subtotal</th>
                            <th>Status Sesi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran->penyewaan->detailPenyewaan as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $detail->pc->nama_pc ?? 'PC tidak ditemukan' }}
                                </td>

                                <td>{{ $detail->durasi }} jam</td>

                                <td>
                                    Rp{{ number_format($detail->harga_per_jam, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if (!$detail->sesi)
                                        <span class="badge text-bg-secondary">
                                            Belum Check-in
                                        </span>
                                    @elseif ($detail->sesi->status_sesi === 'aktif')
                                        <span class="badge text-bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if (
                                        $pembayaran->status_pembayaran === 'disetujui'
                                        && in_array(
                                            $pembayaran->penyewaan->status_penyewaan,
                                            ['dikonfirmasi', 'berlangsung'],
                                            true
                                        )
                                        && !$detail->sesi
                                    )
                                        <form action="{{ route('admin.sesi.checkin', $detail->iddetail_penyewaan) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin melakukan Check-in PC ini?')">
                                            @csrf

                                            <button type="submit" class="btn btn-success btn-sm">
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
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada PC dalam penyewaan ini.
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
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Tindakan Verifikasi</h5>

                <div class="d-flex flex-wrap gap-2">
                    <form action="{{ route('admin.pembayaran.setujui', $pembayaran->idpembayaran) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success">
                            Setujui Pembayaran
                        </button>
                    </form>

                    <form action="{{ route('admin.pembayaran.tolak', $pembayaran->idpembayaran) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-2">
                            <label for="alasan_penolakan" class="form-label">
                                Alasan Penolakan
                            </label>

                            <input type="text"
                                   name="alasan_penolakan"
                                   id="alasan_penolakan"
                                   class="form-control"
                                   placeholder="Masukkan alasan penolakan"
                                   value="{{ old('alasan_penolakan') }}"
                                   required>
                        </div>

                        @error('alasan_penolakan')
                            <div class="text-danger small mb-2">
                                {{ $message }}
                            </div>
                        @enderror

                        <button type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                            Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

</div>

</body>
</html>
