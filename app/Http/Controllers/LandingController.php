<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $testimoni = [
            [
                'nama'   => 'Budi Santoso',
                'kota'   => 'Bandung',
                'pesan'  => 'Proses KPR sangat mudah dan cepat. Dalam 2 minggu rumah impian saya sudah bisa dihuni. Terima kasih KPR Rumahku!',
                'rating' => 5,
                'avatar' => 'BS',
            ],
            [
                'nama'   => 'Siti Rahayu',
                'kota'   => 'Surabaya',
                'pesan'  => 'Simulasi KPR sangat membantu saya menghitung kemampuan cicilan. Prosesnya transparan dan tim CS sangat responsif.',
                'rating' => 5,
                'avatar' => 'SR',
            ],
            [
                'nama'   => 'Ahmad Fauzi',
                'kota'   => 'Jakarta',
                'pesan'  => 'Bunga kompetitif dan proses persetujuan cepat. Rekomen banget untuk yang mau beli rumah pertama!',
                'rating' => 5,
                'avatar' => 'AF',
            ],
            [
                'nama'   => 'Dewi Kusuma',
                'kota'   => 'Yogyakarta',
                'pesan'  => 'Sudah 3 tahun cicilan KPR di sini, tidak ada masalah. Sistem online sangat memudahkan pemantauan angsuran.',
                'rating' => 4,
                'avatar' => 'DK',
            ],
        ];

        $faqs = [
            [
                'pertanyaan' => 'Apa saja syarat untuk mengajukan KPR?',
                'jawaban'    => 'Syarat utama KPR: WNI berusia 21-65 tahun, memiliki penghasilan tetap min. Rp 3 juta/bulan, menyerahkan KTP, NPWP, slip gaji 3 bulan terakhir, dan rekening koran 3 bulan terakhir.',
            ],
            [
                'pertanyaan' => 'Berapa lama proses persetujuan KPR?',
                'jawaban'    => 'Proses persetujuan KPR membutuhkan waktu 7-14 hari kerja setelah semua dokumen lengkap diterima dan diverifikasi oleh tim kami.',
            ],
            [
                'pertanyaan' => 'Berapa minimum DP (uang muka) yang harus dibayarkan?',
                'jawaban'    => 'Minimum DP adalah 10% dari harga rumah untuk rumah pertama. Untuk rumah kedua dan seterusnya, minimum DP adalah 20-30%.',
            ],
            [
                'pertanyaan' => 'Apakah bisa mengajukan KPR untuk rumah second?',
                'jawaban'    => 'Ya, kami melayani KPR untuk rumah baru maupun second (bekas). Untuk rumah second, diperlukan penilaian (appraisal) dari tim penilai kami.',
            ],
            [
                'pertanyaan' => 'Apakah ada biaya administrasi pengajuan?',
                'jawaban'    => 'Pengajuan dan simulasi KPR di platform kami sepenuhnya GRATIS. Biaya akan muncul setelah pengajuan disetujui, berupa biaya provisi dan asuransi.',
            ],
            [
                'pertanyaan' => 'Bagaimana cara memantau status pengajuan KPR?',
                'jawaban'    => 'Setelah mendaftar, Anda dapat memantau status pengajuan melalui dashboard akun Anda secara real-time. Notifikasi juga akan dikirimkan via email.',
            ],
        ];

        $stats = [
            ['label' => 'Nasabah Terpercaya', 'value' => '50.000+', 'icon' => 'users'],
            ['label' => 'Pengajuan Disetujui', 'value' => '42.000+', 'icon' => 'check-circle'],
            ['label' => 'Total Pembiayaan', 'value' => 'Rp 12 T+', 'icon' => 'currency-dollar'],
            ['label' => 'Kota Terjangkau', 'value' => '120+', 'icon' => 'location-marker'],
        ];

        return view('landing.index', compact('testimoni', 'faqs', 'stats'));
    }
}
