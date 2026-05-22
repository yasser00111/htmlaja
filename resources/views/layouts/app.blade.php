<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KPR Rumahku') - KPR Rumahku</title>
    <meta name="description" content="@yield('description', 'Wujudkan rumah impian Anda dengan KPR terpercaya')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' },
                        gold: { 400:'#fbbf24',500:'#f59e0b',600:'#d97706' }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); }
        .glass-dark { background: rgba(15,23,42,0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
        .gradient-hero { background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #0ea5e9 100%); }
        .gradient-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-gold { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .animate-float { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        .nav-link { transition: all .2s; }
        .nav-link:hover { color: #60a5fa; }
        [x-cloak] { display: none !important; }
        .sidebar-link { transition: all .2s; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(59,130,246,0.15); color: #60a5fa; border-left: 3px solid #3b82f6; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">


<!-- Navbar -->
<nav class="bg-white dark:bg-gray-900 shadow-sm border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('landing') }}" class="flex items-center space-x-2">
                <div class="w-9 h-9 gradient-hero rounded-xl flex items-center justify-center">
                    <i class="fas fa-home text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-primary-700 dark:text-primary-400">KPR<span class="text-gray-900 dark:text-white">Rumahku</span></span>
            </a>
            <div class="hidden md:flex items-center space-x-1">
                <a href="{{ route('landing') }}" class="nav-link px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300">Beranda</a>
                <a href="{{ route('simulasi.index') }}" class="nav-link px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300">Simulasi KPR</a>
                @auth
                <a href="{{ route('pengajuan.index') }}" class="nav-link px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300">Pengajuan Saya</a>
                @endauth
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="toggleDark()" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    <i class="fas fa-moon dark:hidden"></i><i class="fas fa-sun hidden dark:block text-yellow-400"></i>
                </button>
                @auth
                <div class="relative" id="userDropdown">
                    <button onclick="document.getElementById('userMenu').classList.toggle('hidden')" class="flex items-center space-x-2 bg-gray-100 dark:bg-gray-800 rounded-xl px-3 py-2 text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                        <div class="w-7 h-7 bg-primary-600 rounded-full flex items-center justify-center text-white text-xs font-bold">{{ substr(auth()->user()->name,0,1) }}</div>
                        <span class="hidden sm:block text-gray-700 dark:text-gray-300">{{ Str::limit(auth()->user()->name, 15) }}</span>
                        <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                    </button>
                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden z-50">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700"><i class="fas fa-tachometer-alt w-4 mr-2 text-primary-500"></i>Dashboard</a>
                        <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700"><i class="fas fa-user w-4 mr-2 text-primary-500"></i>Profil Saya</a>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm text-purple-600 dark:text-purple-400 hover:bg-gray-50 dark:hover:bg-gray-700"><i class="fas fa-shield-alt w-4 mr-2"></i>Admin Panel</a>
                        @endif
                        <div class="border-t border-gray-200 dark:border-gray-700"></div>
                        <form action="{{ route('logout') }}" method="POST">@csrf
                            <button type="submit" class="flex items-center w-full px-4 py-3 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20"><i class="fas fa-sign-out-alt w-4 mr-2"></i>Keluar</button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-primary-600 dark:text-primary-400 hover:underline">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
<script>window.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:'Berhasil!',text:'{{ session('success') }}',timer:3000,showConfirmButton:false,toast:true,position:'top-end'}))</script>
@endif
@if(session('error'))
<script>window.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'error',title:'Gagal!',text:'{{ session('error') }}',toast:true,position:'top-end',showConfirmButton:false,timer:4000}))</script>
@endif

<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-gray-900 dark:bg-gray-950 text-white pt-16 pb-8 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
            <div class="md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 gradient-hero rounded-xl flex items-center justify-center"><i class="fas fa-home text-white"></i></div>
                    <span class="text-2xl font-bold">KPR<span class="text-primary-400">Rumahku</span></span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">Platform KPR terpercaya untuk mewujudkan rumah impian Anda. Proses mudah, bunga kompetitif, dan layanan profesional.</p>
                <div class="flex space-x-3">
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors"><i class="fab fa-facebook-f text-sm"></i></a>
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors"><i class="fab fa-instagram text-sm"></i></a>
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors"><i class="fab fa-twitter text-sm"></i></a>
                </div>
            </div>
            <div>
                <h4 class="font-semibold mb-4 text-white">Layanan</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="{{ route('simulasi.index') }}" class="hover:text-primary-400 transition-colors">Simulasi KPR</a></li>
                    <li><a href="{{ route('pengajuan.create') }}" class="hover:text-primary-400 transition-colors">Ajukan KPR</a></li>
                    <li><a href="#" class="hover:text-primary-400 transition-colors">Cek Status</a></li>
                    <li><a href="#faq" class="hover:text-primary-400 transition-colors">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4 text-white">Kontak</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li class="flex items-center space-x-2"><i class="fas fa-phone w-4 text-primary-400"></i><span>0800-1234-5678</span></li>
                    <li class="flex items-center space-x-2"><i class="fas fa-envelope w-4 text-primary-400"></i><span>cs@rumahku.id</span></li>
                    <li class="flex items-center space-x-2"><i class="fas fa-clock w-4 text-primary-400"></i><span>Senin-Jumat 08.00-17.00</span></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-6 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} KPR Rumahku. Hak cipta dilindungi.</p>
            <p class="mt-2 sm:mt-0">Dibuat dengan <i class="fas fa-heart text-red-500 mx-1"></i> menggunakan Laravel 11</p>
        </div>
    </div>
</footer>

<script>
function toggleDark(){document.documentElement.classList.toggle('dark');localStorage.setItem('theme',document.documentElement.classList.contains('dark')?'dark':'light')}
if(localStorage.getItem('theme')==='dark'||(!localStorage.getItem('theme')&&window.matchMedia('(prefers-color-scheme:dark)').matches)){document.documentElement.classList.add('dark')}
document.addEventListener('click',function(e){const dd=document.getElementById('userDropdown');const menu=document.getElementById('userMenu');if(dd&&menu&&!dd.contains(e.target)){menu.classList.add('hidden')}});
</script>
@stack('scripts')
</body>
</html>
