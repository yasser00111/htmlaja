@extends('layouts.app')
@section('title','Simulasi KPR')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

  <!-- Header -->
  <div class="text-center mb-10">
    <span class="inline-flex items-center gap-2 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 text-sm font-semibold px-4 py-1.5 rounded-full mb-3">
      <i class="fas fa-calculator"></i> Simulasi KPR
    </span>
    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white">Hitung Cicilan KPR Anda</h1>
    <p class="text-gray-500 dark:text-gray-400 mt-2 max-w-xl mx-auto">Masukkan data di bawah untuk mengetahui estimasi cicilan bulanan secara real-time.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
    <!-- Form -->
    <div class="lg:col-span-2">
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
          <i class="fas fa-sliders-h text-primary-500"></i> Parameter KPR
        </h2>
        <form action="{{ route('simulasi.hitung') }}" method="POST" class="space-y-5" id="simForm">
          @csrf
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Harga Rumah <span class="text-red-500">*</span></label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
              <input type="number" name="harga_rumah" id="harga_rumah" value="{{ old('harga_rumah',500000000) }}" min="50000000" step="1000000" required
                class="w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all @error('harga_rumah') border-red-500 @enderror">
            </div>
            @error('harga_rumah')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
              Uang Muka (DP) <span class="text-red-500">*</span>
              <span class="ml-2 text-xs text-primary-600 dark:text-primary-400 font-semibold" id="dp_persen_label">20%</span>
            </label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
              <input type="number" name="dp" id="dp" value="{{ old('dp',100000000) }}" min="0" step="1000000" required
                class="w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
            </div>
            <input type="range" id="dp_range" min="10" max="90" value="20" class="w-full mt-2 accent-primary-600">
            <div class="flex justify-between text-xs text-gray-400 mt-1"><span>10%</span><span>90%</span></div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Tenor <span class="text-red-500">*</span></label>
              <select name="tenor" id="tenor" required class="w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                @foreach([5,10,15,20,25,30] as $t)
                <option value="{{ $t }}" {{ old('tenor',15)==$t?'selected':'' }}>{{ $t }} Tahun</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Bunga/Tahun <span class="text-red-500">*</span></label>
              <div class="relative">
                <input type="number" name="bunga" id="bunga" value="{{ old('bunga',7.5) }}" min="1" max="30" step="0.1" required
                  class="w-full pl-3 pr-7 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">%</span>
              </div>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Penghasilan Bulanan <span class="text-xs text-gray-400">(opsional)</span></label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
              <input type="number" name="penghasilan" id="penghasilan" value="{{ old('penghasilan') }}" min="0" step="100000"
                class="w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all"
                placeholder="Untuk cek kelayakan">
            </div>
          </div>

          <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-xl transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
            <i class="fas fa-calculator"></i> Hitung & Simpan Simulasi
          </button>
        </form>
      </div>
    </div>

    <!-- Live Result -->
    <div class="lg:col-span-3 space-y-5">
      <div class="bg-gradient-to-br from-primary-700 to-primary-900 rounded-2xl p-6 text-white shadow-xl">
        <p class="text-primary-200 text-sm font-medium mb-1">Estimasi Cicilan per Bulan</p>
        <p class="text-4xl md:text-5xl font-extrabold" id="res_cicilan">Rp 0</p>
        <div class="grid grid-cols-2 gap-4 mt-5">
          <div class="bg-white/10 rounded-xl p-3 border border-white/20">
            <p class="text-primary-200 text-xs">Pokok Pinjaman</p>
            <p class="text-white font-bold text-lg mt-0.5" id="res_pokok">Rp 0</p>
          </div>
          <div class="bg-white/10 rounded-xl p-3 border border-white/20">
            <p class="text-primary-200 text-xs">Total Bunga</p>
            <p class="text-white font-bold text-lg mt-0.5" id="res_bunga">Rp 0</p>
          </div>
          <div class="bg-white/10 rounded-xl p-3 border border-white/20">
            <p class="text-primary-200 text-xs">Total Pembayaran</p>
            <p class="text-white font-bold text-lg mt-0.5" id="res_total">Rp 0</p>
          </div>
          <div class="bg-white/10 rounded-xl p-3 border border-white/20" id="kelayakan_box">
            <p class="text-primary-200 text-xs">Status Kelayakan</p>
            <p class="text-white font-bold text-lg mt-0.5" id="res_kelayakan">-</p>
          </div>
        </div>
      </div>

      <!-- Grafik -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
          <i class="fas fa-chart-pie text-primary-500"></i> Komposisi Pembayaran
        </h3>
        <div class="flex flex-col sm:flex-row items-center gap-6">
          <div class="w-48 h-48 flex-shrink-0"><canvas id="pieChart"></canvas></div>
          <div class="flex-1 space-y-3">
            <div class="flex items-center justify-between p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl">
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-primary-500 rounded-full"></div>
                <span class="text-sm text-gray-700 dark:text-gray-300">Pokok Pinjaman</span>
              </div>
              <span class="font-bold text-sm text-gray-900 dark:text-white" id="pie_pokok">-</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-orange-50 dark:bg-orange-900/20 rounded-xl">
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-orange-400 rounded-full"></div>
                <span class="text-sm text-gray-700 dark:text-gray-300">Total Bunga</span>
              </div>
              <span class="font-bold text-sm text-gray-900 dark:text-white" id="pie_bunga">-</span>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
              <div class="flex justify-between text-sm">
                <span class="text-gray-500 dark:text-gray-400">Rasio Kemampuan</span>
                <span class="font-bold" id="pie_kemampuan">-</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 mt-2">
                <div id="kemampuan_bar" class="h-2 rounded-full bg-green-500 transition-all duration-500" style="width:0%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- CTA Ajukan -->
      <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
          <h3 class="font-bold text-lg">Tertarik dengan hasil simulasi ini?</h3>
          <p class="text-green-100 text-sm mt-1">Ajukan KPR sekarang dan wujudkan rumah impian Anda!</p>
        </div>
        <a href="{{ route('pengajuan.create') }}" class="flex-shrink-0 bg-white text-green-700 hover:bg-green-50 font-semibold px-6 py-3 rounded-xl transition-all text-sm whitespace-nowrap shadow-md">
          <i class="fas fa-file-signature mr-1"></i> Ajukan Sekarang
        </a>
      </div>
    </div>
  </div>
