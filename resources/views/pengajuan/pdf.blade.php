<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body{font-family:Arial,sans-serif;font-size:11px;color:#222;margin:0;padding:20px}
  .header{background:#1e3a8a;color:white;padding:20px;border-radius:8px;margin-bottom:20px}
  .header h1{margin:0;font-size:20px}
  .header p{margin:4px 0 0;opacity:.8;font-size:11px}
  .badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:10px;font-weight:bold}
  .badge-pending{background:#fef3c7;color:#d97706}
  .badge-diproses{background:#dbeafe;color:#1d4ed8}
  .badge-disetujui{background:#d1fae5;color:#059669}
  .badge-ditolak{background:#fee2e2;color:#dc2626}
  .section{margin-bottom:16px}
  .section-title{font-size:12px;font-weight:bold;color:#1e3a8a;border-bottom:2px solid #1e3a8a;padding-bottom:4px;margin-bottom:10px}
  table{width:100%;border-collapse:collapse}
  td{padding:6px 8px;border-bottom:1px solid #f0f0f0;vertical-align:top}
  td:first-child{color:#666;width:40%}
  td:last-child{font-weight:600}
  .footer{margin-top:30px;padding-top:15px;border-top:1px solid #ddd;text-align:center;color:#888;font-size:10px}
  .highlight{background:#eff6ff;border:1px solid #bfdbfe;border-radius:6px;padding:12px;margin-bottom:16px}
  .highlight .cicilan{font-size:20px;font-weight:bold;color:#1d4ed8}
</style>
</head>
<body>
<div class="header">
  <h1>KPR Rumahku</h1>
  <p>Dokumen Pengajuan KPR - {{ $pengajuan->kode_pengajuan }}</p>
  <p>Tanggal Cetak: {{ now()->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB</p>
</div>

<div style="display:flex;justify-content:space-between;margin-bottom:16px;align-items:center">
  <div><strong>Kode Pengajuan:</strong> {{ $pengajuan->kode_pengajuan }}</div>
  <div class="badge badge-{{ $pengajuan->status }}">{{ strtoupper($pengajuan->status) }}</div>
</div>

<div class="highlight">
  <p style="margin:0 0 4px;font-size:11px;color:#666">Estimasi Cicilan per Bulan</p>
  <div class="cicilan">Rp {{ number_format($pengajuan->cicilan_per_bulan,0,',','.') }}</div>
  <p style="margin:4px 0 0;font-size:10px;color:#666">Total Pembayaran: Rp {{ number_format($pengajuan->total_pembayaran,0,',','.') }}</p>
</div>

<div class="section">
  <div class="section-title">Data Pribadi</div>
  <table>
    <tr><td>Nama Lengkap</td><td>{{ $pengajuan->nama }}</td></tr>
    <tr><td>NIK</td><td>{{ $pengajuan->nik }}</td></tr>
    <tr><td>Email</td><td>{{ $pengajuan->email }}</td></tr>
    <tr><td>No. HP</td><td>{{ $pengajuan->nomor_hp }}</td></tr>
    <tr><td>Pekerjaan</td><td>{{ $pengajuan->pekerjaan }}</td></tr>
    <tr><td>Alamat</td><td>{{ $pengajuan->alamat }}</td></tr>
  </table>
</div>

<div class="section">
  <div class="section-title">Data Keuangan & Properti</div>
  <table>
    <tr><td>Penghasilan Bulanan</td><td>Rp {{ number_format($pengajuan->penghasilan,0,',','.') }}</td></tr>
    <tr><td>Harga Rumah</td><td>Rp {{ number_format($pengajuan->harga_rumah,0,',','.') }}</td></tr>
    <tr><td>Uang Muka (DP)</td><td>Rp {{ number_format($pengajuan->dp,0,',','.') }} ({{ $pengajuan->dp_persen }}%)</td></tr>
    <tr><td>Pokok Pinjaman</td><td>Rp {{ number_format($pengajuan->pokok_pinjaman,0,',','.') }}</td></tr>
    <tr><td>Tenor</td><td>{{ $pengajuan->tenor }} Tahun</td></tr>
    <tr><td>Suku Bunga</td><td>{{ $pengajuan->bunga }}% / tahun</td></tr>
    <tr><td>Cicilan per Bulan</td><td>Rp {{ number_format($pengajuan->cicilan_per_bulan,0,',','.') }}</td></tr>
    <tr><td>Total Pembayaran</td><td>Rp {{ number_format($pengajuan->total_pembayaran,0,',','.') }}</td></tr>
  </table>
</div>

@if($pengajuan->catatan_admin)
<div class="section">
  <div class="section-title">Catatan Admin</div>
  <p>{{ $pengajuan->catatan_admin }}</p>
</div>
@endif

<div class="footer">
  <p>Dokumen ini digenerate secara otomatis oleh sistem KPR Rumahku.</p>
  <p>© {{ date('Y') }} KPR Rumahku. Dokumen ini sah tanpa tanda tangan.</p>
</div>
</body>
</html>
