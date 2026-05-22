<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SimulasiKpr extends Model
{
    use HasFactory;

    protected $table = 'simulasi_kpr';

    protected $fillable = [
        'user_id', 'harga_rumah', 'dp', 'dp_persen', 'tenor',
        'bunga', 'penghasilan', 'pokok_pinjaman',
        'cicilan_per_bulan', 'total_bunga', 'total_pembayaran',
        'persen_kemampuan', 'status_kelayakan', 'ip_address',
    ];

    protected $casts = [
        'harga_rumah'       => 'decimal:2',
        'dp'                => 'decimal:2',
        'dp_persen'         => 'decimal:2',
        'bunga'             => 'decimal:2',
        'penghasilan'       => 'decimal:2',
        'pokok_pinjaman'    => 'decimal:2',
        'cicilan_per_bulan' => 'decimal:2',
        'total_bunga'       => 'decimal:2',
        'total_pembayaran'  => 'decimal:2',
        'persen_kemampuan'  => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function hitung(array $data): array
    {
        $harga   = (float) $data['harga_rumah'];
        $dp      = (float) $data['dp'];
        $tenor   = (int)   $data['tenor'];
        $bunga   = (float) $data['bunga'];
        $income  = (float) ($data['penghasilan'] ?? 0);

        $pokok       = $harga - $dp;
        $bungaBulanan = $bunga / 12 / 100;
        $n           = $tenor * 12;

        if ($bungaBulanan > 0) {
            $cicilan = $pokok * ($bungaBulanan * pow(1 + $bungaBulanan, $n))
                       / (pow(1 + $bungaBulanan, $n) - 1);
        } else {
            $cicilan = $pokok / $n;
        }

        $totalBayar  = $cicilan * $n;
        $totalBunga  = $totalBayar - $pokok;
        $dpPersen    = $harga > 0 ? round(($dp / $harga) * 100, 2) : 0;
        $persenKemampuan = $income > 0 ? round(($cicilan / $income) * 100, 2) : 0;
        $layak       = $income > 0 ? ($persenKemampuan <= 40 ? 'layak' : 'tidak_layak') : null;

        return [
            'pokok_pinjaman'    => round($pokok, 2),
            'cicilan_per_bulan' => round($cicilan, 2),
            'total_bunga'       => round($totalBunga, 2),
            'total_pembayaran'  => round($totalBayar, 2),
            'dp_persen'         => $dpPersen,
            'persen_kemampuan'  => $persenKemampuan,
            'status_kelayakan'  => $layak,
        ];
    }
}
