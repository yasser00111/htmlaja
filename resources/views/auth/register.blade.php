@extends('layouts.guest')
@section('title','Daftar')
@section('content')
<div class="p-8">
  <div class="text-center mb-8">
    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Buat Akun Baru</h2>
    <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Daftar gratis dan mulai perjalanan KPR Anda</p>
  </div>

  <form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
      <div class="relative">
        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama sesuai KTP"
          class="w-full pl-10 pr-3 py-3 border {{ $errors->has('name') ? 'border-red-500 bg-red-50' : 'border-gray-300 dark:border-gray-600' }} dark:bg-gray-700 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
      </div>
      @error('name')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
      <div class="relative">
        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
          class="w-full pl-10 pr-3 py-3 border {{ $errors->has('email') ? 'border-red-500 bg-red-50' : 'border-gray-300 dark:border-gray-600' }} dark:bg-gray-700 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
      </div>
      @error('email')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nomor HP</label>
      <div class="relative">
        <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
          class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password <span class="text-red-500">*</span></label>
      <div class="relative">
        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="password" name="password" id="passwordInput" required placeholder="Min. 8 karakter"
          class="w-full pl-10 pr-10 py-3 border {{ $errors->has('password') ? 'border-red-500 bg-red-50' : 'border-gray-300 dark:border-gray-600' }} dark:bg-gray-700 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
        <button type="button" onclick="togglePwd('passwordInput','eyeIcon1')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"><i class="fas fa-eye text-sm" id="eyeIcon1"></i></button>
      </div>
      @error('password')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
      <div class="relative">
        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="password" name="password_confirmation" id="passwordConfirm" required placeholder="Ulangi password"
          class="w-full pl-10 pr-10 py-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
        <button type="button" onclick="togglePwd('passwordConfirm','eyeIcon2')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"><i class="fas fa-eye text-sm" id="eyeIcon2"></i></button>
      </div>
    </div>

    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 mt-2">
      <i class="fas fa-user-plus"></i> Daftar Sekarang
    </button>
  </form>

  <div class="mt-6 text-center">
    <p class="text-sm text-gray-500 dark:text-gray-400">Sudah punya akun?
      <a href="{{ route('login') }}" class="text-primary-600 dark:text-primary-400 font-semibold hover:underline">Masuk di sini</a>
    </p>
  </div>
</div>
@endsection
@push('scripts')
<script>
function togglePwd(id, iconId){
  const i=document.getElementById(id), e=document.getElementById(iconId);
  if(i.type==='password'){i.type='text';e.classList.replace('fa-eye','fa-eye-slash');}
  else{i.type='password';e.classList.replace('fa-eye-slash','fa-eye');}
}
</script>
@endpush
