<?php

namespace Database\Seeders;

use App\Models\PengajuanKpr;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengajuanSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@rumahku.id')->first();
        if (!$user) return;

        $samples = [
            [
                'nama'         => 'Budi Santoso',
                'nik'          => '3271010101800001',
                'email'        => 'budi@example.com',
                'nomor_hp'     => '081234567890',
                'alamat'       => 'Jl. Merdeka No. 10, Bandung',
                'pekerjaan'    => 'Karyawan Swasta',
                'penghasilan'  => 8000000,
                'harga_rumah'  => 500000000,
                'dp'           => 100000000,
                'tenor'        => 15,
                'bunga'        => 7.5,
                'status'       => 'disetujui',
            ],
            [
                'nama'         => 'Siti Rahma',
                'nik'          => '3271010202900002',
                'email'        => 'siti@example.com',
                'nomor_hp'     => '089876543210',
                'alamat'       => 'Jl. Pahlawan No. 5, Surabaya',
                'pekerjaan'    => 'PNS',
                'penghasilan'  => 6500000,
                'harga_rumah'  => 350000000,
                'dp'           => 70000000,
                'tenor'        => 20,
                'bunga'        => 7.0,
                'status'       => 'pending',
            ],
            [
                'nama'         => 'Ahmad Fauzi',
                'nik'          => '3171020303850003',
                'email'        => 'ahmad@example.com',
                'nomor_hp'     => '082111222333',
                'alamat'       => 'Jl. Raya Bogor No. 88, Depok',
                'pekerjaan'    => 'Wiraswasta',
                'penghasilan'  => 15000000,
                'harga_rumah'  => 800000000,
                'dp'           => 200000000,
                'tenor'        => 10,
                'bunga'        => 8.0,
                'status'       => 'diproses',
            ],
            [
                'nama'         => 'Dewi Kurnia',
                'nik'          => '3271030404920004',
                'email'        => 'dewi@example.com',
                'nomor_hp'     => '085999888777',
                'alamat'       => 'Jl. Diponegoro No. 20, Semarang',
                'pekerjaan'    => 'Guru',
                'penghasilan'  => 4500000,
                'harga_rumah'  => 600000000,
                'dp'           => 60000000,
                'tenor'        => 25,
                'bunga'        => 9.0,
                'status'       => 'ditolak',
            ],
        ];

        foreach ($samples as $i => $data) {
            $hasil = \App\Models\SimulasiKpr::hitung($data);
            PengajuanKpr::updateOrCreate(
                ['nik' => $data['nik']],
                array_merge($data, [
                    'user_id'           => $user->id,
                    'kode_pengajuan'    => 'KPR' . now()->format('Ymd') . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                    'cicilan_per_bulan' => $hasil['cicilan_per_bulan'],
                    'total_pembayaran'  => $hasil['total_pembayaran'],
                ])
            );
        }

        $this->command->info('✅ Data pengajuan KPR demo berhasil dibuat!');
    }
}
