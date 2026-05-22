@extends('layouts.app')
@section('title','Hasil Simulasi KPR')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Hasil Simulasi KPR</h1>
      <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Berikut rincian kalkulasi cicilan KPR Anda</p>
    </div>
    <a href="{{ route('simulasi.index') }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline flex items-center gap-1">
      <i class="fas fa-redo"></i> Hitung Ulang
    </a>
  </div>

  <!-- Main Result Card -->
  <div class="bg-gradient-to-br from-primary-700 via-primary-800 to-primary-900 rounded-3xl p-8 text-white mb-6 shadow-xl relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 blur-2xl"></div>
    <div class="relative z-10">
      <p class="text-primary-200 text-sm font-medium mb-2">Estimasi Cicilan per Bulan</p>
      <p class="text-5xl font-extrabold">Rp {{ number_format($hasil['cicilan_per_bulan'],0,',','.') }}</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
        @foreach([
          ['label'=>'Pokok Pinjaman','val'=>$hasil['pokok_pinjaman']],
          ['label'=>'Total Bunga','val'=>$hasil['total_bunga']],
          ['label'=>'Total Pembayaran','val'=>$hasil['total_pembayaran']],
          ['label'=>'DP','val'=>$data['dp']],
        ] as $item)
        <div class="bg-white/10 rounded-xl p-3 border border-white/20">
          <p class="text-primary-200 text-xs">{{ $item['label'] }}</p>
          <p class="text-white font-bold text-sm mt-0.5">Rp {{ number_format($item['val'],0,',','.') }}</p>
        </div>
        @endforeach
      </div>
      @if($hasil['status_kelayakan'])
      <div class="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-full font-semibold text-sm {{ $hasil['status_kelayakan']==='layak' ? 'bg-green-500/30 text-green-200 border border-green-400/30' : 'bg-red-500/30 text-red-200 border border-red-400/30' }}">
        <i class="fas {{ $hasil['status_kelayakan']==='layak' ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
        Status: {{ $hasil['status_kelayakan']==='layak' ? 'LAYAK - Cicilan ≤40% penghasilan' : 'TIDAK LAYAK - Cicilan >40% penghasilan' }}
        @if($hasil['persen_kemampuan']) ({{ $hasil['persen_kemampuan'] }}%) @endif
      </div>
      @endif
    </div>
  </div>

  <!-- Detail & Chart -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
      <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2"><i class="fas fa-info-circle text-primary-500"></i> Detail Parameter</h3>
      <div class="space-y-3">
        @foreach([
          ['label'=>'Harga Rumah','val'=>'Rp '.number_format($data['harga_rumah'],0,',','.')],
          ['label'=>'Uang Muka (DP)','val'=>'Rp '.number_format($data['dp'],0,',','.').' ('.$hasil['dp_persen'].'%)'],
          ['label'=>'Tenor','val'=>$data['tenor'].' Tahun ('.($data['tenor']*12).' bulan)'],
          ['label'=>'Suku Bunga','val'=>$data['bunga'].'% per tahun'],
          ['label'=>'Penghasilan Bulanan','val'=>isset($data['penghasilan'])&&$data['penghasilan']>0?'Rp '.number_format($data['penghasilan'],0,',','.'):'-'],
        ] as $d)
        <div class="flex justify-between py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
          <span class="text-sm text-gray-500 dark:text-gray-400">{{ $d['label'] }}</span>
          <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $d['val'] }}</span>
        </div>
        @endforeach
      </div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
      <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2"><i class="fas fa-chart-pie text-primary-500"></i> Komposisi Biaya</h3>
      <canvas id="pieChart" class="max-h-48 mx-auto"></canvas>
    </div>
  </div>

  <!-- Grafik Tahunan -->
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm mb-6">
    <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2"><i class="fas fa-chart-bar text-primary-500"></i> Grafik Cicilan per Tahun</h3>
    <canvas id="barChart" class="max-h-64"></canvas>
  </div>

  <!-- Tabel Jadwal -->
  <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
      <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2"><i class="fas fa-table text-primary-500"></i> Jadwal Angsuran Tahunan</h3>
      <button onclick="document.getElementById('jadwalTable').classList.toggle('hidden')" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">Toggle</button>
    </div>
    <div id="jadwalTable" class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Tahun</th>
            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Angsuran Pokok</th>
            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Bunga</th>
            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Total</th>
            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Sisa Saldo</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          @foreach($jadwal as $j)
          <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">Tahun {{ $j['tahun'] }}</td>
            <td class="px-4 py-3 text-right text-gray-600 dark:text-gray-400">Rp {{ number_format($j['pokok'],0,',','.') }}</td>
            <td class="px-4 py-3 text-right text-orange-600 dark:text-orange-400">Rp {{ number_format($j['bunga'],0,',','.') }}</td>
            <td class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Rp {{ number_format($j['total'],0,',','.') }}</td>
            <td class="px-4 py-3 text-right text-gray-500 dark:text-gray-400">Rp {{ number_format($j['sisa_saldo'],0,',','.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="flex flex-col sm:flex-row gap-4 justify-center">
    <a href="{{ route('pengajuan.create', ['harga_rumah'=>$data['harga_rumah'],'dp'=>$data['dp'],'tenor'=>$data['tenor'],'bunga'=>$data['bunga']]) }}" class="flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold px-8 py-3.5 rounded-xl transition-all shadow-lg">
      <i class="fas fa-file-signature"></i> Ajukan KPR dengan Data Ini
    </a>
    <a href="{{ route('simulasi.index') }}" class="flex items-center justify-center gap-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold px-8 py-3.5 rounded-xl transition-all">
      <i class="fas fa-redo"></i> Hitung Ulang
    </a>
  </div>
</div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const pokok={{ $hasil['pokok_pinjaman'] }}, bunga={{ $hasil['total_bunga'] }};
new Chart(document.getElementById('pieChart'),{
  type:'doughnut',
  data:{labels:['Pokok','Bunga'],datasets:[{data:[pokok,bunga],backgroundColor:['#3b82f6','#f97316'],borderWidth:0,hoverOffset:8}]},
  options:{cutout:'65%',plugins:{legend:{position:'bottom',labels:{padding:16,font:{size:12}}}}}
});
const jadwal=@json($jadwal);
new Chart(document.getElementById('barChart'),{
  type:'bar',
  data:{
    labels:jadwal.map(j=>'Thn '+j.tahun),
    datasets:[
      {label:'Pokok',data:jadwal.map(j=>j.pokok),backgroundColor:'#3b82f6',borderRadius:4},
      {label:'Bunga',data:jadwal.map(j=>j.bunga),backgroundColor:'#f97316',borderRadius:4},
    ]
  },
  options:{
    responsive:true,scales:{x:{stacked:true,grid:{display:false}},y:{stacked:true,ticks:{callback:v=>'Rp '+new Intl.NumberFormat('id-ID').format(v)}}},
    plugins:{legend:{position:'top'},tooltip:{callbacks:{label:ctx=>'Rp '+new Intl.NumberFormat('id-ID').format(ctx.raw)}}}
  }
});
</script>
@endpush
