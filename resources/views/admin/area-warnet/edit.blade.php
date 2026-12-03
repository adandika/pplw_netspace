
@extends('layouts.app')

@section('title', 'Edit Area Warnet')

@section('content')

<div class="page-heading">
    <h2>Edit Area Warnet</h2>
    <p>Perbarui informasi area warnet yang sudah terdaftar.</p>
</div>

<div class="row">
    <div class="col-lg-7">

        <div class="dashboard-panel">

            <div class="panel-heading">
                <div>
                    <h5>Informasi Area</h5>
                    <p>Ubah nama area sesuai informasi terbaru.</p>
                </div>
                <span class="form-icon">
                    <i class="bi bi-pencil-square"></i>
                </span>
            </div>

            <form action="{{ route('admin.area_warnet.update', $areaWarnet->idarea_warnet) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nama_area" class="form-label">
                        Nama Area Warnet
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_area"
                        id="nama_area"
                        class="form-control @error('nama_area') is-invalid @enderror"
                        value="{{ old('nama_area', $areaWarnet->nama_area) }}"
                        placeholder="Masukkan nama area"
                        maxlength="45"
                        required
                    >

                    @error('nama_area')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Maksimal 45 karakter.
                    </small>
                </div>

                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('admin.area_warnet.index') }}"
                       class="btn btn-light border">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection

@push('scripts')
<style>
    .form-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf2ff;
        color: #1769d2;
        border-radius: 8px;
        font-size: 18px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #34445d;
    }

    .form-control {
        padding: 11px 13px;
        border-color: #dfe6f0;
        border-radius: 7px;
        font-size: 13px;
    }

    .form-control:focus {
        border-color: #1769d2;
        box-shadow: 0 0 0 3px rgba(23, 105, 210, 0.1);
    }

    .btn {
        border-radius: 7px;
        font-size: 13px;
        padding: 9px 15px;
    }
</style>
@endpush
