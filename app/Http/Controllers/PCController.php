<?php

namespace App\Http\Controllers;

use App\Models\AreaWarnet;
use App\Models\KategoriPc;
use App\Models\PC;
use Illuminate\Http\Request;

class PCController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pcs = PC::with(['kategori', 'area'])->get();
        return view('admin.pc.index', compact('pcs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = KategoriPc::all();
        $areas = AreaWarnet::all();
        return view('admin.pc.create', compact('kategoris', 'areas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pc' => 'required|string|max:45',
            'spesifikasi' => 'required|string|max:200',
            'harga_per_jam' => 'required|numeric',
            'status' => 'required|max:1',
            'kategori_pc_idkategori_pc' => 'required|exists:kategori_pc,idkategori_pc',
            'area_warnet_idarea_warnet' => 'required|exists:area_warnets,idarea_warnet',
        ]);

        PC::create($request->all());
        return redirect()
            ->route('admin.pc.index')
            ->with('success', 'Data PC berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(PC $pc)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PC $pc)
    {
        $kategoris = KategoriPc::all();
        $areas = AreaWarnet::all();

        return view('admin.pc.edit', compact('pc', 'kategoris', 'areas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PC $pc)
    {
        $request->validate([
            'nama_pc' => 'required|string|max:45',
            'spesifikasi' => 'required|string|max:200',
            'harga_per_jam' => 'required|numeric',
            'status' => 'required|max:1',
            'kategori_pc_idkategori_pc' => 'required|exists:kategori_pc,idkategori_pc',
            'area_warnet_idarea_warnet' => 'required|exists:area_warnets,idarea_warnet',
        ]);

        $pc->update($request->all());
        return redirect()
            ->route('admin.pc.index')
            ->with('success', 'Data PC berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PC $pc)
    {
        $pc->delete();

        return redirect()
            ->route('admin.pc.index')
            ->with('success', 'Data PC berhasil dihapus!');
    }
}
