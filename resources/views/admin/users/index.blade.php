@extends('layouts.admin')
@section('title','Manajemen User')
@section('page-title','Manajemen User')
@section('page-subtitle','Kelola akun pengguna aplikasi')
@section('content')

<div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm mb-5">
  <form method="GET" class="flex flex-col sm:flex-row gap-3">
    <div class="relative flex-1">
      <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau HP..." class="w-full pl-9 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
    </div>
    <select name="role" class="py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
      <option value="">Semua Role</option>
      <option value="user" {{ request('role')==='user'?'selected':'' }}>User</option>
      <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Admin</option>
    </select>
    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-xl transition-all text-sm font-medium"><i class="fas fa-search mr-1"></i> Cari</button>
    @if(request()->hasAny(['search','role']))<a href="{{ route('admin.users.index') }}" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 px-4 py-2.5 rounded-xl text-sm transition-all"><i class="fas fa-times"></i></a>@endif
  </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
  <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
    <h3 class="font-bold text-gray-900 dark:text-white">{{ $users->total() }} User Terdaftar</h3>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">No. HP</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Pengajuan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Role</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Daftar</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        @forelse($users as $user)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
          <td class="px-4 py-3">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-primary-600 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">{{ substr($user->name,0,1) }}</div>
              <div>
                <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                <p class="text-xs text-gray-400">{{ $user->email }}</p>
              </div>
            </div>
          </td>
          <td class="px-4 py-3 text-gray-600 dark:text-gray-400 hidden md:table-cell">{{ $user->phone ?? '-' }}</td>
          <td class="px-4 py-3 hidden lg:table-cell">
            <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $user->pengajuan_kpr_count }} pengajuan</span>
          </td>
          <td class="px-4 py-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $user->role==='admin'?'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400':'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400' }}">
              {{ ucfirst($user->role) }}
            </span>
          </td>
          <td class="px-4 py-3 text-xs text-gray-400 hidden lg:table-cell">{{ $user->created_at->locale('id')->isoFormat('D MMM Y') }}</td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-2">
              <a href="{{ route('admin.users.show',$user) }}" class="text-xs bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 hover:bg-primary-100 px-2.5 py-1.5 rounded-lg font-medium transition-colors"><i class="fas fa-eye"></i></a>
              <a href="{{ route('admin.users.edit',$user) }}" class="text-xs bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 hover:bg-yellow-100 px-2.5 py-1.5 rounded-lg font-medium transition-colors"><i class="fas fa-edit"></i></a>
              @if($user->id !== auth()->id())
              <button onclick="confirmDeleteUser('{{ route('admin.users.destroy',$user) }}','{{ $user->name }}')" class="text-xs bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 px-2.5 py-1.5 rounded-lg font-medium transition-colors"><i class="fas fa-trash"></i></button>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-4 py-12 text-center text-gray-400 dark:text-gray-500"><i class="fas fa-users text-3xl mb-3 block"></i>Tidak ada user ditemukan</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-700">{{ $users->links() }}</div>
</div>

<form id="deleteUserForm" method="POST" class="hidden">@csrf @method('DELETE')</form>
@endsection
@push('scripts')
<script>
function confirmDeleteUser(url, name){
  Swal.fire({title:`Hapus user "${name}"?`,text:'Semua data user akan dihapus.',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonText:'Batal',confirmButtonText:'Ya, Hapus'}).then(r=>{
    if(r.isConfirmed){const f=document.getElementById('deleteUserForm');f.action=url;f.submit();}
  });
}
</script>
@endpush
