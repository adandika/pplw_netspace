<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    // # MENAMPILKAN DAFTAR PEMBAYARAN
    public function index(): View
    {
        $pembayaran = Pembayaran::with(['penyewaan.user', 'verifier'])
            ->orderByDesc('idpembayaran')
            ->paginate(10);

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    // # MENAMPILKAN DETAIL PEMBAYARAN
    public function show(string $id): View
    {
        $pembayaran = Pembayaran::with([
            'penyewaan.user',
            'penyewaan.detailPenyewaan.pc',
            'verifier',
            'penyewaan.detailPenyewaan.sesi',
        ])
            ->findOrFail($id);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    // # MENYETUJUI PEMBAYARAN
    public function setujui(string $id): RedirectResponse
    {
        $hasil = DB::transaction(function () use ($id) {
            $pembayaran = Pembayaran::where('idpembayaran', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status_pembayaran !== 'menunggu') {
                return false;
            }

            $pembayaran->update([
                'status_pembayaran' => 'disetujui',
                'diverifikasi_oleh' => Auth::id(),
                'waktu_verifikasi' => now(),
                'alasan_penolakan' => null,
            ]);

            $pembayaran->penyewaan()->update([
                'status_penyewaan' => 'dikonfirmasi',
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with('error', 'Pembayaran sudah diproses.');
        }

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran berhasil disetujui.');
    }

    // # MENOLAK PEMBAYARAN
    public function tolak(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $hasil = DB::transaction(function () use ($id, $validated) {
            $pembayaran = Pembayaran::where('idpembayaran', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status_pembayaran !== 'menunggu') {
                return false;
            }

            $pembayaran->update([
                'status_pembayaran' => 'ditolak',
                'diverifikasi_oleh' => Auth::id(),
                'waktu_verifikasi' => now(),
                'alasan_penolakan' => $validated['alasan_penolakan'],
            ]);

            $pembayaran->penyewaan()->update([
                'status_penyewaan' => 'menunggu_pembayaran',
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with('error', 'Pembayaran sudah diproses.');
        }

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }

    // # MENAMPILKAN PENYEWAAN MILIK CUSTOMER
    public function customerIndex(): View
    {
        $penyewaan = Penyewaan::with([
            'pembayaran',
            'detailPenyewaan.pc',
        ])
            ->where('user_iduser', Auth::id())
            ->orderByDesc('idpenyewaan')
            ->paginate(10);

        return view('customer.pembayaran.index', compact('penyewaan'));
    }

    // # MENGIRIM PEMBAYARAN OLEH CUSTOMER
    public function kirim(Request $request, string $id): RedirectResponse
    {
        $penyewaan = Penyewaan::where('user_iduser', Auth::id())
            ->findOrFail($id);

        $pembayaran = Pembayaran::where(
            'penyewaan_idpenyewaan',
            $penyewaan->idpenyewaan
        )->first();

        if ($pembayaran && $pembayaran->status_pembayaran !== 'ditolak') {
            return back()->with(
                'error',
                'Pembayaran untuk penyewaan ini sudah dikirim atau disetujui.'
            );
        }

        $dataPembayaran = [
            'tgl_pembayaran' => now(),
            'jumlah_bayar' => $penyewaan->total_biaya,
            'status_pembayaran' => 'menunggu',
            'diverifikasi_oleh' => null,
            'waktu_verifikasi' => null,
            'alasan_penolakan' => null,
        ];

        if ($pembayaran) {
            $pembayaran->update($dataPembayaran);
        } else {
            Pembayaran::create(array_merge(
                $dataPembayaran,
                [
                    'penyewaan_idpenyewaan' => $penyewaan->idpenyewaan,
                ]
            ));
        }

        return redirect()
            ->route('customer.pembayaran.index')
            ->with('success', 'Pembayaran berhasil dikirim dan menunggu verifikasi Admin.');
    }
}