</div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const fmt=n=>'Rp '+new Intl.NumberFormat('id-ID').format(Math.round(n));
let pieChart;

function initChart(pokok,bunga){
  const ctx=document.getElementById('pieChart').getContext('2d');
  if(pieChart)pieChart.destroy();
  pieChart=new Chart(ctx,{
    type:'doughnut',
    data:{labels:['Pokok','Bunga'],datasets:[{data:[pokok,bunga],backgroundColor:['#3b82f6','#f97316'],borderWidth:0,hoverOffset:6}]},
    options:{cutout:'70%',plugins:{legend:{display:false}},animation:{duration:600}}
  });
}

function hitungLive(){
  const h=parseFloat(document.getElementById('harga_rumah').value)||0;
  const dp=parseFloat(document.getElementById('dp').value)||0;
  const t=parseInt(document.getElementById('tenor').value)||15;
  const b=parseFloat(document.getElementById('bunga').value)||7.5;
  const inc=parseFloat(document.getElementById('penghasilan').value)||0;
  if(h<=0)return;
  const pokok=h-dp, bm=b/12/100, n=t*12;
  const cicilan=bm>0?pokok*(bm*Math.pow(1+bm,n))/(Math.pow(1+bm,n)-1):pokok/n;
  const totalBayar=cicilan*n, totalBunga=totalBayar-pokok;
  const persen=inc>0?((cicilan/inc)*100).toFixed(1):null;

  document.getElementById('res_cicilan').textContent=fmt(cicilan);
  document.getElementById('res_pokok').textContent=fmt(pokok);
  document.getElementById('res_bunga').textContent=fmt(totalBunga);
  document.getElementById('res_total').textContent=fmt(totalBayar);
  document.getElementById('pie_pokok').textContent=fmt(pokok);
  document.getElementById('pie_bunga').textContent=fmt(totalBunga);

  if(persen!==null){
    const layak=parseFloat(persen)<=40;
    document.getElementById('res_kelayakan').innerHTML=layak
      ?'<span class="text-green-300 font-bold">✓ Layak</span>'
      :'<span class="text-red-300 font-bold">✗ Tidak Layak</span>';
    document.getElementById('pie_kemampuan').textContent=persen+'%';
    document.getElementById('kemampuan_bar').style.width=Math.min(persen,100)+'%';
    document.getElementById('kemampuan_bar').className='h-2 rounded-full transition-all duration-500 '+(layak?'bg-green-500':'bg-red-500');
  }else{
    document.getElementById('res_kelayakan').textContent='Masukkan penghasilan';
  }
  initChart(pokok,totalBunga);
}

// DP slider sync
document.getElementById('dp_range').addEventListener('input',function(){
  const h=parseFloat(document.getElementById('harga_rumah').value)||0;
  const pct=parseFloat(this.value);
  document.getElementById('dp').value=Math.round(h*pct/100);
  document.getElementById('dp_persen_label').textContent=pct+'%';
  hitungLive();
});
document.getElementById('dp').addEventListener('input',function(){
  const h=parseFloat(document.getElementById('harga_rumah').value)||1;
  const pct=Math.round((parseFloat(this.value)/h)*100);
  document.getElementById('dp_range').value=pct;
  document.getElementById('dp_persen_label').textContent=pct+'%';
});
document.getElementById('harga_rumah').addEventListener('input',function(){
  const h=parseFloat(this.value)||0;
  const pct=parseFloat(document.getElementById('dp_range').value)||20;
  document.getElementById('dp').value=Math.round(h*pct/100);
});

['harga_rumah','dp','tenor','bunga','penghasilan'].forEach(id=>
  document.getElementById(id)?.addEventListener('input',hitungLive)
);
hitungLive();
</script>
@endpush
