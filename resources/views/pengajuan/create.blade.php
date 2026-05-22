@extends('layouts.app')
@section('title','Ajukan KPR')
@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-8">
    <span class="inline-flex items-center gap-2 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 text-sm font-semibold px-4 py-1.5 rounded-full mb-3">
      <i class="fas fa-file-signature"></i> Pengajuan KPR
    </span>
    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Formulir Pengajuan KPR</h1>
    <p class="text-gray-500 dark:text-gray-400 mt-2">Isi data dengan lengkap dan benar untuk mempercepat proses verifikasi.</p>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <!-- Progress Steps -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-800 px-8 py-5">
      <div class="flex items-center justify-between text-white text-xs font-medium">
        @foreach(['Data Pribadi','Data Keuangan','Upload Dokumen'] as $i=>$step)
        <div class="flex items-center {{ $loop->last?'':'flex-1' }}">
          <div class="flex flex-col items-center">
            <div class="w-7 h-7 rounded-full flex items-center justify-center font-bold {{ $i===0?'bg-white text-primary-700':'bg-white/25 text-white border border-white/40' }}">{{ $i+1 }}</div>
            <span class="mt-1 whitespace-nowrap hidden sm:block">{{ $step }}</span>
          </div>
          @if(!$loop->last)<div class="flex-1 h-px bg-white/30 mx-3 mb-5 sm:mb-0"></div>@endif
        </div>
        @endforeach
      </div>
    </div>

    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8" id="pengajuanForm">
      @csrf

      <!-- Bagian 1: Data Pribadi -->
      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-700">
          <i class="fas fa-user text-primary-500"></i> Data Pribadi
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', auth()->user()->name ?? '') }}" required placeholder="Sesuai KTP"
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('nama') border-red-500 bg-red-50 @enderror">
            @error('nama')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">NIK (16 digit) <span class="text-red-500">*</span></label>
            <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" placeholder="3271010101800001" required
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('nik') border-red-500 bg-red-50 @enderror">
            @error('nik')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nomor HP <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_hp" value="{{ old('nomor_hp', auth()->user()->phone ?? '') }}" placeholder="08xxxxxxxxxx" required
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('nomor_hp') border-red-500 bg-red-50 @enderror">
            @error('nomor_hp')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('email') border-red-500 bg-red-50 @enderror">
            @error('email')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Pekerjaan <span class="text-red-500">*</span></label>
            <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Karyawan Swasta" required
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('pekerjaan') border-red-500 bg-red-50 @enderror">
            @error('pekerjaan')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
            <textarea name="alamat" rows="3" placeholder="Jl. Contoh No. 1, Kecamatan, Kota, Provinsi" required
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all resize-none @error('alamat') border-red-500 bg-red-50 @enderror">{{ old('alamat', auth()->user()->address ?? '') }}</textarea>
            @error('alamat')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
        </div>
      </div>

      <!-- Bagian 2: Data Keuangan -->
      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-700">
          <i class="fas fa-coins text-primary-500"></i> Data Keuangan & Properti
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Penghasilan Bulanan <span class="text-red-500">*</span></label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
              <input type="number" name="penghasilan" id="penghasilan" value="{{ old('penghasilan') }}" min="1000000" step="100000" required
                class="w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('penghasilan') border-red-500 bg-red-50 @enderror">
            </div>
            @error('penghasilan')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Harga Rumah <span class="text-red-500">*</span></label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
              <input type="number" name="harga_rumah" id="harga_rumah" value="{{ old('harga_rumah', $prefill['harga_rumah'] ?? '') }}" min="50000000" step="1000000" required
                class="w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('harga_rumah') border-red-500 bg-red-50 @enderror">
            </div>
            @error('harga_rumah')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Uang Muka (DP) <span class="text-red-500">*</span></label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
              <input type="number" name="dp" id="dp" value="{{ old('dp', $prefill['dp'] ?? '') }}" min="0" step="1000000" required
                class="w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('dp') border-red-500 bg-red-50 @enderror">
            </div>
            @error('dp')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Tenor <span class="text-red-500">*</span></label>
            <select name="tenor" required class="w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('tenor') border-red-500 @enderror">
              @foreach([5,10,15,20,25,30] as $t)
              <option value="{{ $t }}" {{ old('tenor',$prefill['tenor']??15)==$t?'selected':'' }}>{{ $t }} Tahun</option>
              @endforeach
            </select>
            @error('tenor')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Suku Bunga/Tahun <span class="text-red-500">*</span></label>
            <div class="relative">
              <input type="number" name="bunga" value="{{ old('bunga', $prefill['bunga'] ?? 7.5) }}" min="1" max="30" step="0.1" required
                class="w-full pl-3 pr-7 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all @error('bunga') border-red-500 bg-red-50 @enderror">
              <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">%</span>
            </div>
            @error('bunga')<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          <!-- Live Preview -->
          <div class="bg-primary-50 dark:bg-primary-900/20 rounded-xl p-4 border border-primary-200 dark:border-primary-800">
            <p class="text-xs text-primary-600 dark:text-primary-400 font-semibold mb-1">Estimasi Cicilan</p>
            <p class="text-2xl font-extrabold text-primary-700 dark:text-primary-300" id="live_cicilan">Rp -</p>
            <p class="text-xs text-primary-500 dark:text-primary-400 mt-0.5" id="live_info">Isi data keuangan untuk preview</p>
          </div>
        </div>
      </div>

      <!-- Bagian 3: Upload Dokumen -->
      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-700">
          <i class="fas fa-upload text-primary-500"></i> Upload Dokumen
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          @foreach([['name'=>'ktp','label'=>'Foto KTP','icon'=>'fa-id-card'],['name'=>'slip_gaji','label'=>'Slip Gaji (3 bulan terakhir)','icon'=>'fa-file-invoice-dollar']] as $doc)
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><i class="fas {{ $doc['icon'] }} mr-1 text-primary-500"></i>{{ $doc['label'] }} <span class="text-red-500">*</span></label>
            <label class="relative flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:border-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-all group">
              <div class="flex flex-col items-center text-center" id="{{ $doc['name'] }}_placeholder">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-300 dark:text-gray-600 mb-2 group-hover:text-primary-400 transition-colors"></i>
                <p class="text-xs text-gray-500 dark:text-gray-400">Klik atau drag file</p>
                <p class="text-xs text-gray-400 dark:text-gray-500">JPG, PNG, PDF maks. 2MB</p>
              </div>
              <div class="hidden flex-col items-center text-center" id="{{ $doc['name'] }}_preview">
                <i class="fas fa-check-circle text-3xl text-green-500 mb-2"></i>
                <p class="text-xs font-medium text-green-600 dark:text-green-400" id="{{ $doc['name'] }}_filename">-</p>
              </div>
              <input type="file" name="{{ $doc['name'] }}" id="{{ $doc['name'] }}" accept=".jpg,.jpeg,.png,.pdf" class="hidden"
                onchange="previewFile('{{ $doc['name'] }}',this)">
            </label>
            @error($doc['name'])<p class="mt-1 text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
          </div>
          @endforeach
        </div>
        <div class="mt-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-4 text-sm text-amber-800 dark:text-amber-400">
          <i class="fas fa-info-circle mr-1"></i> Pastikan foto/scan dokumen jelas, tidak buram, dan seluruh isi dokumen terlihat.
        </div>
      </div>

      <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl text-base">
        <i class="fas fa-paper-plane"></i> Kirim Pengajuan KPR
      </button>
    </form>
  </div>
