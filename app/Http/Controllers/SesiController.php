<?php

namespace App\Http\Controllers;

use App\Models\Sesi;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SesiController extends Controller
{
    public function index()
    {
        $sesi = Sesi::with('penyewaan')->latest('idsesi')->get();

        return view('admin.sesi.index', compact('sesi'));
    }

    public function checkin($id)
    {
        DB::transaction(function () use ($id) {
            $penyewaan = Penyewaan::where('idpenyewaan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($penyewaan->status_penyewaan !== 'disetujui') {
                abort(422, 'Penyewaan belum siap untuk check-in.');
            }

            if (Sesi::where('penyewaan_idpenyewaan', $id)->exists()) {
                abort(422, 'Sesi penyewaan sudah dimulai.');
            }

            Sesi::create([
                'waktu_checkin' => now(),
                'status_sesi' => 'aktif',
                'checkin_oleh' => Auth::id(),
                'penyewaan_idpenyewaan' => $id,
            ]);

            $penyewaan->update([
                'status_penyewaan' => 'berlangsung',
            ]);
        });

        return back()->with('success', 'Check-in berhasil.');
    }

    public function checkout($id)
    {
        $sesi = Sesi::where('idsesi', $id)
            ->where('status_sesi', 'aktif')
            ->firstOrFail();

        $sesi->update([
            'waktu_checkout' => now(),
            'status_sesi' => 'selesai',
            'checkout_oleh' => Auth::id(),
        ]);

        $sesi->penyewaan->update([
            'status_penyewaan' => 'selesai',
        ]);

        return back()->with('success', 'Checkout berhasil.');
    }
}
