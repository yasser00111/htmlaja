@props(['status'])
@php
$config = [
    'pending'   => ['bg' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400', 'icon' => 'fa-clock', 'label' => 'Pending'],
    'diproses'  => ['bg' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',   'icon' => 'fa-spinner', 'label' => 'Diproses'],
    'disetujui' => ['bg' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400','icon' => 'fa-check-circle','label' => 'Disetujui'],
    'ditolak'   => ['bg' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',       'icon' => 'fa-times-circle','label' => 'Ditolak'],
];
$c = $config[$status] ?? $config['pending'];
@endphp
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $c['bg'] }}">
    <i class="fas {{ $c['icon'] }} {{ $status === 'diproses' ? 'animate-spin' : '' }}"></i>
    {{ $c['label'] }}
</span>
