@extends('layouts.admin')
@section('title','Data Pengajuan')
@section('page-title','Data Pengajuan')
@section('page-subtitle','Kelola semua pengajuan KPR nasabah')
@section('content')

<!-- Filter & Search -->
<div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm mb-5">
  <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <div class="lg:col-span-2">
      <div class="relative">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode, NIK, email..." class="w-full pl-9 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
      </div>
    </div>
    <div>
      <select name="status" class="w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
        <option value="">Semua Status</option>
        @foreach($statusOptions as $s)
        <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
    </div>
    <div><input type="date" name="dari" value="{{ request('dari') }}" class="w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none"></div>
    <div class="flex gap-2">
      <input type="date" name="sampai" value="{{ request('sampai') }}" class="flex-1 py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
      <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2.5 rounded-xl transition-all text-sm"><i class="fas fa-search"></i></button>
      @if(request()->hasAny(['search','status','dari','sampai']))
      <a href="{{ route('admin.pengajuan.index') }}" class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-3 py-2.5 rounded-xl transition-all text-sm"><i class="fas fa-times"></i></a>
      @endif
    </div>
  </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
  <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
    <h3 class="font-bold text-gray-900 dark:text-white">{{ $pengajuan->total() }} Pengajuan Ditemukan</h3>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Kode</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Nasabah</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase hidden md:table-cell">Harga Rumah</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase hidden lg:table-cell">Tenor</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase hidden lg:table-cell">Cicilan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        @forelse($pengajuan as $p)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
          <td class="px-4 py-3 font-mono text-xs font-semibold text-primary-600 dark:text-primary-400">{{ $p->kode_pengajuan }}</td>
          <td class="px-4 py-3">
            <div class="font-medium text-gray-900 dark:text-white">{{ $p->nama }}</div>
            <div class="text-xs text-gray-400">{{ $p->email }}</div>
            <div class="text-xs text-gray-400">{{ $p->created_at->locale('id')->isoFormat('D MMM Y') }}</div>
          </td>
          <td class="px-4 py-3 text-gray-600 dark:text-gray-400 hidden md:table-cell">Rp {{ number_format($p->harga_rumah,0,',','.') }}</td>
          <td class="px-4 py-3 text-gray-600 dark:text-gray-400 hidden lg:table-cell">{{ $p->tenor }} Thn</td>
          <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white hidden lg:table-cell">Rp {{ number_format($p->cicilan_per_bulan,0,',','.') }}</td>
          <td class="px-4 py-3"><x-status-badge :status="$p->status"/></td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-2">
              <a href="{{ route('admin.pengajuan.show',$p) }}" class="inline-flex items-center gap-1 text-xs bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 hover:bg-primary-100 px-2.5 py-1.5 rounded-lg transition-colors font-medium">
                <i class="fas fa-eye"></i> Detail
              </a>
              <button onclick="confirmDelete('{{ route('admin.pengajuan.destroy',$p) }}')" class="inline-flex items-center gap-1 text-xs bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition-colors font-medium">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="px-4 py-12 text-center text-gray-400 dark:text-gray-500"><i class="fas fa-inbox text-3xl mb-3 block"></i>Tidak ada data pengajuan</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-700">{{ $pengajuan->links() }}</div>
</div>

<form id="deleteForm" method="POST" class="hidden">@csrf @method('DELETE')</form>
@endsection
@push('scripts')
<script>
function confirmDelete(url){
  Swal.fire({title:'Hapus Pengajuan?',text:'Data yang dihapus tidak dapat dikembalikan.',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonText:'Batal',confirmButtonText:'Ya, Hapus'}).then(r=>{
    if(r.isConfirmed){const f=document.getElementById('deleteForm');f.action=url;f.submit();}
  });
}
</script>
@endpush
