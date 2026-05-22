<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengajuanKprRequest;
use App\Models\PengajuanKpr;
use App\Models\SimulasiKpr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuan = PengajuanKpr::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pengajuan.index', compact('pengajuan'));
    }

    public function create(Request $request)
    {
        // Pre-fill dari simulasi jika ada query params
        $prefill = [
            'harga_rumah' => $request->query('harga_rumah', ''),
            'dp'          => $request->query('dp', ''),
            'tenor'       => $request->query('tenor', '15'),
            'bunga'       => $request->query('bunga', '7.5'),
        ];

        return view('pengajuan.create', compact('prefill'));
    }

    public function store(PengajuanKprRequest $request)
    {
        $data = $request->validated();

        // Upload KTP
        if ($request->hasFile('ktp')) {
            $data['ktp'] = $request->file('ktp')->store('ktp', 'public');
        }

        // Upload Slip Gaji
        if ($request->hasFile('slip_gaji')) {
            $data['slip_gaji'] = $request->file('slip_gaji')->store('slip_gaji', 'public');
        }

        // Hitung cicilan
        $hasil = SimulasiKpr::hitung($data);
        $data['cicilan_per_bulan'] = $hasil['cicilan_per_bulan'];
        $data['total_pembayaran']  = $hasil['total_pembayaran'];

        // Generate kode pengajuan
        $data['kode_pengajuan'] = PengajuanKpr::generateKode();
        $data['user_id']        = auth()->id();

        $pengajuan = PengajuanKpr::create($data);

        return redirect()
            ->route('pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan KPR berhasil dikirim! Kode: ' . $pengajuan->kode_pengajuan);
    }

    public function show(PengajuanKpr $pengajuan)
    {
        // Pastikan hanya pemilik yang bisa lihat
        if ($pengajuan->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('pengajuan.show', compact('pengajuan'));
    }

    public function exportPdf(PengajuanKpr $pengajuan)
    {
        if ($pengajuan->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pengajuan.pdf', compact('pengajuan'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('KPR-' . $pengajuan->kode_pengajuan . '.pdf');
    }
}
