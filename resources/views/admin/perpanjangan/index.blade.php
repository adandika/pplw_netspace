@extends('layouts.app')

@section('title', 'Manajemen Perpanjangan')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Pengajuan Perpanjangan</h3>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Penyewaan</th>
                            <th>Durasi Tambahan</th>
                            <th>Biaya Tambahan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($perpanjangan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->penyewaan_idpenyewaan }}</td>
                                <td>{{ $item->tambah_durasi }} jam</td>
                                <td>Rp {{ number_format($item->biaya_tambahan, 0, ',', '.') }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->waktu_pengajuan)->format('d-m-Y H:i') }}
                                </td>
                                <td>
                                    {{ ucfirst($item->status_perpanjangan) }}
                                </td>
                                <td>{{ $item->catatan_admin ?? '-' }}</td>
                                <td>
                                    @if ($item->status_perpanjangan === 'menunggu')
                                        <form action="{{ route('admin.perpanjangan.setujui', $item->idperpanjangan) }}"
                                              method="POST" class="mb-2">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.perpanjangan.tolak', $item->idperpanjangan) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="text"
                                                   name="catatan_admin"
                                                   class="form-control form-control-sm mb-2"
                                                   placeholder="Alasan penolakan"
                                                   required>

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">Sudah diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada pengajuan perpanjangan.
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
