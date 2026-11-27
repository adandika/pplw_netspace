<?php

namespace App\Http\Controllers;

use App\Models\AreaWarnet;
use Illuminate\Http\Request;

class AreaWarnetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $areas = AreaWarnet::all();
        return view('admin.area-warnet.index', compact('areas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.area-warnet.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_area' => 'required|string|max:45',
        ]);

        AreaWarnet::create($request->all());
        return redirect()
            ->route('admin.area-warnet.index')
            ->with('success', 'Area warnet berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AreaWarnet $areaWarnet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AreaWarnet $areaWarnet)
    {
        return view('admin.area-warnet.edit', compact('areaWarnet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AreaWarnet $areaWarnet)
    {
        $request->validate([
            'nama_area' => 'required|string|max:45',
        ]);

        $areaWarnet->update($request->all());
        return redirect()
            ->route('admin.area-warnet.index')
            ->with('success', 'Area warnet berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AreaWarnet $areaWarnet)
    {
        $areaWarnet->delete();
        return redirect()
            ->route('admin.area-warnet.index')
            ->with('success', 'Area warnet berhasil dihapus!');
    }
}
