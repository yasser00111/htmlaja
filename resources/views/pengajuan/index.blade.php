@extends('layouts.app')
@section('title','Pengajuan Saya')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Pengajuan KPR Saya</h1>
      <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Pantau semua status pengajuan KPR Anda.</p>
    </div>
    <a href="{{ route('pengajuan.create') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-all shadow-sm text-sm">
      <i class="fas fa-plus"></i> Ajukan Baru
    </a>
  </div>

  @if($pengajuan->isEmpty())
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-16 text-center border border-gray-100 dark:border-gray-700 shadow-sm">
    <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
      <i class="fas fa-file-alt text-3xl text-gray-300 dark:text-gray-500"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Belum ada pengajuan</h3>
    <p class="text-gray-500 dark:text-gray-400 text-sm mb-6">Anda belum memiliki pengajuan KPR. Mulai ajukan sekarang!</p>
    <a href="{{ route('pengajuan.create') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-xl transition-all">
      <i class="fas fa-file-signature"></i> Ajukan KPR Sekarang
    </a>
  </div>
  @else
  <div class="space-y-4">
    @foreach($pengajuan as $item)
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow p-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-home text-primary-600 dark:text-primary-400"></i>
          </div>
          <div>
            <div class="flex items-center gap-2 flex-wrap">
              <span class="font-bold text-gray-900 dark:text-white">{{ $item->kode_pengajuan }}</span>
              <x-status-badge :status="$item->status" />
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-0.5">Harga: <strong>Rp {{ number_format($item->harga_rumah,0,',','.') }}</strong></p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
              <i class="fas fa-calendar-alt mr-1"></i>{{ $item->created_at->locale('id')->isoFormat('D MMMM Y') }}
              <span class="mx-2">•</span>
              <i class="fas fa-clock mr-1"></i>Tenor {{ $item->tenor }} Tahun @ {{ $item->bunga }}%
            </p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <div class="text-right hidden sm:block">
            <p class="text-xs text-gray-400 dark:text-gray-500">Cicilan/Bulan</p>
            <p class="font-bold text-primary-600 dark:text-primary-400">Rp {{ number_format($item->cicilan_per_bulan,0,',','.') }}</p>
          </div>
          <a href="{{ route('pengajuan.show', $item) }}" class="inline-flex items-center gap-1.5 text-sm text-primary-600 dark:text-primary-400 border border-primary-200 dark:border-primary-800 hover:bg-primary-50 dark:hover:bg-primary-900/20 px-4 py-2 rounded-xl transition-all">
            <i class="fas fa-eye text-xs"></i> Detail
          </a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  <div class="mt-6">{{ $pengajuan->links() }}</div>
  @endif
</div>
</div>
@endsection
