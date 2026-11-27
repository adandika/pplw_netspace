<?php

namespace App\Http\Controllers;

use App\Models\KategoriPc;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class KategoriPcController extends Controller
{
    // # MENAMPILKAN DAFTAR KATEGORI PC
    public function index(Request $request)
    {
        // Mengambil kata kunci pencarian.
        $search = $request->search;

        // Mengambil data kategori PC.
        $kategoriPcs = KategoriPc::when($search, function ($query, $search) {
            $query->where('nama_kategori', 'ILIKE', "%{$search}%");
        })
            ->orderBy('idkategori_pc', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori-pc.index', compact(
            'kategoriPcs',
            'search'
        ));
    }

    // # MENAMPILKAN FORM TAMBAH KATEGORI PC
    public function create()
    {
        return view('admin.kategori-pc.create');
    }

    // # MENYIMPAN KATEGORI PC
    public function store(Request $request)
    {
        // Validasi input kategori.
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:45',
                'unique:kategori_pc,nama_kategori',
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 45 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        // Menyimpan kategori baru.
        KategoriPc::create($validated);

        return redirect()->route('admin.kategori-pc.index')
            ->with('success', 'Kategori PC berhasil ditambahkan.');
    }

    // # MENAMPILKAN FORM EDIT KATEGORI PC
    public function edit(KategoriPc $kategoriPc)
    {
        return view('admin.kategori-pc.edit', compact('kategoriPc'));
    }

    // # MEMPERBARUI KATEGORI PC
    public function update(Request $request, KategoriPc $kategoriPc)
    {
        // Validasi input kategori.
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:45',
                Rule::unique('kategori_pc', 'nama_kategori')
                    ->ignore($kategoriPc->idkategori_pc, 'idkategori_pc'),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 45 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        // Memperbarui kategori.
        $kategoriPc->update($validated);

        return redirect()->route('admin.kategori-pc.index')
            ->with('success', 'Kategori PC berhasil diperbarui.');
    }

    // # MENGHAPUS KATEGORI PC
    public function destroy(KategoriPc $kategoriPc)
    {
        try {
            // Menghapus kategori PC.
            $kategoriPc->delete();

            return redirect()->route('admin.kategori-pc.index')
                ->with('success', 'Kategori PC berhasil dihapus.');
        } catch (QueryException $e) {
            // Menangani kategori yang masih digunakan oleh data PC.
            return redirect()->route('admin.kategori-pc.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data PC.');
        }
    }
}
