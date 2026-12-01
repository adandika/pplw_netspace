@extends('layouts.app')

@section('title', 'Katalog PC')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Katalog PC</h3>
        <p class="text-muted">
            Pilih PC yang ingin disewa dan tentukan jadwal masing-masing.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pemesanan gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.penyewaan.store') }}" method="POST">
        @csrf

        <div class="row">

            @forelse ($pc as $item)

                <div class="col-md-6 col-lg-4 mb-4">

                    <div class="card h-100 shadow-sm">

                        <div class="card-header bg-primary text-white">
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input pilih-pc"
                                    name="pc_ids[]"
                                    value="{{ $item->idpc }}"
                                    id="pc{{ $item->idpc }}"
                                    data-harga="{{ $item->harga_per_jam }}"
                                    @checked(in_array($item->idpc, old('pc_ids', [])))
                                >

                                <label
                                    class="form-check-label fw-bold"
                                    for="pc{{ $item->idpc }}"
                                >
                                    {{ $item->nama_pc }}
                                </label>
                            </div>
                        </div>

                        <div class="card-body">

                            <p class="mb-2">
                                <strong>Spesifikasi:</strong><br>
                                {{ $item->spesifikasi }}
                            </p>

                            <p class="mb-2">
                                <strong>Kategori:</strong><br>
                                {{ $item->kategori?->nama_kategori ?? '-' }}
                            </p>

                            <p class="mb-2">
                                <strong>Area Warnet:</strong><br>
                                {{ $item->area?->nama_area ?? '-' }}
                            </p>

                            <hr>

                            <h5 class="text-primary fw-bold">
                                Rp{{ number_format((float) $item->harga_per_jam, 0, ',', '.') }}
                                <small class="text-muted fs-6">/ jam</small>
                            </h5>

                            <div class="pengaturan-pc mt-3"
                                id="pengaturan{{ $item->idpc }}"
                                style="display: none;">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Waktu Mulai
                                    </label>

                                    <input
                                        type="datetime-local"
                                        class="form-control waktu-mulai"
                                        name="waktu_mulai[{{ $item->idpc }}]"
                                        value="{{ old('waktu_mulai.' . $item->idpc) }}"
                                        min="{{ now()->format('Y-m-d\TH:i') }}"
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Durasi (Jam)
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control durasi"
                                        name="durasi[{{ $item->idpc }}]"
                                        min="1"
                                        step="1"
                                        value="{{ old('durasi.' . $item->idpc, 1) }}"
                                    >
                                </div>

                                <div class="bg-light rounded p-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Subtotal</span>
                                        <strong class="subtotal-pc">Rp0</strong>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada PC yang tersedia untuk disewa.
                    </div>
                </div>

            @endforelse

        </div>

        @if ($pc->isNotEmpty())

            <div class="card shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Ringkasan Pemesanan</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Jumlah PC Dipilih</span>
                        <strong id="jumlah-pc">0 PC</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Total Biaya</h5>
                        <h4 class="text-primary fw-bold mb-0" id="total-biaya">
                            Rp0
                        </h4>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100 mt-4"
                        id="tombol-pesan"
                        disabled
                    >
                        Buat Pemesanan
                    </button>

                </div>
            </div>

        @endif

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxPC = document.querySelectorAll('.pilih-pc');
    const jumlahPC = document.getElementById('jumlah-pc');
    const totalBiaya = document.getElementById('total-biaya');
    const tombolPesan = document.getElementById('tombol-pesan');

    function formatRupiah(nilai) {
        return 'Rp' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(nilai);
    }

    function hitungTotal() {

        let jumlah = 0;
        let total = 0;

        checkboxPC.forEach(function (checkbox) {

            const id = checkbox.value;
            const pengaturan = document.getElementById('pengaturan' + id);
            const durasiInput = pengaturan.querySelector('.durasi');
            const waktuInput = pengaturan.querySelector('.waktu-mulai');
            const subtotalElement = pengaturan.querySelector('.subtotal-pc');

            if (checkbox.checked) {

                pengaturan.style.display = 'block';

                const harga = parseFloat(checkbox.dataset.harga) || 0;
                const durasi = parseInt(durasiInput.value) || 0;

                const subtotal = harga * durasi;

                subtotalElement.textContent = formatRupiah(subtotal);

                jumlah++;
                total += subtotal;

                waktuInput.required = true;
                durasiInput.required = true;

            } else {

                pengaturan.style.display = 'none';

                waktuInput.required = false;
                durasiInput.required = false;

                subtotalElement.textContent = 'Rp0';
            }

        });

        jumlahPC.textContent = jumlah + ' PC';
        totalBiaya.textContent = formatRupiah(total);

        tombolPesan.disabled = jumlah === 0;
    }

    checkboxPC.forEach(function (checkbox) {

        checkbox.addEventListener('change', hitungTotal);

        const id = checkbox.value;
        const pengaturan = document.getElementById('pengaturan' + id);

        pengaturan.querySelector('.durasi')
            .addEventListener('input', hitungTotal);
    });

    document.querySelectorAll('.pilih-pc').forEach(function (checkbox) {
        const id = checkbox.value;

        document.getElementById('pengaturan' + id)
            .querySelector('.waktu-mulai')
            .addEventListener('input', hitungTotal);
    });

    hitungTotal();

});
</script>
@endpush
