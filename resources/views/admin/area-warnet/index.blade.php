<a href="{{ route('admin.area_warnet.create') }}">+ Tambah Area Warnet</a>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Area</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($areas as $area)
        <tr>
            <td>{{ $area->idarea_warnet }}</td>
            <td>{{ $area->nama_area }}</td>
            <td>
                <a href="{{ route('admin.area_warnet.edit', $area->idarea_warnet) }}">Edit</a>
                <form action="{{ route('admin.area_warnet.destroy', $area->idarea_warnet) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus area ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
