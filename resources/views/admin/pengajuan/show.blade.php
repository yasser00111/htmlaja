@extends('layouts.admin')
@section('title','Detail Pengajuan')
@section('page-title','Detail Pengajuan')
@section('page-subtitle','{{ $pengajuan->kode_pengajuan }}')
@section('content')
<div class="max-w-4xl mx-auto">
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.pengajuan.index') }}" class="p-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 hover:text-primary-600 transition-colors shadow-sm">
      <i class="fas fa-arrow-left"></i>
    </a>
    <div class="flex-1">
      <h2 class="font-bold text-gray-900 dark:text-white text-lg">{{ $pengajuan->kode_pengajuan }}</h2>
      <p class="text-sm text-gray-500 dark:text-gray-400">Diajukan: {{ $pengajuan->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm') }}</p>
    </div>
    <x-status-badge :status="$pengajuan->status"/>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
    <!-- Approval Form -->
    <div class="lg:col-span-1">
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm sticky top-20">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2"><i class="fas fa-gavel text-primary-500"></i> Update Status</h3>
        <form action="{{ route('admin.pengajuan.update-status',$pengajuan) }}" method="POST" class="space-y-4">
          @csrf @method('PATCH')
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Status Baru</label>
            <select name="status" class="w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
              @foreach(['pending'=>'Pending','diproses'=>'Diproses','disetujui'=>'Disetujui','ditolak'=>'Ditolak'] as $v=>$l)
              <option value="{{ $v }}" {{ $pengajuan->status===$v?'selected':'' }}>{{ $l }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Catatan Admin</label>
            <textarea name="catatan_admin" rows="3" placeholder="Opsional: alasan penolakan atau informasi tambahan..." class="w-full px-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none resize-none">{{ $pengajuan->catatan_admin }}</textarea>
          </div>
          <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 rounded-xl transition-all text-sm">
            <i class="fas fa-save mr-1"></i> Simpan Status
          </button>
        </form>
        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 space-y-2">
          <a href="{{ route('admin.pengajuan.export-pdf',$pengajuan) }}" class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-xl transition-all text-sm">
            <i class="fas fa-file-pdf"></i> Export PDF
          </a>
        </div>
      </div>
    </div>

    <!-- Detail Content -->
    <div class="lg:col-span-2 space-y-4">
      <!-- KPR Summary -->
      <div class="bg-gradient-to-r from-primary-700 to-primary-900 rounded-2xl p-5 text-white">
        <p class="text-primary-200 text-xs mb-1">Cicilan per Bulan</p>
        <p class="text-3xl font-extrabold">Rp {{ number_format($pengajuan->cicilan_per_bulan,0,',','.') }}</p>
        <div class="grid grid-cols-2 gap-3 mt-4">
          <div class="bg-white/10 rounded-xl p-3 border border-white/20">
            <p class="text-primary-200 text-xs">Harga Rumah</p>
            <p class="text-white font-semibold text-sm">Rp {{ number_format($pengajuan->harga_rumah,0,',','.') }}</p>
          </div>
          <div class="bg-white/10 rounded-xl p-3 border border-white/20">
            <p class="text-primary-200 text-xs">Total Pembayaran</p>
            <p class="text-white font-semibold text-sm">Rp {{ number_format($pengajuan->total_pembayaran,0,',','.') }}</p>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-700"><i class="fas fa-user text-primary-500"></i> Data Nasabah</h3>
        <div class="grid grid-cols-2 gap-3">
          @foreach(['Nama'=>$pengajuan->nama,'NIK'=>$pengajuan->nik,'Email'=>$pengajuan->email,'No. HP'=>$pengajuan->nomor_hp,'Pekerjaan'=>$pengajuan->pekerjaan,'Penghasilan'=>'Rp '.number_format($pengajuan->penghasilan,0,',','.'), 'DP'=>'Rp '.number_format($pengajuan->dp,0,',','.').' ('.$pengajuan->dp_persen.'%)', 'Tenor'=>$pengajuan->tenor.' Tahun @ '.$pengajuan->bunga.'%'] as $k=>$v)
          <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-3">
            <p class="text-xs text-gray-400 dark:text-gray-500 mb-0.5">{{ $k }}</p>
            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $v }}</p>
          </div>
          @endforeach
        </div>
        <div class="mt-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl p-3">
          <p class="text-xs text-gray-400 dark:text-gray-500 mb-0.5">Alamat</p>
          <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $pengajuan->alamat }}</p>
        </div>
      </div>

      <!-- Dokumen -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2"><i class="fas fa-paperclip text-primary-500"></i> Dokumen</h3>
        <div class="grid grid-cols-2 gap-4">
          @foreach(['ktp'=>'KTP','slip_gaji'=>'Slip Gaji'] as $field=>$label)
          <div class="border border-gray-100 dark:border-gray-700 rounded-xl p-4 text-center hover:border-primary-200 dark:hover:border-primary-800 transition-colors">
            <i class="fas fa-file-pdf text-3xl {{ $pengajuan->$field?'text-red-400':'text-gray-300 dark:text-gray-600' }} mb-2"></i>
            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</p>
            @if($pengajuan->$field)
            <a href="{{ Storage::url($pengajuan->$field) }}" target="_blank" class="inline-flex items-center gap-1 mt-2 text-xs bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 hover:bg-primary-100 px-3 py-1.5 rounded-lg transition-colors font-medium">
              <i class="fas fa-eye"></i> Lihat
            </a>
            @else
            <p class="text-xs text-gray-400 mt-2">Tidak ada file</p>
            @endif
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
