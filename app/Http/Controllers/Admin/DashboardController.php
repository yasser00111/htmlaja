<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanKpr;
use App\Models\SimulasiKpr;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total'     => PengajuanKpr::count(),
            'pending'   => PengajuanKpr::where('status', 'pending')->count(),
            'diproses'  => PengajuanKpr::where('status', 'diproses')->count(),
            'disetujui' => PengajuanKpr::where('status', 'disetujui')->count(),
            'ditolak'   => PengajuanKpr::where('status', 'ditolak')->count(),
            'total_user'      => User::where('role', 'user')->count(),
            'total_simulasi'  => SimulasiKpr::count(),
            'total_nilai'     => PengajuanKpr::where('status', 'disetujui')->sum('harga_rumah'),
        ];

        // Grafik bulanan (12 bulan terakhir)
        $bulanLabel = [];
        $bulanData  = [];
        $bulanDisetujui = [];

        for ($i = 11; $i >= 0; $i--) {
            $tgl    = now()->subMonths($i);
            $bulanLabel[] = $tgl->locale('id')->isoFormat('MMM YY');

            $bulanData[] = PengajuanKpr::whereYear('created_at', $tgl->year)
                ->whereMonth('created_at', $tgl->month)
                ->count();

            $bulanDisetujui[] = PengajuanKpr::whereYear('created_at', $tgl->year)
                ->whereMonth('created_at', $tgl->month)
                ->where('status', 'disetujui')
                ->count();
        }

        // Pengajuan terbaru
        $pengajuanTerbaru = PengajuanKpr::with('user')
            ->latest()
            ->take(8)
            ->get();

        // Distribusi status untuk pie chart
        $distribusiStatus = [
            'pending'   => $stats['pending'],
            'diproses'  => $stats['diproses'],
            'disetujui' => $stats['disetujui'],
            'ditolak'   => $stats['ditolak'],
        ];

        return view('admin.dashboard', compact(
            'stats', 'bulanLabel', 'bulanData', 'bulanDisetujui',
            'pengajuanTerbaru', 'distribusiStatus'
        ));
    }
}
