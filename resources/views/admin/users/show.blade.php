@extends('layouts.admin')
@section('title','Detail User')
@section('page-title','Detail User')
@section('content')
<div class="max-w-4xl mx-auto">
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.users.index') }}" class="p-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 hover:text-primary-600 shadow-sm"><i class="fas fa-arrow-left"></i></a>
    <h2 class="font-bold text-gray-900 dark:text-white text-lg">{{ $user->name }}</h2>
  </div>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div>
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm text-center">
        <div class="w-20 h-20 bg-primary-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold mx-auto mb-3">{{ substr($user->name,0,1) }}</div>
        <h3 class="font-bold text-gray-900 dark:text-white">{{ $user->name }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $user->role==='admin'?'bg-purple-100 text-purple-700':'bg-gray-100 text-gray-600' }}">{{ ucfirst($user->role) }}</span>
        <div class="mt-4 text-sm text-gray-500 dark:text-gray-400 space-y-1">
          @if($user->phone)<p><i class="fas fa-phone text-xs mr-1"></i>{{ $user->phone }}</p>@endif
          <p><i class="fas fa-calendar text-xs mr-1"></i>Bergabung {{ $user->created_at->locale('id')->isoFormat('D MMMM Y') }}</p>
        </div>
        <a href="{{ route('admin.users.edit',$user) }}" class="block mt-4 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-all">Edit User</a>
      </div>
    </div>
    <div class="lg:col-span-2">
      <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700"><h3 class="font-bold text-gray-900 dark:text-white">Riwayat Pengajuan KPR</h3></div>
        @forelse($user->pengajuanKpr as $p)
        <div class="px-5 py-3 border-b border-gray-50 dark:border-gray-700 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700/50">
          <div>
            <p class="font-mono text-xs font-semibold text-primary-600 dark:text-primary-400">{{ $p->kode_pengajuan }}</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">Rp {{ number_format($p->harga_rumah,0,',','.') }} – {{ $p->tenor }} thn</p>
            <p class="text-xs text-gray-400">{{ $p->created_at->locale('id')->isoFormat('D MMM Y') }}</p>
          </div>
          <div class="flex items-center gap-2">
            <x-status-badge :status="$p->status"/>
            <a href="{{ route('admin.pengajuan.show',$p) }}" class="text-xs text-primary-600 dark:text-primary-400 hover:underline">Detail</a>
          </div>
        </div>
        @empty
        <div class="px-5 py-8 text-center text-gray-400 dark:text-gray-500 text-sm"><i class="fas fa-file-alt text-2xl mb-2 block"></i>Belum ada pengajuan</div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
