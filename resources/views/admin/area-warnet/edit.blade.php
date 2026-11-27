<h3>Edit Area Warnet</h3>

<form action="{{ route('admin.area-warnet.update', $areaWarnet->idarea_warnet) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Nama Area</label>
        <input type="text" name="nama_area" maxlength="45" value="{{ old('nama_area', $areaWarnet->nama_area) }}" required>
        @error('nama_area')
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </div>

    <br>
    <button type="submit">Update</button>
    <a href="{{ route('admin.area-warnet.index') }}">Batal</a>
</form>
