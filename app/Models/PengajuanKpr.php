<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanKpr extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_kpr';

    protected $fillable = [
        'kode_pengajuan', 'user_id', 'nama', 'nik', 'email',
        'nomor_hp', 'alamat', 'pekerjaan', 'penghasilan',
        'harga_rumah', 'dp', 'tenor', 'bunga',
        'cicilan_per_bulan', 'total_pembayaran',
        'ktp', 'slip_gaji', 'status', 'catatan_admin',
    ];

    protected $casts = [
        'penghasilan'        => 'decimal:2',
        'harga_rumah'        => 'decimal:2',
        'dp'                 => 'decimal:2',
        'cicilan_per_bulan'  => 'decimal:2',
        'total_pembayaran'   => 'decimal:2',
        'bunga'              => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateKode(): string
    {
        $prefix = 'KPR';
        $date   = now()->format('Ymd');
        $last   = static::whereDate('created_at', today())->count() + 1;
        return $prefix . $date . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'   => '<span class="badge-pending">Pending</span>',
            'diproses'  => '<span class="badge-diproses">Diproses</span>',
            'disetujui' => '<span class="badge-disetujui">Disetujui</span>',
            'ditolak'   => '<span class="badge-ditolak">Ditolak</span>',
            default     => '<span class="badge-pending">Pending</span>',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'yellow',
            'diproses'  => 'blue',
            'disetujui' => 'green',
            'ditolak'   => 'red',
            default     => 'gray',
        };
    }

    public function getDpPersenAttribute(): float
    {
        if ($this->harga_rumah > 0) {
            return round(($this->dp / $this->harga_rumah) * 100, 2);
        }
        return 0;
    }

    public function getPokokPinjamanAttribute(): float
    {
        return $this->harga_rumah - $this->dp;
    }
}
