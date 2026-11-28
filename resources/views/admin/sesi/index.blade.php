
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

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Penyewaan</th>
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
                            <td>{{ $item->penyewaan_idpenyewaan }}</td>
                            <td>{{ $item->waktu_checkin }}</td>
                            <td>{{ $item->waktu_checkout ?? '-' }}</td>
                            <td>{{ ucfirst($item->status_sesi) }}</td>
                            <td>
                                @if ($item->status_sesi === 'aktif')
                                    <form action="{{ route('admin.sesi.checkout', $item->idsesi) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-danger btn-sm" type="submit"
                                            onclick="return confirm('Lakukan checkout sesi ini?')">
                                            Checkout
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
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
