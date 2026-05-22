<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimulasiRequest;
use App\Models\SimulasiKpr;
use Illuminate\Http\Request;

class SimulasiController extends Controller
{
    public function index()
    {
        return view('simulasi.index');
    }

    public function hitung(SimulasiRequest $request)
    {
        $data  = $request->validated();
        $hasil = SimulasiKpr::hitung($data);

        // Simpan ke database
        SimulasiKpr::create(array_merge($data, $hasil, [
            'user_id'    => auth()->id(),
            'ip_address' => $request->ip(),
        ]));

        // Buat jadwal cicilan per tahun (untuk grafik)
        $jadwal = $this->buatJadwalCicilan($data, $hasil);

        return view('simulasi.hasil', compact('data', 'hasil', 'jadwal'));
    }

    public function hitungApi(Request $request)
    {
        $request->validate([
            'harga_rumah' => ['required', 'numeric', 'min:0'],
            'dp'          => ['required', 'numeric', 'min:0'],
            'tenor'       => ['required', 'numeric', 'min:1'],
            'bunga'       => ['required', 'numeric', 'min:0'],
            'penghasilan' => ['nullable', 'numeric', 'min:0'],
        ]);

        $hasil = SimulasiKpr::hitung($request->all());

        return response()->json([
            'success' => true,
            'data'    => $hasil,
        ]);
    }

    private function buatJadwalCicilan(array $data, array $hasil): array
    {
        $pokok        = $hasil['pokok_pinjaman'];
        $bungaBulanan = (float) $data['bunga'] / 12 / 100;
        $cicilan      = $hasil['cicilan_per_bulan'];
        $tenor        = (int) $data['tenor'];
        $saldo        = $pokok;

        $jadwal = [];
        for ($tahun = 1; $tahun <= $tenor; $tahun++) {
            $totalBungaTahun  = 0;
            $totalPokokTahun  = 0;
            for ($bulan = 1; $bulan <= 12; $bulan++) {
                if ($saldo <= 0) break;
                $bungaBulan  = $saldo * $bungaBulanan;
                $pokokBulan  = $cicilan - $bungaBulan;
                $saldo      -= $pokokBulan;
                $totalBungaTahun  += $bungaBulan;
                $totalPokokTahun  += $pokokBulan;
            }
            $jadwal[] = [
                'tahun'       => $tahun,
                'pokok'       => round($totalPokokTahun, 2),
                'bunga'       => round($totalBungaTahun, 2),
                'total'       => round($totalPokokTahun + $totalBungaTahun, 2),
                'sisa_saldo'  => round(max($saldo, 0), 2),
            ];
        }

        return $jadwal;
    }
}
