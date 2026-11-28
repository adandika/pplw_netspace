<form action="{{ route('admin.pc.update', $pc->idpc) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Nama PC</label>
        <input type="text" name="nama_pc" maxlength="45" value="{{ old('nama_pc', $pc->nama_pc ?? '') }}" required>
    </div>

    <div>
        <label>Kategori PC</label>
        <select name="kategori_pc_idkategori_pc" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->idkategori_pc }}"
                    {{ (old('kategori_pc_idkategori_pc', $pc->kategori_pc_idkategori_pc ?? '') == $kat->idkategori_pc) ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Area Warnet</label>
        <select name="area_warnet_idarea_warnet" required>
            <option value="">-- Pilih Area --</option>
            @foreach ($areas as $area)
                <option value="{{ $area->idarea_warnet }}"
                    {{ (old('area_warnet_idarea_warnet', $pc->area_warnet_idarea_warnet ?? '') == $area->idarea_warnet) ? 'selected' : '' }}>
                    {{ $area->nama_area }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Spesifikasi</label>
        <textarea name="spesifikasi" maxlength="200" required>{{ old('spesifikasi', $pc->spesifikasi ?? '') }}</textarea>
    </div>

    <div>
        <label>Harga Per Jam</label>
        <input type="number" step="0.01" name="harga_per_jam" value="{{ old('harga_per_jam', $pc->harga_per_jam ?? '') }}" required>
    </div>

    <div>
        <label>Status</label>
        <select name="status" required>
            <option value="1" {{ (old('status', $pc->status ?? '') == '1') ? 'selected' : '' }}>Tersedia (1)</option>
            <option value="0" {{ (old('status', $pc->status ?? '') == '0') ? 'selected' : '' }}>Tidak Tersedia (0)</option>
        </select>
    </div>

    <button type="submit">Simpan</button>
</form>
