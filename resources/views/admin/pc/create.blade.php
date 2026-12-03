
@extends('layouts.app')

@section('title', 'Tambah PC')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah PC</h3>
            <p class="text-muted mb-0">Tambahkan data komputer baru ke NetSpace.</p>
        </div>

        <a href="{{ route('admin.pc.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="mb-4">
                <h5 class="fw-bold mb-1">Informasi Komputer</h5>
                <p class="text-muted small mb-0">
                    Lengkapi informasi PC pada formulir berikut.
                </p>
            </div>

            <form action="{{ route('admin.pc.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama PC</label>
                        <input
                            type="text"
                            name="nama_pc"
                            class="form-control"
                            maxlength="45"
                            value="{{ old('nama_pc') }}"
                            placeholder="Contoh: PC-01"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori PC</label>
                        <select name="kategori_pc_idkategori_pc" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kat)
                                <option
                                    value="{{ $kat->idkategori_pc }}"
                                    {{ old('kategori_pc_idkategori_pc') == $kat->idkategori_pc ? 'selected' : '' }}
                                >
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Area Warnet</label>
                        <select name="area_warnet_idarea_warnet" class="form-select" required>
                            <option value="">-- Pilih Area --</option>
                            @foreach ($areas as $area)
                                <option
                                    value="{{ $area->idarea_warnet }}"
                                    {{ old('area_warnet_idarea_warnet') == $area->idarea_warnet ? 'selected' : '' }}
                                >
                                    {{ $area->nama_area }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga Per Jam</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="harga_per_jam"
                                class="form-control"
                                value="{{ old('harga_per_jam') }}"
                                placeholder="Contoh: 5000"
                                required
                            >
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Spesifikasi</label>
                        <textarea
                            name="spesifikasi"
                            class="form-control"
                            rows="4"
                            maxlength="200"
                            placeholder="Masukkan spesifikasi komputer..."
                            required
                        >{{ old('spesifikasi') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status PC</label>
                        <select name="status" class="form-select" required>
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                Tersedia
                            </option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                Tidak Tersedia
                            </option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.pc.index') }}" class="btn btn-light border px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan PC
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
