<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KPR Rumahku')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Inter','sans-serif']},colors:{primary:{50:'#eff6ff',100:'#dbeafe',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a'}}}}}</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body{font-family:'Inter',sans-serif}
        .gradient-hero{background:linear-gradient(135deg,#1e3a8a 0%,#1d4ed8 50%,#0ea5e9 100%)}
        .glass{background:rgba(255,255,255,.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.2)}
        .animate-float{animation:float 3s ease-in-out infinite}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
        .input-field{width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:.875rem;transition:all .2s;background:white;outline:none}
        .input-field:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.1)}
        .dark .input-field{background:#1e293b;border-color:#334155;color:#f1f5f9}
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-primary-900 via-primary-800 to-blue-600 dark:from-gray-950 dark:via-gray-900 dark:to-gray-800">

@if(session('success'))
<script>window.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:'Berhasil!',text:'{{ session('success') }}',timer:3000,showConfirmButton:false,toast:true,position:'top-end'}))</script>
@endif
@if(session('error'))
<script>window.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'error',title:'Gagal!',text:'{{ session('error') }}',toast:true,position:'top-end',showConfirmButton:false,timer:4000}))</script>
@endif

<div class="min-h-screen flex flex-col justify-center items-center px-4 py-12">
    <!-- Logo -->
    <a href="{{ route('landing') }}" class="flex items-center space-x-2 mb-8">
        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center animate-float"><i class="fas fa-home text-white"></i></div>
        <span class="text-2xl font-bold text-white">KPR<span class="text-blue-200">Rumahku</span></span>
    </a>

    <!-- Card -->
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">
        @yield('content')
    </div>

    <p class="mt-6 text-white/60 text-sm text-center">&copy; {{ date('Y') }} KPR Rumahku. Semua hak dilindungi.</p>
</div>

<script>
if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark')}
</script>
@stack('scripts')
</body>
</html>
