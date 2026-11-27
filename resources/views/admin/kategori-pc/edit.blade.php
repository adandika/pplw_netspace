<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori PC | NetSpace</title>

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

        <div class="mb-4">
            <h3 class="page-title mb-1">Edit Kategori PC</h3>
            <p class="text-secondary mb-0">
                Perbarui informasi kategori komputer.
            </p>
        </div>

        <div class="card">
            <div class="card-body p-4">

                <!-- # FORM EDIT KATEGORI -->
                <form action="{{ route('admin.kategori-pc.update', $kategoriPc->idkategori_pc) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nama_kategori" class="form-label fw-semibold">
                            Nama Kategori
                        </label>

                        <input type="text"
                               name="nama_kategori"
                               id="nama_kategori"
                               class="form-control @error('nama_kategori') is-invalid @enderror"
                               value="{{ old('nama_kategori', $kategoriPc->nama_kategori) }}"
                               placeholder="Masukkan nama kategori"
                               maxlength="45"
                               required>

                        @error('nama_kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Maksimal 45 karakter.
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.kategori-pc.index') }}"
                           class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>

    </main>

</body>
</html>
