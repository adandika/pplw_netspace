<?php

namespace App\Http\Controllers;

use App\Models\Perpanjangan;
use App\Models\DetailPenyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerpanjanganController extends Controller
{
    // # MENAMPILKAN DAFTAR PENGAJUAN ADMIN
    public function index()
    {
        $perpanjangan = Perpanjangan::with([
            'detailPenyewaan.penyewaan',
            'detailPenyewaan.pc',
        ])
            ->orderByDesc('idperpanjangan')
            ->get();

        return view('admin.perpanjangan.index', compact('perpanjangan'));
    }

    // # MENAMPILKAN DAFTAR PENGAJUAN CUSTOMER
    public function customerIndex()
    {
        $perpanjangan = Perpanjangan::with([
            'detailPenyewaan.penyewaan',
            'detailPenyewaan.pc',
        ])
            ->where('diajukan_oleh', Auth::id())
            ->orderByDesc('idperpanjangan')
            ->get();

        $detailPenyewaanAktif = DetailPenyewaan::with([
            'penyewaan',
            'pc',
            'sesi',
        ])
            ->whereHas('penyewaan', function ($query) {
                $query->where('user_iduser', Auth::id())
                    ->where('status_penyewaan', 'berlangsung');
            })
            ->whereHas('sesi', function ($query) {
                $query->where('status_sesi', 'aktif');
            })
            ->get();

        return view('customer.perpanjangan.index', compact(
            'perpanjangan',
            'detailPenyewaanAktif'
        ));
    }

    // # CUSTOMER MENGAJUKAN PERPANJANGAN PER PC
    public function store(Request $request, int $id)
    {
        $validated = $request->validate([
            'tambah_durasi' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $id) {
            $detail = DetailPenyewaan::where(
                'iddetail_penyewaan',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $penyewaan = $detail->penyewaan()
                ->lockForUpdate()
                ->firstOrFail();

            if ($penyewaan->user_iduser != Auth::id()) {
                abort(403);
            }

            if ($penyewaan->status_penyewaan !== 'berlangsung') {
                abort(422, 'Penyewaan tidak sedang berlangsung.');
            }

            $sesi = $detail->sesi;

            if (!$sesi || $sesi->status_sesi !== 'aktif') {
                abort(422, 'Sesi PC ini tidak sedang aktif.');
            }

            $sudahMengajukan = Perpanjangan::where(
                'detail_penyewaan_iddetail_penyewaan',
                $id
            )
                ->where('status_perpanjangan', 'menunggu')
                ->exists();

            if ($sudahMengajukan) {
                abort(422, 'Masih ada pengajuan perpanjangan yang menunggu untuk PC ini.');
            }

            $biayaTambahan = $detail->harga_per_jam
                * $validated['tambah_durasi'];

            Perpanjangan::create([
                'tgl_perpanjangan' => now()->toDateString(),
                'tambah_durasi' => $validated['tambah_durasi'],
                'biaya_tambahan' => $biayaTambahan,
                'status_perpanjangan' => 'menunggu',
                'diajukan_oleh' => Auth::id(),
                'waktu_pengajuan' => now(),
                'detail_penyewaan_iddetail_penyewaan'
                    => $detail->iddetail_penyewaan,
            ]);
        });

        return back()->with(
            'success',
            'Pengajuan perpanjangan berhasil dikirim.'
        );
    }

    // # ADMIN MENYETUJUI PENGAJUAN
    public function setujui(int $id)
    {
        DB::transaction(function () use ($id) {
            $perpanjangan = Perpanjangan::where(
                'idperpanjangan',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($perpanjangan->status_perpanjangan !== 'menunggu') {
                abort(422, 'Pengajuan sudah diproses.');
            }

            $detail = DetailPenyewaan::where(
                'iddetail_penyewaan',
                $perpanjangan->detail_penyewaan_iddetail_penyewaan
            )
                ->lockForUpdate()
                ->firstOrFail();

            $penyewaan = $detail->penyewaan()
                ->lockForUpdate()
                ->firstOrFail();

            if ($penyewaan->status_penyewaan !== 'berlangsung') {
                abort(422, 'Penyewaan tidak sedang berlangsung.');
            }

            $sesi = $detail->sesi;

            if (!$sesi || $sesi->status_sesi !== 'aktif') {
                abort(422, 'Sesi PC ini sudah selesai.');
            }

            $detail->update([
                'durasi' => $detail->durasi
                    + $perpanjangan->tambah_durasi,
                'subtotal' => $detail->subtotal
                    + $perpanjangan->biaya_tambahan,
            ]);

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

        return back()->with(
            'success',
            'Perpanjangan berhasil disetujui.'
        );
    }

    // # ADMIN MENOLAK PENGAJUAN
    public function tolak(Request $request, int $id)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $id) {
            $perpanjangan = Perpanjangan::where(
                'idperpanjangan',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($perpanjangan->status_perpanjangan !== 'menunggu') {
                abort(422, 'Pengajuan sudah diproses.');
            }

            $perpanjangan->update([
                'status_perpanjangan' => 'ditolak',
                'diproses_oleh' => Auth::id(),
                'waktu_proses' => now(),
                'catatan_admin' => $validated['catatan_admin'],
            ]);
        });

        return back()->with(
            'success',
            'Pengajuan perpanjangan ditolak.'
        );
    }
}
