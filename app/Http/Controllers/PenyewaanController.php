<?php

namespace App\Http\Controllers;

use App\Models\PC;
use App\Models\Penyewaan;
use App\Models\DetailPenyewaan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PenyewaanController extends Controller
{
        // DASHBOARD CUSTOMER

public function dashboard(): View
{
    $userId = Auth::id();

    $totalPenyewaan = Penyewaan::where('user_iduser', $userId)->count();

    $menungguPembayaran = Penyewaan::where('user_iduser', $userId)
        ->where('status_penyewaan', 'menunggu_pembayaran')
        ->count();

    $sedangBerlangsung = Penyewaan::where('user_iduser', $userId)
        ->where('status_penyewaan', 'berlangsung')
        ->count();

    $penyewaanAktif = Penyewaan::with([
        'detailPenyewaan.pc.kategori',
        'detailPenyewaan.pc.area',
        'detailPenyewaan.sesi',
    ])
        ->where('user_iduser', $userId)
        ->where('status_penyewaan', 'berlangsung')
        ->latest('tgl_penyewaan')
        ->first();

    $pcTersedia = PC::with(['kategori', 'area'])
        ->where('status', '1')
        ->orderBy('nama_pc')
        ->take(4)
        ->get();

    $penyewaanTerbaru = Penyewaan::with([
        'pembayaran',
        'detailPenyewaan.pc',
    ])
        ->where('user_iduser', $userId)
        ->latest('tgl_penyewaan')
        ->take(5)
        ->get();

    return view('customer.dashboard', compact(
        'totalPenyewaan',
        'menungguPembayaran',
        'sedangBerlangsung',
        'penyewaanAktif',
        'pcTersedia',
        'penyewaanTerbaru'
    ));
}

    // # MENAMPILKAN KATALOG PC CUSTOMER
    public function index(): View
    {
        $pc = PC::with(['kategori', 'area'])
            ->where('status', '1')
            ->orderBy('nama_pc')
            ->get();

        return view('customer.penyewaan.index', compact('pc'));
    }

    // # MENYIMPAN PEMESANAN CUSTOMER
    public function store(Request $request): RedirectResponse
    {
        $pcIds = $request->input('pc_ids', []);

        if (!is_array($pcIds)) {
            $pcIds = [];
        }

        $rules = [
            'pc_ids' => ['required', 'array', 'min:1'],
            'pc_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:p_c_s,idpc',
            ],
        ];

        foreach ($pcIds as $pcId) {
            $rules["waktu_mulai.$pcId"] = [
                'required',
                'date',
                'after_or_equal:now',
            ];

            $rules["durasi.$pcId"] = [
                'required',
                'integer',
                'min:1',
            ];
        }

        $validated = $request->validate($rules, [
            'pc_ids.required' => 'Pilih minimal satu PC.',
            'pc_ids.min' => 'Pilih minimal satu PC.',
            'waktu_mulai.*.required' => 'Waktu mulai setiap PC wajib diisi.',
            'waktu_mulai.*.after_or_equal' => 'Waktu mulai tidak boleh sebelum waktu sekarang.',
            'durasi.*.required' => 'Durasi setiap PC wajib diisi.',
            'durasi.*.min' => 'Durasi minimal satu jam.',
        ]);

        DB::transaction(function () use ($validated, $request) {

            // # MENGUNCI DATA PC YANG DIPILIH
            $pcs = PC::whereIn('idpc', $validated['pc_ids'])
                ->orderBy('idpc')
                ->lockForUpdate()
                ->get()
                ->keyBy('idpc');

            if ($pcs->count() !== count($validated['pc_ids'])) {
                throw ValidationException::withMessages([
                    'pc_ids' => 'Salah satu PC tidak ditemukan.',
                ]);
            }

            $detailData = [];
            $waktuPalingAwal = null;
            $waktuPalingAkhir = null;
            $totalBiaya = 0;

            // # VALIDASI DAN PERHITUNGAN SETIAP PC
            foreach ($validated['pc_ids'] as $pcId) {
                $pc = $pcs->get($pcId);

                if (!$pc || $pc->status !== '1') {
                    throw ValidationException::withMessages([
                        'pc_ids' => 'Salah satu PC sudah tidak aktif. Silakan pilih PC lain.',
                    ]);
                }

                $waktuMulai = Carbon::parse(
                    $request->input("waktu_mulai.$pcId")
                );

                $durasi = (int) $request->input("durasi.$pcId");

                $waktuSelesai = $waktuMulai->copy()
                    ->addHours($durasi);

                // # CEK BENTROK JADWAL
                $bentrok = DetailPenyewaan::where('pc_idpc', $pcId)
                    ->whereNotNull('waktu_mulai')
                    ->whereHas('penyewaan', function ($query) {
                        $query->whereIn('status_penyewaan', [
                            'dikonfirmasi',
                            'berlangsung',
                        ]);
                    })
                    ->whereDoesntHave('sesi', function ($query) {
                        $query->where('status_sesi', 'selesai');
                    })
                    ->where(
                        'waktu_mulai',
                        '<',
                        $waktuSelesai
                    )
                    ->whereRaw(
                        "detail_penyewaan.waktu_mulai +
                        (detail_penyewaan.durasi * INTERVAL '1 hour') > ?",
                        [$waktuMulai]
                    )
                    ->exists();

                if ($bentrok) {
                    throw ValidationException::withMessages([
                        'waktu_mulai.' . $pcId =>
                            'Jadwal ' . $pc->nama_pc .
                            ' berbenturan dengan penyewaan lain. Silakan pilih waktu berbeda.',
                    ]);
                }

                // # HITUNG SUBTOTAL
                $hargaPerJam = (float) $pc->harga_per_jam;
                $subtotal = round($hargaPerJam * $durasi, 2);

                $detailData[] = [
                    'pc_idpc' => $pc->idpc,
                    'waktu_mulai' => $waktuMulai,
                    'durasi' => $durasi,
                    'harga_per_jam' => $hargaPerJam,
                    'subtotal' => $subtotal,
                ];

                $totalBiaya += $subtotal;

                if (
                    $waktuPalingAwal === null ||
                    $waktuMulai->lt($waktuPalingAwal)
                ) {
                    $waktuPalingAwal = $waktuMulai->copy();
                }

                if (
                    $waktuPalingAkhir === null ||
                    $waktuSelesai->gt($waktuPalingAkhir)
                ) {
                    $waktuPalingAkhir = $waktuSelesai->copy();
                }
            }

            // # MEMBUAT HEADER PENYEWAAN
            $kodePenyewaan = 'NS-' .
                now()->format('YmdHis') . '-' .
                Str::upper(Str::random(4));

            $penyewaan = Penyewaan::create([
                'kode_penyewaan' => $kodePenyewaan,
                'tgl_penyewaan' => now(),
                'waktu_mulai' => $waktuPalingAwal,
                'durasi' => (int) ceil(
                    $waktuPalingAwal->diffInMinutes(
                        $waktuPalingAkhir
                    ) / 60
                ),
                'total_biaya' => $totalBiaya,
                'status_penyewaan' => 'menunggu_pembayaran',
                'user_iduser' => Auth::id(),
            ]);

            // # MENYIMPAN DETAIL SETIAP PC
            foreach ($detailData as $detail) {
                $penyewaan->detailPenyewaan()->create($detail);
            }
        });

        return redirect()
            ->route('customer.pembayaran.index')
            ->with(
                'success',
                'Pemesanan berhasil dibuat. Silakan lanjutkan pembayaran.'
            );
    }
}
