<?php

namespace App\Http\Controllers;

use App\Models\Perpanjangan;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerpanjanganController extends Controller
{
    // Daftar pengajuan untuk admin
    public function index()
    {
        $perpanjangan = Perpanjangan::with('penyewaan')
            ->orderByDesc('idperpanjangan')
            ->get();

        return view('admin.perpanjangan.index', compact('perpanjangan'));
    }

    // Daftar pengajuan milik customer
    public function customerIndex()
{
    $perpanjangan = Perpanjangan::with('penyewaan')
        ->where('diajukan_oleh', Auth::id())
        ->orderByDesc('idperpanjangan')
        ->get();

    $penyewaanAktif = Penyewaan::where('user_iduser', Auth::id())
        ->where('status_penyewaan', 'berlangsung')
        ->get();

    return view('customer.perpanjangan.index', compact(
        'perpanjangan',
        'penyewaanAktif'
    ));
}

    // Customer mengajukan perpanjangan
    public function store(Request $request, $id)
    {
        $request->validate([
            'tambah_durasi' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {
            $penyewaan = Penyewaan::where('idpenyewaan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($penyewaan->user_iduser != Auth::id()) {
                abort(403);
            }

            if ($penyewaan->status_penyewaan !== 'berlangsung') {
                abort(422, 'Penyewaan tidak sedang berlangsung.');
            }

            $sudahMengajukan = Perpanjangan::where(
                'penyewaan_idpenyewaan', $id
            )->where('status_perpanjangan', 'menunggu')->exists();

            if ($sudahMengajukan) {
                abort(422, 'Masih ada pengajuan perpanjangan yang menunggu.');
            }

            $biayaTambahan = $penyewaan->detailPenyewaan
                ->sum(function ($detail) use ($request) {
                    return $detail->pc->harga_per_jam * $request->tambah_durasi;
                });

            Perpanjangan::create([
                'tgl_perpanjangan' => now()->toDateString(),
                'tambah_durasi' => $request->tambah_durasi,
                'biaya_tambahan' => $biayaTambahan,
                'status_perpanjangan' => 'menunggu',
                'diajukan_oleh' => Auth::id(),
                'waktu_pengajuan' => now(),
                'penyewaan_idpenyewaan' => $id,
            ]);
        });

        return back()->with('success', 'Pengajuan perpanjangan berhasil dikirim.');
    }

    // Admin menyetujui pengajuan
    public function setujui($id)
    {
        DB::transaction(function () use ($id) {
            $perpanjangan = Perpanjangan::where('idperpanjangan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($perpanjangan->status_perpanjangan !== 'menunggu') {
                abort(422, 'Pengajuan sudah diproses.');
            }

            $penyewaan = Penyewaan::where(
                'idpenyewaan',
                $perpanjangan->penyewaan_idpenyewaan
            )->lockForUpdate()->firstOrFail();

            if ($penyewaan->status_penyewaan !== 'berlangsung') {
                abort(422, 'Penyewaan tidak sedang berlangsung.');
            }

            $penyewaan->increment('durasi', $perpanjangan->tambah_durasi);

            $penyewaan->update([
                'total_biaya' => $penyewaan->total_biaya
                    + $perpanjangan->biaya_tambahan,
            ]);

            $perpanjangan->update([
                'status_perpanjangan' => 'disetujui',
                'diproses_oleh' => Auth::id(),
                'waktu_proses' => now(),
            ]);
        });

        return back()->with('success', 'Perpanjangan berhasil disetujui.');
    }

    // Admin menolak pengajuan
public function tolak(Request $request, $id)
{
    $request->validate([
        'catatan_admin' => 'required|string|max:255',
    ]);

    DB::transaction(function () use ($request, $id) {
        $perpanjangan = Perpanjangan::where('idperpanjangan', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($perpanjangan->status_perpanjangan !== 'menunggu') {
            abort(422, 'Pengajuan sudah diproses.');
        }

        $perpanjangan->update([
            'status_perpanjangan' => 'ditolak',
            'diproses_oleh' => Auth::id(),
            'waktu_proses' => now(),
            'catatan_admin' => $request->catatan_admin,
        ]);
    });

    return back()->with('success', 'Pengajuan perpanjangan ditolak.');
}
}
