<?php

namespace App\Http\Controllers;

use App\Models\PengajuanKpr;
use App\Models\SimulasiKpr;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total'     => PengajuanKpr::where('user_id', $user->id)->count(),
            'pending'   => PengajuanKpr::where('user_id', $user->id)->where('status', 'pending')->count(),
            'disetujui' => PengajuanKpr::where('user_id', $user->id)->where('status', 'disetujui')->count(),
            'ditolak'   => PengajuanKpr::where('user_id', $user->id)->where('status', 'ditolak')->count(),
        ];

        $pengajuanTerbaru = PengajuanKpr::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $simulasiTerbaru = SimulasiKpr::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact('stats', 'pengajuanTerbaru', 'simulasiTerbaru'));
    }
}
