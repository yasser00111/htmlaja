<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanKpr;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanKpr::with('user')->latest();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('nama', 'like', "%{$q}%")
                   ->orWhere('kode_pengajuan', 'like', "%{$q}%")
                   ->orWhere('nik', 'like', "%{$q}%")
                   ->orWhere('email', 'like', "%{$q}%");
            });
        }

        // Filter tanggal
        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $pengajuan = $query->paginate(15)->withQueryString();

        $statusOptions = ['pending', 'diproses', 'disetujui', 'ditolak'];

        return view('admin.pengajuan.index', compact('pengajuan', 'statusOptions'));
    }

    public function show(PengajuanKpr $pengajuan)
    {
        $pengajuan->load('user');
        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function updateStatus(Request $request, PengajuanKpr $pengajuan)
    {
        $request->validate([
            'status'        => ['required', 'in:pending,diproses,disetujui,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldStatus = $pengajuan->status;
        $pengajuan->update([
            'status'        => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        $statusLabel = [
            'pending'   => 'Pending',
            'diproses'  => 'Diproses',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
        ];

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan)
            ->with('success', "Status pengajuan {$pengajuan->kode_pengajuan} berhasil diubah dari {$statusLabel[$oldStatus]} menjadi {$statusLabel[$request->status]}.");
    }

    public function exportPdf(PengajuanKpr $pengajuan)
    {
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pengajuan.pdf', compact('pengajuan'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('KPR-' . $pengajuan->kode_pengajuan . '.pdf');
    }

    public function destroy(PengajuanKpr $pengajuan)
    {
        // Hapus file terkait
        if ($pengajuan->ktp) {
            \Storage::disk('public')->delete($pengajuan->ktp);
        }
        if ($pengajuan->slip_gaji) {
            \Storage::disk('public')->delete($pengajuan->slip_gaji);
        }

        $kode = $pengajuan->kode_pengajuan;
        $pengajuan->delete();

        return redirect()
            ->route('admin.pengajuan.index')
            ->with('success', "Pengajuan {$kode} berhasil dihapus.");
    }
}
