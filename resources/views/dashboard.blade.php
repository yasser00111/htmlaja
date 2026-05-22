@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-10">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

  <!-- Welcome -->
  <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl p-6 text-white mb-6 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-48 h-48 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 blur-2xl"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <p class="text-primary-200 text-sm">Selamat datang kembali,</p>
        <h1 class="text-2xl font-extrabold mt-0.5">{{ auth()->user()->name }}!</h1>
        <p class="text-primary-200 text-sm mt-1">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
      </div>
      <div class="flex gap-3">
        <a href="{{ route('simulasi.index') }}" class="flex items-center gap-2 bg-white/15 hover:bg-white/25 border border-white/20 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
          <i class="fas fa-calculator"></i> Simulasi
        </a>
        <a href="{{ route('pengajuan.create') }}" class="flex items-center gap-2 bg-white text-primary-700 hover:bg-primary-50 text-sm font-semibold px-4 py-2.5 rounded-xl transition-all shadow-md">
          <i class="fas fa-plus"></i> Ajukan KPR
        </a>
      </div>
    </div>
  </div>

  <!-- Stats -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-stat-card title="Total Pengajuan" :value="$stats['total']" icon="fas fa-file-alt" color="blue"/>
    <x-stat-card title="Pending" :value="$stats['pending']" icon="fas fa-clock" color="yellow"/>
    <x-stat-card title="Disetujui" :value="$stats['disetujui']" icon="fas fa-check-circle" color="green"/>
    <x-stat-card title="Ditolak" :value="$stats['ditolak']" icon="fas fa-times-circle" color="red"/>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Pengajuan -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
        <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2"><i class="fas fa-history text-primary-500"></i> Pengajuan Terbaru</h3>
        <a href="{{ route('pengajuan.index') }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">Lihat Semua</a>
      </div>
      @forelse($pengajuanTerbaru as $p)
      <a href="{{ route('pengajuan.show',$p) }}" class="flex items-center justify-between px-5 py-3 border-b border-gray-50 dark:border-gray-700 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
        <div>
          <p class="font-mono text-xs font-semibold text-primary-600 dark:text-primary-400">{{ $p->kode_pengajuan }}</p>
          <p class="text-sm text-gray-700 dark:text-gray-300">Rp {{ number_format($p->harga_rumah,0,',','.') }}</p>
          <p class="text-xs text-gray-400">{{ $p->created_at->diffForHumans() }}</p>
        </div>
        <div class="text-right">
          <x-status-badge :status="$p->status"/>
          <p class="text-xs font-semibold text-primary-600 dark:text-primary-400 mt-1">Rp {{ number_format($p->cicilan_per_bulan,0,',','.') }}/bln</p>
        </div>
      </a>
      @empty
      <div class="px-5 py-8 text-center text-gray-400 dark:text-gray-500 text-sm">
        <i class="fas fa-file-alt text-3xl mb-3 block text-gray-300 dark:text-gray-600"></i>
        Belum ada pengajuan
        <div class="mt-3"><a href="{{ route('pengajuan.create') }}" class="text-primary-600 dark:text-primary-400 hover:underline font-medium">Ajukan sekarang</a></div>
      </div>
      @endforelse
    </div>

    <!-- Quick Actions + Simulasi -->
    <div class="space-y-4">
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2"><i class="fas fa-bolt text-yellow-500"></i> Akses Cepat</h3>
        <div class="space-y-2">
          @foreach([
            ['icon'=>'fas fa-calculator','label'=>'Simulasi KPR','sub'=>'Hitung estimasi cicilan','url'=>route('simulasi.index'),'color'=>'blue'],
            ['icon'=>'fas fa-file-signature','label'=>'Ajukan KPR','sub'=>'Isi formulir pengajuan','url'=>route('pengajuan.create'),'color'=>'green'],
            ['icon'=>'fas fa-list','label'=>'Pengajuan Saya','sub'=>'Pantau status','url'=>route('pengajuan.index'),'color'=>'purple'],
            ['icon'=>'fas fa-user-cog','label'=>'Edit Profil','sub'=>'Perbarui data diri','url'=>route('profile.edit'),'color'=>'indigo'],
          ] as $action)
          <a href="{{ $action['url'] }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
            <div class="w-9 h-9 bg-{{ $action['color'] }}-100 dark:bg-{{ $action['color'] }}-900/30 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
              <i class="{{ $action['icon'] }} text-{{ $action['color'] }}-600 dark:text-{{ $action['color'] }}-400 text-sm"></i>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $action['label'] }}</p>
              <p class="text-xs text-gray-400">{{ $action['sub'] }}</p>
            </div>
            <i class="fas fa-chevron-right text-xs text-gray-300 ml-auto group-hover:text-primary-400 transition-colors"></i>
          </a>
          @endforeach
        </div>
      </div>

      @if($simulasiTerbaru->isNotEmpty())
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
        <h3 class="font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2"><i class="fas fa-calculator text-primary-500"></i> Simulasi Terakhir</h3>
        @foreach($simulasiTerbaru as $s)
        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-3 mb-2 last:mb-0">
          <p class="text-xs text-gray-500 dark:text-gray-400">Rp {{ number_format($s->harga_rumah,0,',','.') }} – {{ $s->tenor }} thn</p>
          <p class="font-bold text-primary-600 dark:text-primary-400 text-sm">Rp {{ number_format($s->cicilan_per_bulan,0,',','.') }}/bln</p>
          <p class="text-xs text-gray-400">{{ $s->created_at->diffForHumans() }}</p>
        </div>
        @endforeach
      </div>
      @endif
    </div>
  </div>
</div>
</div>
@endsection
