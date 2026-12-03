
@extends('layouts.app')

@section('title', 'Area Warnet')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h2>Area Warnet</h2>
        <p>Kelola daftar area yang tersedia di NetSpace.</p>
    </div>

    <a href="{{ route('admin.area_warnet.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Area Warnet
    </a>
</div>

{{-- RINGKASAN --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="area-summary">
            <div>
                <p>Total Area Warnet</p>
                <h3>{{ $areas->count() }}</h3>
                <span>Area terdaftar</span>
            </div>
            <i class="bi bi-geo-alt"></i>
        </div>
    </div>
</div>

{{-- TABEL AREA --}}
<div class="dashboard-panel">

    <div class="panel-heading">
        <div>
            <h5>Daftar Area Warnet</h5>
            <p>Informasi seluruh area yang terdaftar dalam sistem.</p>
        </div>

        <span class="area-count">
            {{ $areas->count() }} Area
        </span>
    </div>

    <div class="table-responsive">
        <table class="table dashboard-table align-middle mb-0">

            <thead>
                <tr>
                    <th width="80">No</th>
                    <th>ID Area</th>
                    <th>Nama Area</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($areas as $index => $area)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <span class="area-id">
                                #{{ $area->idarea_warnet }}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            {{ $area->nama_area }}
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('admin.area_warnet.edit', $area->idarea_warnet) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit Area">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>

                                <form action="{{ route('admin.area_warnet.destroy', $area->idarea_warnet) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus area ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Area">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-table">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada data area warnet.</p>
                            <span>Silakan tambahkan area warnet terlebih dahulu.</span>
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
    .area-summary {
        background: white;
        border: 1px solid #e5eaf3;
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 3px 12px rgba(30, 60, 100, 0.04);
    }

    .area-summary p {
        color: #718096;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .area-summary h3 {
        color: #1769d2;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .area-summary span {
        color: #8995a8;
        font-size: 12px;
    }

    .area-summary > i {
        font-size: 38px;
        color: #1769d2;
        opacity: 0.25;
    }

    .area-count {
        background: #eaf2ff;
        color: #1769d2;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .area-id {
        background: #f0f4fc;
        color: #53627a;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 12px;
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
