<a href="{{ route('admin.pc.create') }}">+ Tambah PC</a>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama PC</th>
            <th>Kategori</th>
            <th>Area</th>
            <th>Spesifikasi</th>
            <th>Harga/Jam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pcs as $pc)
        <tr>
            <td>{{ $pc->idpc }}</td>
            <td>{{ $pc->nama_pc }}</td>
            <td>{{ $pc->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $pc->area->nama_area ?? '-' }}</td>
            <td>{{ $pc->spesifikasi }}</td>
            <td>Rp {{ number_format($pc->harga_per_jam, 0, ',', '.') }}</td>
            <td>{{ $pc->status == '1' ? 'Tersedia' : 'Tidak Tersedia' }}</td>
            <td>
                <a href="{{ route('admin.pc.edit', $pc->idpc) }}">Edit</a>
                <form action="{{ route('admin.pc.destroy', $pc->idpc) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus PC ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
