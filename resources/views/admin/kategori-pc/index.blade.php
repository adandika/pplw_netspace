
@extends('layouts.app')

@section('title', 'Kategori PC')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kategori PC</h3>
            <p class="text-muted mb-0">Kelola kategori komputer NetSpace.</p>
        </div>

        <a href="{{ route('admin.kategori-pc.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Total Kategori</p>
                            <h3 class="fw-bold mb-0">{{ $kategoriPcs->total() }}</h3>
                        </div>
                        <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-tags fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Kategori</h5>
                    <p class="text-muted small mb-0">Daftar kategori komputer yang terdaftar.</p>
                </div>
            </div>

            <form action="{{ route('admin.kategori-pc.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama kategori..."
                            value="{{ $search }}"
                        >
                    </div>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>
                    <a href="{{ route('admin.kategori-pc.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="10%">No.</th>
                            <th>Nama Kategori</th>
                            <th width="25%" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kategoriPcs as $index => $kategoriPc)
                            <tr>
                                <td class="text-muted">
                                    {{ $kategoriPcs->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $kategoriPc->nama_kategori }}
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('admin.kategori-pc.edit', $kategoriPc->idkategori_pc) }}"
                                        class="btn btn-sm btn-outline-primary me-1"
                                    >
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.kategori-pc.destroy', $kategoriPc->idkategori_pc) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <h6 class="fw-semibold">Belum Ada Data Kategori</h6>
                                    <p class="text-muted small mb-0">
                                        Data kategori belum tersedia atau tidak ditemukan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $kategoriPcs->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>
@endsection
