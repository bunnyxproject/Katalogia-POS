@extends('layout')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<div class="max-w-2xl mx-auto py-4">

  <!-- Breadcrumb -->
  <nav class="flex items-center gap-2 text-xs text-slate-500 mb-4">
    <a href="{{ route('barang.index') }}" class="hover:text-primary-600 transition">Data Barang</a>
    <span>/</span>
    <span class="text-slate-800 font-medium">{{ $b->exists ? 'Ubah Barang' : 'Tambah Barang' }}</span>
  </nav>

  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
    
    <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
      <div>
        <h2 class="text-xl font-bold text-slate-900 tracking-tight">
          {{ $b->exists ? 'Ubah Data Produk' : 'Tambah Produk Baru' }}
        </h2>
        <p class="text-xs text-slate-500 mt-1">
          {{ $b->exists ? 'Perbarui informasi kode, nama, kategori, harga, atau stok barang.' : 'Lengkapi formulir di bawah untuk mendaftarkan barang baru ke dalam sistem.' }}
        </p>
      </div>
      <span class="w-10 h-10 rounded-xl {{ $b->exists ? 'bg-amber-50 text-amber-600' : 'bg-primary-50 text-primary-600' }} flex items-center justify-center shrink-0">
        @if ($b->exists)
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        @else
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        @endif
      </span>
    </div>

    <form method="post" action="{{ $b->exists ? route('barang.update', $b) : route('barang.store') }}" class="space-y-5">
      @csrf
      @if ($b->exists) 
        @method('PUT') 
      @endif

      <!-- Kode Barcode -->
      <div>
        <div class="flex items-center justify-between mb-2">
          <label for="kode" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
            Kode Barang / Barcode <span class="text-rose-500">*</span>
          </label>
          <div class="flex items-center gap-1.5">
            <button 
              type="button" 
              onclick="openScannerModal()" 
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              Scan Kamera
            </button>
            <button 
              type="button" 
              onclick="generateBarcode()" 
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold transition cursor-pointer"
            >
              Acak Kode
            </button>
          </div>
        </div>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
          </div>
          <input 
            type="text" 
            name="kode" 
            id="kode"
            value="{{ old('kode', $b->kode) }}" 
            required
            placeholder="Contoh: 8991234567890" 
            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs"
          >
        </div>
        <p class="text-xs text-slate-400 mt-1">Harus unik dan alfanumerik (maksimal 20 karakter).</p>
      </div>

      <!-- Nama Barang -->
      <div>
        <label for="nama" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
          Nama Produk <span class="text-rose-500">*</span>
        </label>
        <input 
          type="text" 
          name="nama" 
          id="nama"
          value="{{ old('nama', $b->nama) }}" 
          required 
          placeholder="Contoh: Indomie Goreng Spesial 85g" 
          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs"
        >
      </div>

      <!-- Kategori -->
      <div>
        <label for="kategori" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
          Kategori Produk <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
          <input 
            type="text" 
            name="kategori" 
            id="kategori"
            list="kategori-datalist"
            value="{{ old('kategori', $b->kategori ?? 'Makanan') }}" 
            required 
            placeholder="Pilih atau ketik kategori baru..."
            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs bg-white"
          >
          <datalist id="kategori-datalist">
            @foreach ($kategoriList as $kat)
              <option value="{{ $kat }}">{{ $kat }}</option>
            @endforeach
          </datalist>
        </div>
        <p class="text-xs text-slate-400 mt-1">Pilih dari saran atau ketik kategori baru secara bebas.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Stok -->
        <div>
          <label for="stok" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
            Jumlah Stok <span class="text-rose-500">*</span>
          </label>
          <div class="relative">
            <input 
              type="number" 
              name="stok" 
              id="stok"
              min="0" 
              value="{{ old('stok', $b->stok ?? 0) }}" 
              required 
              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs"
            >
          </div>
          <p class="text-xs text-slate-400 mt-1">Satuan unit produk.</p>
        </div>

        <!-- Harga Modal (HPP) -->
        <div>
          <label for="harga_modal" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
            Harga Modal / HPP
          </label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
              Rp
            </span>
            <input 
              type="number" 
              name="harga_modal" 
              id="harga_modal"
              min="0" 
              value="{{ old('harga_modal', $b->harga_modal ?? 0) }}" 
              class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs"
            >
          </div>
          <p class="text-xs text-slate-400 mt-1">Modal toko per unit.</p>
        </div>

        <!-- Harga Satuan -->
        <div>
          <label for="harga" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
            Harga Jual (Rp) <span class="text-rose-500">*</span>
          </label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
              Rp
            </span>
            <input 
              type="number" 
              name="harga" 
              id="harga"
              min="0" 
              value="{{ old('harga', $b->harga ?? 0) }}" 
              required 
              class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs text-primary-700"
            >
          </div>
          <p class="text-xs text-slate-400 mt-1">Harga jual kasir ke konsumen.</p>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
        <a href="{{ route('barang.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-sm transition">
          Batal
        </a>
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm shadow-md shadow-primary-500/25 transition cursor-pointer">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          {{ $b->exists ? 'Simpan Perubahan' : 'Tambahkan Produk' }}
        </button>
      </div>

    </form>
  </div>
