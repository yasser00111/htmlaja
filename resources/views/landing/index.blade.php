@extends('layouts.app')
@section('title', 'Beranda')
@section('content')

<!-- Hero Section -->
<section class="gradient-hero relative overflow-hidden min-h-screen flex items-center">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-blue-700/10 rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-white">
                <div class="inline-flex items-center gap-2 bg-white/15 text-white text-sm font-medium px-4 py-2 rounded-full mb-6 border border-white/20">
                    <i class="fas fa-star text-yellow-300 text-xs"></i> Dipercaya 50.000+ Nasabah
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    Wujudkan <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-orange-300">Rumah Impian</span> Anda Bersama Kami
                </h1>
                <p class="text-lg text-blue-100 mb-8 leading-relaxed">Proses KPR mudah, cepat, dan transparan. Bunga kompetitif mulai dari <strong class="text-white">5.5%/tahun</strong>. Tenor hingga 30 tahun.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('simulasi.index') }}" class="inline-flex items-center justify-center gap-2 bg-white text-primary-700 hover:bg-blue-50 font-semibold px-7 py-3.5 rounded-2xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <i class="fas fa-calculator"></i> Simulasi Gratis
                    </a>
                    <a href="{{ route('pengajuan.create') }}" class="inline-flex items-center justify-center gap-2 bg-white/15 hover:bg-white/25 text-white border border-white/30 font-semibold px-7 py-3.5 rounded-2xl transition-all backdrop-blur-sm">
                        <i class="fas fa-file-signature"></i> Ajukan KPR
                    </a>
                </div>
                <div class="grid grid-cols-3 gap-4 mt-10">
                    @foreach($stats as $stat)
                    <div class="text-center">
                        <p class="text-2xl font-extrabold text-white">{{ $stat['value'] }}</p>
                        <p class="text-blue-200 text-xs mt-1">{{ $stat['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            <!-- Quick Sim Card -->
            <div class="hidden lg:block">
                <div class="glass rounded-3xl p-8 shadow-2xl">
                    <h3 class="text-white font-bold text-xl mb-6 flex items-center gap-2"><i class="fas fa-calculator text-yellow-300"></i> Simulasi Cepat</h3>
                    <form id="quickSimForm" class="space-y-4">
                        <div>
                            <label class="text-blue-200 text-sm font-medium block mb-1.5">Harga Rumah (Rp)</label>
                            <input type="number" id="q_harga" placeholder="500000000" class="w-full bg-white/10 border border-white/20 text-white placeholder-blue-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-white/50 focus:bg-white/20 transition-all">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-blue-200 text-sm font-medium block mb-1.5">DP (%)</label>
                                <input type="number" id="q_dp_pct" value="20" min="10" max="90" class="w-full bg-white/10 border border-white/20 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-white/50 transition-all">
                            </div>
                            <div>
                                <label class="text-blue-200 text-sm font-medium block mb-1.5">Tenor (thn)</label>
                                <select id="q_tenor" class="w-full bg-white/10 border border-white/20 text-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-white/50 transition-all">
                                    <option value="10">10</option><option value="15" selected>15</option><option value="20">20</option><option value="25">25</option><option value="30">30</option>
                                </select>
                            </div>
                        </div>
                        <div id="q_result" class="hidden bg-white/10 rounded-2xl p-4 border border-white/20">
                            <p class="text-blue-200 text-xs mb-1">Estimasi Cicilan/Bulan</p>
                            <p class="text-white text-3xl font-extrabold" id="q_cicilan">-</p>
                            <p class="text-blue-200 text-xs mt-2" id="q_info"></p>
                        </div>
                        <a href="{{ route('simulasi.index') }}" class="block text-center bg-white text-primary-700 hover:bg-blue-50 font-semibold py-3 rounded-xl transition-all text-sm">Simulasi Lengkap &rarr;</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-primary-600 dark:text-primary-400 font-semibold text-sm uppercase tracking-wider">Keunggulan Kami</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-2">Mengapa Memilih KPR Rumahku?</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-3 max-w-2xl mx-auto">Kami hadir dengan solusi terbaik untuk membantu Anda memiliki rumah impian.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['icon'=>'fas fa-percentage','color'=>'blue','title'=>'Bunga Kompetitif','desc'=>'Suku bunga mulai 5.5%/tahun, salah satu yang terendah dengan tenor fleksibel hingga 30 tahun.'],
                ['icon'=>'fas fa-bolt','color'=>'yellow','title'=>'Proses Cepat','desc'=>'Persetujuan dalam 7-14 hari kerja setelah dokumen lengkap. Tanpa birokrasi berbelit.'],
                ['icon'=>'fas fa-shield-alt','color'=>'green','title'=>'Aman & Terpercaya','desc'=>'Diawasi OJK, dana nasabah terjamin, dan proses transparan dari awal hingga akad kredit.'],
                ['icon'=>'fas fa-mobile-alt','color'=>'purple','title'=>'Pantau Online','desc'=>'Pantau status pengajuan kapan saja lewat dashboard. Notifikasi real-time via email.'],
                ['icon'=>'fas fa-headset','color'=>'red','title'=>'CS Responsif','desc'=>'Tim customer service siap membantu Senin-Jumat pukul 08.00-17.00 WIB.'],
                ['icon'=>'fas fa-file-contract','color'=>'indigo','title'=>'Tanpa DP Rendah','desc'=>'Minimum DP hanya 10% untuk rumah pertama. Program subsidi pemerintah tersedia.'],
            ] as $f)
            <div class="group p-6 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary-200 dark:hover:border-primary-800 hover:shadow-lg transition-all">
                <div class="w-12 h-12 bg-{{ $f['color'] }}-100 dark:bg-{{ $f['color'] }}-900/30 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="{{ $f['icon'] }} text-{{ $f['color'] }}-600 dark:text-{{ $f['color'] }}-400"></i>
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-2">{{ $f['title'] }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Steps -->
<section class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-primary-600 dark:text-primary-400 font-semibold text-sm uppercase tracking-wider">Cara Kerja</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-2">3 Langkah Mudah Dapatkan KPR</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['num'=>'01','icon'=>'fas fa-calculator','title'=>'Simulasi KPR','desc'=>'Masukkan harga rumah, DP, tenor, dan penghasilan untuk mengetahui estimasi cicilan bulanan Anda.'],
                ['num'=>'02','icon'=>'fas fa-upload','title'=>'Ajukan & Upload Dokumen','desc'=>'Isi formulir pengajuan dan upload dokumen KTP serta slip gaji. Proses 100% online.'],
                ['num'=>'03','icon'=>'fas fa-key','title'=>'Akad & Serah Terima','desc'=>'Setelah disetujui, lakukan penandatanganan akad kredit dan rumah siap menjadi milik Anda.'],
            ] as $s)
            <div class="relative text-center">
                <div class="inline-flex w-16 h-16 bg-primary-600 text-white rounded-2xl items-center justify-center text-2xl font-extrabold mb-4 shadow-lg shadow-primary-200 dark:shadow-primary-900">{{ $s['num'] }}</div>
                <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="{{ $s['icon'] }} text-primary-600 dark:text-primary-400 text-lg"></i>
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white text-lg mb-3">{{ $s['title'] }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed max-w-xs mx-auto">{{ $s['desc'] }}</p>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('pengajuan.create') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold px-8 py-4 rounded-2xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                <i class="fas fa-rocket"></i> Mulai Ajukan KPR Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Testimoni -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-primary-600 dark:text-primary-400 font-semibold text-sm uppercase tracking-wider">Testimoni</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-2">Apa Kata Nasabah Kami?</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($testimoni as $t)
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-1 mb-4">
                    @for($i=1;$i<=5;$i++)<i class="fas fa-star text-xs {{ $i <= $t['rating'] ? 'text-yellow-400' : 'text-gray-300' }}"></i>@endfor
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed mb-5 italic">"{{ $t['pesan'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center text-white text-sm font-bold">{{ $t['avatar'] }}</div>
                    <div>
                        <p class="font-semibold text-sm text-gray-900 dark:text-white">{{ $t['nama'] }}</p>
                        <p class="text-xs text-gray-400">{{ $t['kota'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="faq" class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-primary-600 dark:text-primary-400 font-semibold text-sm uppercase tracking-wider">FAQ</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-2">Pertanyaan Umum</h2>
        </div>
        <div class="space-y-3" id="faqContainer">
            @foreach($faqs as $i => $faq)
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                <button onclick="toggleFaq({{ $i }})" class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                    <span class="font-semibold text-gray-900 dark:text-white text-sm">{{ $faq['pertanyaan'] }}</span>
                    <i id="faq-icon-{{ $i }}" class="fas fa-plus text-primary-600 dark:text-primary-400 text-sm ml-4 flex-shrink-0 transition-transform"></i>
                </button>
                <div id="faq-body-{{ $i }}" class="hidden px-6 pb-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $faq['jawaban'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 gradient-hero relative overflow-hidden">
    <div class="absolute inset-0"><div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div></div>
    <div class="max-w-3xl mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4">Siap Mewujudkan Rumah Impian Anda?</h2>
        <p class="text-blue-200 mb-8 text-lg">Daftar sekarang dan mulai perjalanan menuju rumah impian bersama ribuan nasabah kami.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 bg-white text-primary-700 hover:bg-blue-50 font-bold px-8 py-4 rounded-2xl transition-all shadow-lg">
                <i class="fas fa-user-plus"></i> Daftar Gratis Sekarang
            </a>
            <a href="{{ route('simulasi.index') }}" class="inline-flex items-center justify-center gap-2 bg-white/15 hover:bg-white/25 text-white border border-white/30 font-bold px-8 py-4 rounded-2xl transition-all">
                <i class="fas fa-calculator"></i> Coba Simulasi Dulu
            </a>
        </div>
    </div>
</section>

@endsection
@push('scripts')
<script>
function formatRp(n){return'Rp '+new Intl.NumberFormat('id-ID').format(Math.round(n))}
function quickSim(){
    const h=parseFloat(document.getElementById('q_harga').value)||0;
    const dpPct=parseFloat(document.getElementById('q_dp_pct').value)||20;
    const t=parseInt(document.getElementById('q_tenor').value)||15;
    if(h<50000000){document.getElementById('q_result').classList.add('hidden');return;}
    const dp=h*dpPct/100,pokok=h-dp,b=7.5/12/100,n=t*12;
    const cicilan=b>0?pokok*(b*Math.pow(1+b,n))/(Math.pow(1+b,n)-1):pokok/n;
    document.getElementById('q_cicilan').textContent=formatRp(cicilan);
    document.getElementById('q_info').textContent=`DP: ${formatRp(dp)} | Pinjaman: ${formatRp(pokok)}`;
    document.getElementById('q_result').classList.remove('hidden');
}
['q_harga','q_dp_pct','q_tenor'].forEach(id=>document.getElementById(id)?.addEventListener('input',quickSim));
quickSim();

function toggleFaq(i){
    const body=document.getElementById('faq-body-'+i);
    const icon=document.getElementById('faq-icon-'+i);
    const isOpen=!body.classList.contains('hidden');
    document.querySelectorAll('[id^="faq-body-"]').forEach(el=>el.classList.add('hidden'));
    document.querySelectorAll('[id^="faq-icon-"]').forEach(el=>el.classList.replace('fa-minus','fa-plus'));
    if(!isOpen){body.classList.remove('hidden');icon.classList.replace('fa-plus','fa-minus');}
}
</script>
@endpush
