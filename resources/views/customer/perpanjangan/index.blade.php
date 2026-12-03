
@extends('layouts.app')

@section('title', 'Perpanjangan Saya')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Perpanjangan Saya</h3>
        <p class="text-muted">
            Ajukan tambahan durasi dan lihat riwayat perpanjangan penyewaan Anda.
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

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold">Ajukan Perpanjangan</h5>
        </div>

        <div class="card-body">

            @if ($detailPenyewaanAktif->isEmpty())
                <div class="alert alert-info mb-0">
                    Tidak ada penyewaan aktif yang dapat diperpanjang.
                </div>
            @else
                @foreach ($detailPenyewaanAktif as $item)
                    <div class="border rounded p-3 mb-3">
                        <div class="mb-3">
                            <strong>{{ $item->kode_penyewaan }}</strong>
                            <div class="text-muted small">
                                Durasi saat ini: {{ $item->durasi }} jam
                            </div>
                        </div>

                        <form
                            action="{{ route('customer.perpanjangan.store', $item->idpenyewaan) }}"
                            method="POST"
                            onsubmit="return confirm('Kirim pengajuan perpanjangan?')"
                        >
                            @csrf

                            <div class="row align-items-end">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">
                                        Tambahan Durasi (Jam)
                                    </label>

                                    <input
                                        type="number"
                                        name="tambah_durasi"
                                        class="form-control"
                                        min="1"
                                        value="{{ old('tambah_durasi') }}"
                                        required
                                    >
                                </div>

                                <div class="col-md-3 mb-2">
                                    <button type="submit" class="btn btn-primary">
                                        Ajukan Perpanjangan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endforeach
            @endif

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold">Riwayat Pengajuan Perpanjangan</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Penyewaan</th>
                            <th>Durasi Tambahan</th>
                            <th>Biaya Tambahan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($perpanjangan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $item->penyewaan->kode_penyewaan ?? '-' }}
                                </td>

                                <td>{{ $item->tambah_durasi }} jam</td>

                                <td>
                                    Rp{{ number_format((float) $item->biaya_tambahan, 0, ',', '.') }}
                                </td>

                                <td>
                                     {{ \Carbon\Carbon::parse($item->waktu_pengajuan)->format('d-m-Y H:i') }}
                                </td>

                                <td>
                                    @if ($item->status_perpanjangan === 'menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif ($item->status_perpanjangan === 'disetujui')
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
                                    {{ $item->catatan_admin ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada riwayat pengajuan perpanjangan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
