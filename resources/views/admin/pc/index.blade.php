
@extends('layouts.app')

@section('title', 'Manajemen PC')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h2>Manajemen PC</h2>
        <p>Kelola seluruh komputer yang tersedia di NetSpace.</p>
    </div>

    <a href="{{ route('admin.pc.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah PC
    </a>
</div>

{{-- RINGKASAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="pc-summary">
            <div>
                <p>Total Komputer</p>
                <h3>{{ $pcs->count() }}</h3>
                <span>Komputer terdaftar</span>
            </div>
            <i class="bi bi-pc-display"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="pc-summary available-summary">
            <div>
                <p>PC Tersedia</p>
                <h3>{{ $pcs->where('status', '1')->count() }}</h3>
                <span>Komputer tersedia</span>
            </div>
            <i class="bi bi-check-circle"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="pc-summary unavailable-summary">
            <div>
                <p>PC Tidak Tersedia</p>
                <h3>{{ $pcs->where('status', '!=', '1')->count() }}</h3>
                <span>Komputer tidak tersedia</span>
            </div>
            <i class="bi bi-pc-display-horizontal"></i>
        </div>
    </div>

</div>

{{-- TABEL DATA PC --}}
<div class="dashboard-panel">

    <div class="panel-heading">
        <div>
            <h5>Daftar Komputer</h5>
            <p>Informasi komputer, kategori, area, dan harga sewa.</p>
        </div>

        <span class="pc-count">
            {{ $pcs->count() }} PC
        </span>
    </div>

    <div class="table-responsive">
        <table class="table dashboard-table align-middle mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama PC</th>
                    <th>Kategori</th>
                    <th>Area</th>
                    <th>Spesifikasi</th>
                    <th>Harga/Jam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pcs as $pc)
                    <tr>
                        <td>
                            <span class="pc-id">#{{ $pc->idpc }}</span>
                        </td>

                        <td class="fw-semibold">
                            <i class="bi bi-pc-display text-primary me-1"></i>
                            {{ $pc->nama_pc }}
                        </td>

                        <td>{{ $pc->kategori->nama_kategori ?? '-' }}</td>

                        <td>{{ $pc->area->nama_area ?? '-' }}</td>

                        <td>
                            <span class="specification">
                                {{ $pc->spesifikasi }}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            Rp {{ number_format($pc->harga_per_jam, 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($pc->status == '1')
                                <span class="pc-status status-available">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Tersedia
                                </span>
                            @else
                                <span class="pc-status status-unavailable">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Tidak Tersedia
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('admin.pc.edit', $pc->idpc) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.pc.destroy', $pc->idpc) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus PC ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty-table">
                            <i class="bi bi-pc-display"></i>
                            <p>Belum ada data komputer.</p>
                            <span>Silakan tambahkan komputer melalui tombol Tambah PC.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

@push('scripts')
<style>
    .pc-summary {
        background: white;
        border: 1px solid #e5eaf3;
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 3px 12px rgba(30, 60, 100, 0.04);
    }

    .pc-summary p {
        color: #718096;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .pc-summary h3 {
        color: #1769d2;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .pc-summary span {
        color: #8995a8;
        font-size: 12px;
    }

    .pc-summary > i {
        font-size: 38px;
        color: #1769d2;
        opacity: 0.25;
    }

    .available-summary h3,
    .available-summary > i {
        color: #198754;
    }

    .unavailable-summary h3,
    .unavailable-summary > i {
        color: #dc3545;
    }

    .pc-count {
        background: #eaf2ff;
        color: #1769d2;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .pc-id {
        background: #f0f4fc;
        color: #53627a;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 12px;
    }

    .specification {
        display: inline-block;
        max-width: 180px;
        white-space: normal;
        color: #718096;
        font-size: 12px;
    }

    .pc-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 11px;
        white-space: nowrap;
    }

    .status-available {
        background: #e6f7ed;
        color: #198754;
    }

    .status-unavailable {
        background: #fdeaea;
        color: #dc3545;
    }

    .empty-table {
        text-align: center;
        padding: 40px 15px !important;
        color: #8995a8 !important;
    }

    .empty-table i {
        display: block;
        font-size: 34px;
        margin-bottom: 10px;
    }

    .empty-table p {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .empty-table span {
        font-size: 12px;
    }
</style>
@endpush
