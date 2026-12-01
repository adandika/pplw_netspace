@extends('layouts.app')

@section('title', 'Manajemen Sesi')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Sesi Penyewaan</h3>
    </div>

    <div class="card-body">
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

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Penyewaan</th>
                        <th>ID PC</th>
                        <th>Waktu Check-in</th>
                        <th>Waktu Checkout</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($sesi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->detailPenyewaan?->penyewaan?->kode_penyewaan ?? '-' }}
                            </td>
                            <td>
                                {{ $item->detailPenyewaan?->pc?->idpc ?? '-' }}
                            </td>
                            <td>{{ $item->waktu_checkin }}</td>
                            <td>{{ $item->waktu_checkout ?? '-' }}</td>
                            <td>
                                @if ($item->status_sesi === 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->status_sesi === 'aktif')
                                    <form action="{{ route('admin.sesi.checkout', $item->idsesi) }}"
                                          method="POST"
                                          onsubmit="return confirm('Lakukan checkout sesi PC ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-danger btn-sm" type="submit">
                                            Checkout
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Sudah selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada sesi penyewaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
