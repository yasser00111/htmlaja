@extends('layouts.app')
@section('title','Profil Saya')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-10">
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Profil Saya</h1>
    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-all text-sm">
      <i class="fas fa-edit"></i> Edit Profil
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm text-center">
        <div class="w-24 h-24 rounded-2xl flex items-center justify-center mx-auto mb-4 bg-primary-600 text-white text-4xl font-extrabold overflow-hidden">
          @if($user->avatar)
            <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover">
          @else
            {{ substr($user->name,0,1) }}
          @endif
        </div>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $user->email }}</p>
        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $user->isAdmin() ? 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400' : 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' }}">
          {{ $user->isAdmin() ? 'Administrator' : 'Nasabah' }}
        </span>
        <div class="mt-5 space-y-2 text-sm text-gray-600 dark:text-gray-400 text-left">
          @if($user->phone)<div class="flex items-center gap-2"><i class="fas fa-phone w-4 text-primary-500"></i><span>{{ $user->phone }}</span></div>@endif
          @if($user->address)<div class="flex items-start gap-2"><i class="fas fa-map-marker-alt w-4 text-primary-500 mt-0.5"></i><span>{{ $user->address }}</span></div>@endif
          <div class="flex items-center gap-2"><i class="fas fa-calendar w-4 text-primary-500"></i><span>Bergabung {{ $user->created_at->locale('id')->isoFormat('D MMMM Y') }}</span></div>
        </div>
      </div>
    </div>

    <!-- Stats + Pengajuan -->
    <div class="lg:col-span-2 space-y-5">
      <div class="grid grid-cols-2 gap-4">
        <x-stat-card title="Total Pengajuan" :value="$pengajuan->count()" icon="fas fa-file-alt" color="blue"/>
        <x-stat-card title="Disetujui" :value="$pengajuan->where('status','disetujui')->count()" icon="fas fa-check-circle" color="green"/>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
          <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2"><i class="fas fa-history text-primary-500"></i> Riwayat Pengajuan</h3>
          <a href="{{ route('pengajuan.index') }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">Lihat Semua</a>
        </div>
        @forelse($pengajuan as $p)
        <a href="{{ route('pengajuan.show',$p) }}" class="flex items-center justify-between px-5 py-3 border-b border-gray-50 dark:border-gray-700 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
          <div>
            <p class="font-mono text-xs font-semibold text-primary-600 dark:text-primary-400">{{ $p->kode_pengajuan }}</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">Rp {{ number_format($p->harga_rumah,0,',','.') }}</p>
            <p class="text-xs text-gray-400">{{ $p->created_at->locale('id')->isoFormat('D MMM Y') }}</p>
          </div>
          <x-status-badge :status="$p->status"/>
        </a>
        @empty
        <div class="px-5 py-8 text-center text-sm text-gray-400 dark:text-gray-500">
          <i class="fas fa-inbox text-2xl mb-2 block"></i>Belum ada pengajuan
        </div>
        @endforelse
      </div>
    </div>
  </div>
</div>
</div>
@endsection
