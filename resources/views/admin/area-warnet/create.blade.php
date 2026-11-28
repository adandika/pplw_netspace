<h3>Tambah Area Warnet</h3>

<form action="{{ route('admin.area_warnet.store') }}" method="POST">
    @csrf
    <div>
        <label>Nama Area</label>
        <input type="text" name="nama_area" maxlength="45" value="{{ old('nama_area') }}" required>
        @error('nama_area')
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </div>

    <br>
    <button type="submit">Simpan</button>
    <a href="{{ route('admin.area_warnet.index') }}">Batal</a>
</form>
