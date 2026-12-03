<?php

namespace App\Http\Controllers;

use App\Models\PC;
use App\Models\Penyewaan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPc = PC::count();

        $totalPenyewaan = Penyewaan::count();

        $penyewaanTerbaru = Penyewaan::with('user')
            ->orderBy('tgl_penyewaan', 'desc')
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalPc',
            'totalPenyewaan',
            'penyewaanTerbaru'
        ));
    }
}
