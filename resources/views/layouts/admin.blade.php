<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - KPR Rumahku Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Inter','sans-serif']},colors:{primary:{50:'#eff6ff',100:'#dbeafe',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a'}}}}}</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body{font-family:'Inter',sans-serif}
        .sidebar{width:260px;min-height:100vh;background:linear-gradient(180deg,#0f172a 0%,#1e3a8a 100%);transition:all .3s}
        .sidebar-link{display:flex;align-items:center;padding:10px 16px;border-radius:10px;margin:2px 8px;color:#94a3b8;font-size:.875rem;font-weight:500;transition:all .2s;text-decoration:none;border-left:3px solid transparent}
        .sidebar-link:hover,.sidebar-link.active{background:rgba(59,130,246,.15);color:#60a5fa;border-left-color:#3b82f6}
        .sidebar-link i{width:20px;margin-right:10px}
        .main-content{flex:1;overflow:auto}
        .card-stat{background:white;border-radius:16px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.1);transition:all .2s}
        .dark .card-stat{background:#1e293b}
        .badge-pending{background:#fef3c7;color:#d97706;padding:3px 10px;border-radius:999px;font-size:.75rem;font-weight:600}
        .badge-diproses{background:#dbeafe;color:#1d4ed8;padding:3px 10px;border-radius:999px;font-size:.75rem;font-weight:600}
        .badge-disetujui{background:#d1fae5;color:#059669;padding:3px 10px;border-radius:999px;font-size:.75rem;font-weight:600}
        .badge-ditolak{background:#fee2e2;color:#dc2626;padding:3px 10px;border-radius:999px;font-size:.75rem;font-weight:600}
        [x-cloak]{display:none!important}
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
<div class="flex h-screen overflow-hidden">


<!-- Sidebar -->
<aside class="sidebar flex-shrink-0 hidden lg:flex flex-col" id="sidebar">
    <div class="p-5 border-b border-white/10">
        <a href="{{ route('landing') }}" class="flex items-center space-x-2">
            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center"><i class="fas fa-home text-white"></i></div>
            <span class="text-white font-bold text-lg">KPR<span class="text-blue-300">Rumahku</span></span>
        </a>
        <div class="mt-3 flex items-center space-x-2 bg-white/10 rounded-xl p-2">
            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center text-white text-sm font-bold">{{ substr(auth()->user()->name,0,1) }}</div>
            <div class="overflow-hidden">
                <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</p>
                <p class="text-blue-300 text-xs">Administrator</p>
            </div>
        </div>
    </div>
    <nav class="flex-1 py-4 overflow-y-auto">
        <p class="text-blue-400/60 text-xs font-semibold uppercase px-5 mb-2">Menu Utama</p>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
        <a href="{{ route('admin.pengajuan.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}"><i class="fas fa-file-alt"></i>Data Pengajuan
            @php $pending = \App\Models\PengajuanKpr::where('status','pending')->count() @endphp
            @if($pending > 0)<span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $pending }}</span>@endif
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i>Manajemen User</a>
        <div class="border-t border-white/10 mx-4 my-3"></div>
        <p class="text-blue-400/60 text-xs font-semibold uppercase px-5 mb-2">Akun</p>
        <a href="{{ route('profile.show') }}" class="sidebar-link"><i class="fas fa-user-cog"></i>Profil Saya</a>
        <a href="{{ route('landing') }}" class="sidebar-link"><i class="fas fa-globe"></i>Lihat Website</a>
        <form action="{{ route('logout') }}" method="POST" class="mt-1">@csrf
            <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:text-red-400"><i class="fas fa-sign-out-alt"></i>Keluar</button>
        </form>
    </nav>
</aside>

<!-- Main Content -->
<div class="main-content flex flex-col">
    <!-- Top Bar -->
    <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 lg:px-6 py-3 flex items-center justify-between sticky top-0 z-40 shadow-sm">
        <div class="flex items-center space-x-3">
            <button onclick="document.getElementById('sidebar').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h1 class="text-base font-semibold text-gray-900 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-gray-500 dark:text-gray-400">@yield('page-subtitle', 'Selamat datang di panel admin')</p>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="toggleDark()" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-moon dark:hidden"></i><i class="fas fa-sun hidden dark:block text-yellow-400"></i>
            </button>
            <span class="text-sm text-gray-500 dark:text-gray-400 hidden sm:block">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-1 p-4 lg:p-6 overflow-auto">
        @if(session('success'))
        <script>window.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:'Berhasil!',text:'{{ session('success') }}',timer:3000,showConfirmButton:false,toast:true,position:'top-end'}))</script>
        @endif
        @if(session('error'))
        <script>window.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'error',title:'Gagal!',text:'{{ session('error') }}',toast:true,position:'top-end',showConfirmButton:false,timer:4000}))</script>
        @endif
        @yield('content')
    </main>
</div>
</div>

<script>
function toggleDark(){document.documentElement.classList.toggle('dark');localStorage.setItem('theme',document.documentElement.classList.contains('dark')?'dark':'light')}
if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark')}
</script>
@stack('scripts')
</body>
</html>
