<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori PC | NetSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #111c35;
        }

        .navbar-brand {
            color: #ffffff;
            font-weight: 700;
        }

        .page-title {
            color: #111c35;
            font-weight: 700;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(17, 28, 53, 0.06);
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .table thead th {
            background-color: #111c35;
            color: #ffffff;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <!-- # NAVBAR -->
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.home') }}">
                NetSpace
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- # KONTEN UTAMA -->
    <main class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="page-title mb-1">Kategori PC</h3>
                <p class="text-secondary mb-0">
                    Kelola data kategori komputer NetSpace.
                </p>
            </div>

            <a href="{{ route('admin.kategori-pc.create') }}"
               class="btn btn-primary">
                + Tambah Kategori
            </a>
        </div>

        <!-- # NOTIFIKASI -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- # TABEL KATEGORI -->
        <div class="card">
            <div class="card-body p-4">

                <form action="{{ route('admin.kategori-pc.index') }}"
                      method="GET"
                      class="row g-2 mb-4">

                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama kategori..."
                               value="{{ $search }}">
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            Cari
                        </button>

                        <a href="{{ route('admin.kategori-pc.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th width="10%">No.</th>
                                <th>Nama Kategori</th>
                                <th width="25%" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($kategoriPcs as $index => $kategoriPc)
                                <tr>
                                    <td>
                                        {{ $kategoriPcs->firstItem() + $index }}
                                    </td>

                                    <td>
                                        {{ $kategoriPc->nama_kategori }}
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.kategori-pc.edit', $kategoriPc->idkategori_pc) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.kategori-pc.destroy', $kategoriPc->idkategori_pc) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        Data kategori tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- # PAGINATION -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $kategoriPcs->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
