@extends('layouts.app')
@section('title','Detail Pengajuan')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('pengajuan.index') }}" class="text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"><i class="fas fa-arrow-left"></i></a>
    <div>
      <h1 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $pengajuan->kode_pengajuan }}</h1>
      <p class="text-sm text-gray-500 dark:text-gray-400">Detail Pengajuan KPR</p>
    </div>
    <div class="ml-auto"><x-status-badge :status="$pengajuan->status" /></div>
  </div>

  <!-- Status Timeline -->
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm mb-5">
    <h3 class="font-bold text-gray-900 dark:text-white mb-5 flex items-center gap-2"><i class="fas fa-route text-primary-500"></i> Status Pengajuan</h3>
    <div class="flex items-center justify-between">
      @foreach(['pending'=>'Pending','diproses'=>'Diproses','disetujui'=>'Disetujui'] as $s=>$label)
      @php
        $steps=['pending','diproses','disetujui','ditolak'];
        $currIdx=array_search($pengajuan->status,$steps);
        $thisIdx=array_search($s,$steps);
        $isDone=$currIdx>=$thisIdx&&$pengajuan->status!=='ditolak';
        $isCurr=$pengajuan->status===$s;
      @endphp
      <div class="flex flex-col items-center flex-1">
        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm border-2 {{ $isDone?'bg-primary-600 border-primary-600 text-white':($isCurr?'border-primary-600 text-primary-600':'border-gray-300 text-gray-400') }}">
          @if($isDone&&!$isCurr)<i class="fas fa-check"></i>@else{{ $loop->index+1 }}@endif
        </div>
        <p class="text-xs mt-1.5 font-medium {{ $isDone?'text-primary-600 dark:text-primary-400':'text-gray-400' }}">{{ $label }}</p>
      </div>
      @if(!$loop->last)<div class="flex-1 h-0.5 mx-1 {{ $isDone?'bg-primary-500':'bg-gray-200 dark:bg-gray-700' }} -mt-5"></div>@endif
      @endforeach
    </div>
    @if($pengajuan->status==='ditolak')
    <div class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-3 text-sm text-red-700 dark:text-red-400">
      <i class="fas fa-times-circle mr-1"></i> <strong>Pengajuan Ditolak.</strong>
      @if($pengajuan->catatan_admin) Alasan: {{ $pengajuan->catatan_admin }} @endif
    </div>
    @endif
    @if($pengajuan->catatan_admin && $pengajuan->status!=='ditolak')
    <div class="mt-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-3 text-sm text-blue-700 dark:text-blue-400">
      <i class="fas fa-comment-dots mr-1"></i> Catatan Admin: {{ $pengajuan->catatan_admin }}
    </div>
    @endif
  </div>

  <!-- Detail Grid -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
      <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-700"><i class="fas fa-user text-primary-500"></i> Data Pribadi</h3>
      @foreach(['Nama'=>$pengajuan->nama,'NIK'=>$pengajuan->nik,'Email'=>$pengajuan->email,'No. HP'=>$pengajuan->nomor_hp,'Pekerjaan'=>$pengajuan->pekerjaan,'Alamat'=>$pengajuan->alamat] as $k=>$v)
      <div class="flex justify-between py-1.5 border-b border-gray-50 dark:border-gray-700 last:border-0 gap-2">
        <span class="text-xs text-gray-500 dark:text-gray-400 flex-shrink-0">{{ $k }}</span>
        <span class="text-xs font-medium text-gray-900 dark:text-white text-right">{{ $v }}</span>
      </div>
      @endforeach
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
      <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-700"><i class="fas fa-coins text-primary-500"></i> Data Keuangan</h3>
      @foreach([
        'Penghasilan'=>'Rp '.number_format($pengajuan->penghasilan,0,',','.'),
        'Harga Rumah'=>'Rp '.number_format($pengajuan->harga_rumah,0,',','.'),
        'DP'=>'Rp '.number_format($pengajuan->dp,0,',','.').' ('.$pengajuan->dp_persen.'%)',
        'Pinjaman'=>'Rp '.number_format($pengajuan->pokok_pinjaman,0,',','.'),
        'Tenor'=>$pengajuan->tenor.' Tahun',
        'Bunga'=>$pengajuan->bunga.'%/tahun',
        'Cicilan/Bulan'=>'Rp '.number_format($pengajuan->cicilan_per_bulan,0,',','.'),
        'Total Bayar'=>'Rp '.number_format($pengajuan->total_pembayaran,0,',','.'),
      ] as $k=>$v)
      <div class="flex justify-between py-1.5 border-b border-gray-50 dark:border-gray-700 last:border-0">
        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $k }}</span>
        <span class="text-xs font-semibold text-gray-900 dark:text-white">{{ $v }}</span>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Dokumen -->
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm mb-5">
    <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2"><i class="fas fa-folder-open text-primary-500"></i> Dokumen Pendukung</h3>
    <div class="grid grid-cols-2 gap-4">
      @foreach(['ktp'=>'KTP','slip_gaji'=>'Slip Gaji'] as $field=>$label)
      <div class="border border-gray-100 dark:border-gray-700 rounded-xl p-4 text-center">
        <i class="fas fa-file-pdf text-3xl {{ $pengajuan->$field ? 'text-red-400' : 'text-gray-300 dark:text-gray-600' }} mb-2"></i>
        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</p>
        @if($pengajuan->$field)
        <a href="{{ Storage::url($pengajuan->$field) }}" target="_blank" class="inline-flex items-center gap-1 mt-2 text-xs text-primary-600 dark:text-primary-400 hover:underline"><i class="fas fa-download"></i>Lihat File</a>
        @else
        <p class="text-xs text-gray-400 mt-2">Tidak ada file</p>
        @endif
      </div>
      @endforeach
    </div>
  </div>

  <div class="flex flex-col sm:flex-row gap-3">
    <a href="{{ route('pengajuan.export-pdf', $pengajuan) }}" class="flex-1 flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-xl transition-all text-sm">
      <i class="fas fa-file-pdf"></i> Download PDF
    </a>
    <a href="{{ route('pengajuan.index') }}" class="flex-1 flex items-center justify-center gap-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold py-3 rounded-xl transition-all text-sm">
      <i class="fas fa-arrow-left"></i> Kembali
    </a>
  </div>
</div>
</div>
@endsection