</div>
</div>
@endsection
@push('scripts')
<script>
function previewFile(name, input){
  const ph=document.getElementById(name+'_placeholder');
  const pv=document.getElementById(name+'_preview');
  const fn=document.getElementById(name+'_filename');
  if(input.files&&input.files[0]){
    ph.classList.add('hidden');pv.classList.remove('hidden');pv.classList.add('flex');
    fn.textContent=input.files[0].name;
  }else{ph.classList.remove('hidden');pv.classList.add('hidden');pv.classList.remove('flex');}
}
const fmt=n=>'Rp '+new Intl.NumberFormat('id-ID').format(Math.round(n));
function liveCicilan(){
  const h=parseFloat(document.getElementById('harga_rumah').value)||0;
  const dp=parseFloat(document.getElementById('dp').value)||0;
  const t=parseInt(document.querySelector('[name=tenor]').value)||15;
  const b=parseFloat(document.querySelector('[name=bunga]').value)||7.5;
  const inc=parseFloat(document.getElementById('penghasilan').value)||0;
  if(h<50000000){document.getElementById('live_cicilan').textContent='Rp -';return;}
  const pokok=h-dp,bm=b/12/100,n=t*12;
  const cic=bm>0?pokok*(bm*Math.pow(1+bm,n))/(Math.pow(1+bm,n)-1):pokok/n;
  document.getElementById('live_cicilan').textContent=fmt(cic);
  const info=inc>0?`${((cic/inc)*100).toFixed(1)}% dari penghasilan`:`Pinjaman: ${fmt(pokok)}`;
  document.getElementById('live_info').textContent=info;
}
['harga_rumah','dp','penghasilan'].forEach(id=>document.getElementById(id)?.addEventListener('input',liveCicilan));
document.querySelector('[name=tenor]')?.addEventListener('change',liveCicilan);
document.querySelector('[name=bunga]')?.addEventListener('input',liveCicilan);
liveCicilan();
</script>
@endpush
