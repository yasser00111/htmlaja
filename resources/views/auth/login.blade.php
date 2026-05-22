@extends('layouts.guest')
@section('title','Masuk')
@section('content')
<div class="p-8">
  <div class="text-center mb-8">
    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Selamat Datang Kembali!</h2>
    <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Masuk untuk melanjutkan ke akun Anda</p>
  </div>

  <form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email</label>
      <div class="relative">
        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
          class="w-full pl-10 pr-3 py-3 border {{ $errors->has('email') ? 'border-red-500 bg-red-50' : 'border-gray-300 dark:border-gray-600' }} dark:bg-gray-700 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
      </div>
      @error('email')<p class="mt-1 text-xs text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
      <div class="relative">
        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="password" name="password" id="passwordInput" required placeholder="Masukkan password"
          class="w-full pl-10 pr-10 py-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
          <i class="fas fa-eye text-sm" id="eyeIcon"></i>
        </button>
      </div>
      @error('password')<p class="mt-1 text-xs text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center justify-between">
      <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
        <span class="text-sm text-gray-600 dark:text-gray-400">Ingat saya</span>
      </label>
    </div>

    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
      <i class="fas fa-sign-in-alt"></i> Masuk
    </button>
  </form>

  <div class="mt-6 text-center">
    <p class="text-sm text-gray-500 dark:text-gray-400">Belum punya akun?
      <a href="{{ route('register') }}" class="text-primary-600 dark:text-primary-400 font-semibold hover:underline">Daftar sekarang</a>
    </p>
  </div>

  <!-- Demo Credentials -->
  <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-800">
    <p class="text-xs font-semibold text-blue-700 dark:text-blue-400 mb-2"><i class="fas fa-info-circle mr-1"></i>Akun Demo:</p>
    <div class="grid grid-cols-2 gap-2 text-xs text-blue-600 dark:text-blue-400">
      <div>
        <p class="font-medium">Admin:</p>
        <p>admin@rumahku.id</p>
        <p>admin123</p>
      </div>
      <div>
        <p class="font-medium">User:</p>
        <p>user@rumahku.id</p>
        <p>user123</p>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
function togglePassword(){
  const i=document.getElementById('passwordInput');
  const e=document.getElementById('eyeIcon');
  if(i.type==='password'){i.type='text';e.classList.replace('fa-eye','fa-eye-slash');}
  else{i.type='password';e.classList.replace('fa-eye-slash','fa-eye');}
}
</script>
@endpush