</div>

<!-- Modal Scanner Kamera -->
<div id="modal-scanner" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 p-4 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in zoom-in duration-150">
    
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2.5">
        <span class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </span>
        <div>
          <h3 class="text-base font-bold text-slate-900">Scan Barcode Produk</h3>
          <p class="text-[11px] text-slate-500">Arahkan kamera ke barcode kemasan barang</p>
        </div>
      </div>
      <button 
        type="button" 
        onclick="closeScannerModal()" 
        class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100 transition cursor-pointer"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Viewfinder Area -->
    <div class="relative overflow-hidden rounded-2xl bg-slate-950 aspect-4/3 flex items-center justify-center">
      <div id="camera-preview" class="w-full h-full"></div>
      <div class="absolute inset-0 pointer-events-none flex items-center justify-center p-6">
        <div class="w-full max-w-[260px] h-[130px] border-2 border-dashed border-emerald-400 rounded-xl bg-emerald-400/10 flex items-center justify-center">
          <span class="text-[10px] font-semibold text-emerald-300 bg-black/60 px-2.5 py-1 rounded-full">
            Arahkan Garis Barcode
          </span>
        </div>
      </div>
    </div>

    <div id="scanner-feedback" class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-600">
      Mempersiapkan kamera...
    </div>

    <div class="flex items-center justify-end pt-1">
      <button 
        type="button" 
        onclick="closeScannerModal()" 
        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition cursor-pointer"
      >
        Batal
      </button>
    </div>

  </div>
</div>

<script>
  let html5QrCode = null;

  function generateBarcode() {
    const random10 = Math.floor(Math.random() * 9000000000) + 1000000000;
    const barcode = '899' + random10;
    document.getElementById('kode').value = barcode;
  }

  function openScannerModal() {
    const modal = document.getElementById('modal-scanner');
    modal.classList.remove('hidden');

    const feedback = document.getElementById('scanner-feedback');
    feedback.innerText = 'Menghubungkan kamera...';

    if (!html5QrCode) {
      html5QrCode = new Html5Qrcode("camera-preview");
    }

    const config = {
      fps: 15,
      qrbox: { width: 260, height: 140 },
      aspectRatio: 1.333334
    };

    html5QrCode.start(
      { facingMode: "environment" },
      config,
      (decodedText) => {
        document.getElementById('kode').value = decodedText;
        closeScannerModal();
      },
      (error) => {}
    ).then(() => {
      feedback.innerText = 'Kamera aktif. Dekatkan barcode produk...';
    }).catch(err => {
      feedback.innerText = 'Izin kamera ditolak atau kamera tidak ditemukan.';
    });
  }

  function closeScannerModal() {
    const modal = document.getElementById('modal-scanner');
    if (html5QrCode && html5QrCode.isScanning) {
      html5QrCode.stop().then(() => {
        modal.classList.add('hidden');
      }).catch(() => {
        modal.classList.add('hidden');
      });
    } else {
      modal.classList.add('hidden');
    }
  }
</script>
@endsection
