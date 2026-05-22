@extends('layouts.admin')
@section('title','Dashboard Admin')
@section('page-title','Dashboard')
@section('page-subtitle','Ringkasan dan statistik pengajuan KPR')
@section('content')

<!-- Stat Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <x-stat-card title="Total Pengajuan" :value="$stats['total']" icon="fas fa-file-alt" color="blue" subtitle="Semua waktu"/>
  <x-stat-card title="Pending" :value="$stats['pending']" icon="fas fa-clock" color="yellow" subtitle="Menunggu proses"/>
  <x-stat-card title="Disetujui" :value="$stats['disetujui']" icon="fas fa-check-circle" color="green" subtitle="Berhasil"/>
  <x-stat-card title="Ditolak" :value="$stats['ditolak']" icon="fas fa-times-circle" color="red" subtitle="Tidak lolos"/>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <x-stat-card title="Total User" :value="$stats['total_user']" icon="fas fa-users" color="indigo"/>
  <x-stat-card title="Total Simulasi" :value="$stats['total_simulasi']" icon="fas fa-calculator" color="purple"/>
  <x-stat-card title="Sedang Diproses" :value="$stats['diproses']" icon="fas fa-spinner" color="blue"/>
  <x-stat-card title="Total Nilai KPR" :value="'Rp '.number_format($stats['total_nilai']/1000000,0,',','.').'jt'" icon="fas fa-coins" color="green" subtitle="Disetujui"/>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
  <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2"><i class="fas fa-chart-line text-primary-500"></i> Tren Pengajuan 12 Bulan</h3>
    </div>
    <canvas id="trendChart" class="max-h-64"></canvas>
  </div>
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-4"><i class="fas fa-chart-pie text-primary-500"></i> Distribusi Status</h3>
    <canvas id="pieChart" class="max-h-52 mx-auto"></canvas>
    <div class="mt-4 space-y-2">
      @foreach(['pending'=>['label'=>'Pending','color'=>'bg-yellow-400'],'diproses'=>['label'=>'Diproses','color'=>'bg-blue-500'],'disetujui'=>['label'=>'Disetujui','color'=>'bg-green-500'],'ditolak'=>['label'=>'Ditolak','color'=>'bg-red-500']] as $k=>$v)
      <div class="flex items-center justify-between text-sm">
        <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full {{ $v['color'] }}"></div><span class="text-gray-600 dark:text-gray-400">{{ $v['label'] }}</span></div>
        <span class="font-semibold text-gray-900 dark:text-white">{{ $distribusiStatus[$k] }}</span>
      </div>
      @endforeach
    </div>
  </div>
</div>

<!-- Recent Table -->
<div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
  <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2"><i class="fas fa-history text-primary-500"></i> Pengajuan Terbaru</h3>
    <a href="{{ route('admin.pengajuan.index') }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">Lihat Semua &rarr;</a>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Kode</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Nama</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase hidden md:table-cell">Harga Rumah</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase hidden lg:table-cell">Cicilan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        @foreach($pengajuanTerbaru as $p)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
          <td class="px-4 py-3 font-mono text-xs font-semibold text-primary-600 dark:text-primary-400">{{ $p->kode_pengajuan }}</td>
          <td class="px-4 py-3">
            <div class="font-medium text-gray-900 dark:text-white">{{ $p->nama }}</div>
            <div class="text-xs text-gray-400">{{ $p->created_at->diffForHumans() }}</div>
          </td>
          <td class="px-4 py-3 text-gray-600 dark:text-gray-400 hidden md:table-cell">Rp {{ number_format($p->harga_rumah/1000000,0,',','.').'jt' }}</td>
          <td class="px-4 py-3 text-gray-600 dark:text-gray-400 hidden lg:table-cell">Rp {{ number_format($p->cicilan_per_bulan,0,',','.') }}</td>
          <td class="px-4 py-3"><x-status-badge :status="$p->status"/></td>
          <td class="px-4 py-3">
            <a href="{{ route('admin.pengajuan.show',$p) }}" class="text-primary-600 dark:text-primary-400 hover:underline text-xs font-medium">Detail</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
@push('scripts')
<script>
const isDark=document.documentElement.classList.contains('dark');
const gridColor=isDark?'rgba(255,255,255,0.05)':'rgba(0,0,0,0.05)';
const textColor=isDark?'#94a3b8':'#64748b';

new Chart(document.getElementById('trendChart'),{
  type:'line',
  data:{
    labels:@json($bulanLabel),
    datasets:[
      {label:'Total Pengajuan',data:@json($bulanData),borderColor:'#3b82f6',backgroundColor:'rgba(59,130,246,.1)',fill:true,tension:.4,pointRadius:4},
      {label:'Disetujui',data:@json($bulanDisetujui),borderColor:'#10b981',backgroundColor:'rgba(16,185,129,.1)',fill:true,tension:.4,pointRadius:4,borderDash:[5,5]}
    ]
  },
  options:{responsive:true,plugins:{legend:{position:'top',labels:{color:textColor,font:{size:11}}}},scales:{
    x:{grid:{color:gridColor},ticks:{color:textColor,font:{size:11}}},
    y:{grid:{color:gridColor},ticks:{color:textColor,font:{size:11}}}
  }}
});

new Chart(document.getElementById('pieChart'),{
  type:'doughnut',
  data:{
    labels:['Pending','Diproses','Disetujui','Ditolak'],
    datasets:[{
      data:@json(array_values($distribusiStatus)),
      backgroundColor:['#fbbf24','#3b82f6','#10b981','#ef4444'],
      borderWidth:0,hoverOffset:8
    }]
  },
  options:{cutout:'65%',plugins:{legend:{display:false}}}
});
</script>
@endpush
