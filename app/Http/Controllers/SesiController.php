<?php

namespace App\Http\Controllers;

use App\Models\Sesi;
use App\Models\DetailPenyewaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SesiController extends Controller
{
    // # MENAMPILKAN DAFTAR SESI
    public function index()
    {
        $sesi = Sesi::with([
            'detailPenyewaan.penyewaan',
            'detailPenyewaan.pc',
        ])
            ->orderByDesc('idsesi')
            ->get();

        return view('admin.sesi.index', compact('sesi'));
    }

    // # CHECK-IN PER PC
    public function checkin(int $id)
    {
        DB::transaction(function () use ($id) {
            $detail = DetailPenyewaan::where(
                'iddetail_penyewaan',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $penyewaan = $detail->penyewaan()
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($penyewaan->status_penyewaan, ['dikonfirmasi', 'berlangsung'], true)) {
                abort(422, 'Pembayaran penyewaan belum disetujui.');
            }

            if ($detail->sesi()->exists()) {
                abort(422, 'Sesi PC ini sudah pernah dimulai.');
            }

            Sesi::create([
                'waktu_checkin' => now(),
                'status_sesi' => 'aktif',
                'checkin_oleh' => Auth::id(),
                'detail_penyewaan_iddetail_penyewaan'
                    => $detail->iddetail_penyewaan,
            ]);

            $penyewaan->update([
                'status_penyewaan' => 'berlangsung',
            ]);
        });

        return back()->with('success', 'Check-in berhasil.');
    }

    // # CHECKOUT PER PC
    public function checkout(int $id)
    {
        DB::transaction(function () use ($id) {
            $sesi = Sesi::where('idsesi', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($sesi->status_sesi !== 'aktif') {
                abort(422, 'Sesi ini sudah selesai.');
            }

            $sesi->update([
                'waktu_checkout' => now(),
                'status_sesi' => 'selesai',
                'checkout_oleh' => Auth::id(),
            ]);

            $detail = $sesi->detailPenyewaan()
                ->lockForUpdate()
                ->firstOrFail();

            $penyewaan = $detail->penyewaan()
                ->lockForUpdate()
                ->firstOrFail();

            $semuaSesiSelesai = $penyewaan->detailPenyewaan()
                ->whereDoesntHave('sesi', function ($query) {
                    $query->where('status_sesi', '!=', 'selesai');
                })
                ->whereHas('sesi')
                ->count();

            $jumlahDetail = $penyewaan->detailPenyewaan()->count();

            if ($semuaSesiSelesai === $jumlahDetail) {
                $penyewaan->update([
                    'status_penyewaan' => 'selesai',
                ]);
            }
        });

        return back()->with('success', 'Checkout berhasil.');
    }
}
