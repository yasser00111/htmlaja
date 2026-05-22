@extends('layouts.app')
@section('title','Edit Profil')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-10">
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="flex items-center gap-3 mb-6">
    <a href="{{ route('profile.show') }}" class="p-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 hover:text-primary-600 transition-colors"><i class="fas fa-arrow-left"></i></a>
    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Edit Profil</h1>
  </div>

  <!-- Update Profile -->
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm mb-5">
    <h2 class="font-bold text-gray-900 dark:text-white mb-5 flex items-center gap-2"><i class="fas fa-user-edit text-primary-500"></i> Informasi Pribadi</h2>
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf @method('PATCH')

      <!-- Avatar Upload -->
      <div class="flex items-center gap-4">
        <div class="w-16 h-16 rounded-xl bg-primary-600 flex items-center justify-center text-white text-2xl font-bold overflow-hidden">
          @if($user->avatar)<img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover">@else{{ substr($user->name,0,1) }}@endif
        </div>
        <div>
          <label class="cursor-pointer inline-flex items-center gap-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium px-4 py-2 rounded-xl transition-all">
            <i class="fas fa-camera text-sm"></i> Ganti Foto
            <input type="file" name="avatar" class="hidden" accept="image/jpeg,image/png" onchange="previewAvatar(this)">
          </label>
          <p class="text-xs text-gray-400 mt-1">JPG/PNG maks. 1MB</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
          <input type="text" name="name" value="{{ old('name',$user->name) }}" required class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none @error('name') border-red-500 @enderror">
          @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email <span class="text-red-500">*</span></label>
          <input type="email" name="email" value="{{ old('email',$user->email) }}" required class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none @error('email') border-red-500 @enderror">
          @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nomor HP</label>
          <input type="text" name="phone" value="{{ old('phone',$user->phone) }}" placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat</label>
          <textarea name="address" rows="3" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none resize-none">{{ old('address',$user->address) }}</textarea>
        </div>
      </div>
      <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-xl transition-all flex items-center justify-center gap-2 shadow-md">
        <i class="fas fa-save"></i> Simpan Perubahan
      </button>
    </form>
  </div>

  <!-- Change Password -->
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
    <h2 class="font-bold text-gray-900 dark:text-white mb-5 flex items-center gap-2"><i class="fas fa-key text-primary-500"></i> Ganti Password</h2>
    <form action="{{ route('profile.update-password') }}" method="POST" class="space-y-4">
      @csrf @method('PUT')
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password Saat Ini <span class="text-red-500">*</span></label>
        <input type="password" name="current_password" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none @error('current_password') border-red-500 @enderror">
        @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password Baru <span class="text-red-500">*</span></label>
          <input type="password" name="password" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Konfirmasi <span class="text-red-500">*</span></label>
          <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
        </div>
      </div>
      <button type="submit" class="w-full bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 dark:hover:bg-gray-600 text-white font-semibold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
        <i class="fas fa-key"></i> Ganti Password
      </button>
    </form>
  </div>
</div>
</div>
@endsection
@push('scripts')
<script>
function previewAvatar(input){
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{document.querySelector('.w-16.h-16').style.backgroundImage=`url(${e.target.result})`};
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endpush
