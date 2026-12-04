@extends('layout')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<div class="space-y-5">

  <!-- Header & Shift Bar -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <div class="flex items-center gap-2">
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Katalogia POS</h1>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-primary-50 text-primary-700 border border-primary-200">
          Kasir Retail
        </span>
      </div>
      <p class="text-xs text-slate-500 mt-0.5">Sistem kasir minimarket modern: scan barcode, diskon promo, donasi, dan kelola antrean.</p>
    </div>

    <!-- Shift Widget -->
    <div class="flex items-center gap-2">
      @if ($activeShift)
        <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-slate-200 shadow-xs text-xs">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
          <span class="font-medium text-slate-600">Shift #{{ $activeShift->id }}</span>
          <span class="text-slate-400">&bull;</span>
          <span class="font-bold text-slate-800">Modal: Rp {{ number_format($activeShift->modal_awal, 0, ',', '.') }}</span>
        </div>
        <button 
          type="button" 
          onclick="openTutupShiftModal()" 
          class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs shadow-xs transition cursor-pointer"
        >
          Tutup Shift
        </button>
      @else
        <button 
          type="button" 
          onclick="openBukaShiftModal()" 
          class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-md shadow-amber-500/20 transition cursor-pointer flex items-center gap-1.5"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
          Buka Shift Kasir
        </button>
      @endif

      <button 
        type="button" 
        onclick="openHeldCartsModal()" 
        class="relative px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition cursor-pointer flex items-center gap-1.5"
      >
        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>Antrean</span>
        <span id="badge-held-count" class="w-4 h-4 rounded-full bg-primary-600 text-white text-[10px] flex items-center justify-center font-bold">
          {{ $heldCarts->count() }}
        </span>
      </button>

      <a href="{{ route('kasir.riwayat') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition">
        Riwayat
      </a>
    </div>
  </div>

  @if (! $activeShift)
    <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center justify-between">
      <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Shift kasir belum dibuka. Anda disarankan membuka shift dengan saldo modal awal laci terlebih dahulu.</span>
      </div>
      <button type="button" onclick="openBukaShiftModal()" class="px-3 py-1 rounded-lg bg-amber-600 text-white font-bold text-xs hover:bg-amber-700 transition cursor-pointer">
        Buka Shift Sekarang
      </button>
    </div>
  @endif

  <!-- POS Split Screen Layout -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    
    <!-- LEFT: Product Catalog (7 cols) -->
    <div class="lg:col-span-7 space-y-4">
      
      <!-- Search & Category Filters -->
      <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs space-y-3">
        <!-- Search Bar & Scan Button -->
        <div class="flex items-center gap-2">
          <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input 
              type="search" 
              id="pos-search" 
              value="{{ $q }}" 
              placeholder="Cari nama barang atau scan kode barcode..." 
              class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs"
              autofocus
            >
          </div>
          <button 
            type="button" 
            onclick="openScannerModal()" 
            class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs shadow-xs transition cursor-pointer shrink-0"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span class="hidden sm:inline">Scan Kamera</span>
          </button>
        </div>

        <!-- Quick Kantong Belanja ala Indomaret -->
        <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100">
          <span class="font-semibold text-slate-500">Kantong Belanja:</span>
          <div class="flex items-center gap-2">
            <button 
              type="button" 
              onclick="addQuickBag('KRESEK-01')"
              class="px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 font-medium text-slate-700 transition cursor-pointer"
            >
              + Plastik (Rp 300)
            </button>
            <button 
              type="button" 
              onclick="addQuickBag('SPUNBOND-01')"
              class="px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 font-medium text-slate-700 transition cursor-pointer"
            >
              + Tas Spunbond (Rp 3.500)
            </button>
          </div>
        </div>

        <!-- Category Badges / Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-medium scrollbar-thin pt-1">
          <a href="{{ route('kasir.index', array_merge(request()->query(), ['kategori' => ''])) }}" 
             class="px-3 py-1.5 rounded-xl whitespace-nowrap transition cursor-pointer {{ empty($kategori) || $kategori === 'Semua' ? 'bg-primary-600 text-white font-semibold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Semua
          </a>
          @foreach ($kategoris as $kat)
            <a href="{{ route('kasir.index', array_merge(request()->query(), ['kategori' => $kat])) }}" 
               class="px-3 py-1.5 rounded-xl whitespace-nowrap transition cursor-pointer {{ $kategori === $kat ? 'bg-primary-600 text-white font-semibold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
              {{ $kat }}
            </a>
          @endforeach
        </div>
      </div>

      <!-- Product Cards Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
        @forelse ($barangs as $b)
          <div 
            onclick="addToCart({{ $b->id }}, '{{ addslashes($b->nama) }}', {{ $b->harga }}, {{ $b->stok }})"
            class="group bg-white p-3.5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-primary-400 hover:shadow-md transition cursor-pointer flex flex-col justify-between select-none relative {{ $b->stok <= 0 ? 'opacity-60 cursor-not-allowed' : '' }}"
          >
            <div>
              <div class="flex items-center justify-between gap-1 mb-2">
                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200 truncate">
                  {{ $b->kode }}
                </span>
                <span class="text-[10px] font-medium px-2 py-0.5 rounded-full {{ $b->stok <= 0 ? 'bg-rose-100 text-rose-800' : ($b->stok < 10 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                  Stok: {{ $b->stok }}
                </span>
              </div>
              <h3 class="font-medium text-slate-800 text-xs sm:text-sm line-clamp-2 leading-snug group-hover:text-primary-600 transition">
                {{ $b->nama }}
              </h3>
            </div>

            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
              <span class="text-xs sm:text-sm font-bold text-slate-900">
                Rp {{ number_format($b->harga, 0, ',', '.') }}
              </span>
              <span class="w-6 h-6 rounded-lg bg-primary-50 text-primary-600 group-hover:bg-primary-600 group-hover:text-white flex items-center justify-center transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
              </span>
            </div>
          </div>
        @empty
          <div class="col-span-full bg-white p-8 rounded-2xl border border-slate-200 text-center text-slate-500">
            <p class="font-medium text-sm">Tidak ada produk ditemukan</p>
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      @if ($barangs->hasPages())
        <div class="flex items-center justify-between text-xs text-slate-500 pt-2">
          <span>Halaman {{ $barangs->currentPage() }} dari {{ $barangs->lastPage() }}</span>
          <div class="flex items-center gap-1">
            @if ($barangs->previousPageUrl())
              <a href="{{ $barangs->previousPageUrl() }}" class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 transition">&laquo; Sebelumnya</a>
            @endif
            @if ($barangs->nextPageUrl())
              <a href="{{ $barangs->nextPageUrl() }}" class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 transition">Berikutnya &raquo;</a>
            @endif
          </div>
        </div>
      @endif

    </div>

    <!-- RIGHT: Cart, Promo, Donation & Checkout Panel (5 cols) -->
    <div class="lg:col-span-5 lg:sticky lg:top-20">
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-lg shadow-slate-200/50 p-5 space-y-4">
        
        <!-- Cart Header -->
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-primary-100 text-primary-700 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </span>
            <h2 class="font-bold text-base text-slate-900">Keranjang Belanja</h2>
          </div>
          <div class="flex items-center gap-2">
            <button 
              type="button" 
              onclick="holdCurrentCart()" 
              class="text-xs text-amber-600 hover:text-amber-800 font-semibold cursor-pointer transition flex items-center gap-1"
              title="Tahan transaksi untuk melayani pelanggan lain"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              Tahan (Hold)
            </button>
            <span class="text-slate-300">|</span>
            <button 
              type="button" 
              onclick="clearCart()" 
              class="text-xs text-rose-500 hover:text-rose-700 font-semibold cursor-pointer transition"
            >
              Kosongkan
            </button>
          </div>
        </div>

        <!-- Cart Item List Container -->
        <div id="cart-items" class="max-h-[260px] overflow-y-auto divide-y divide-slate-100 space-y-1 pr-1 scrollbar-thin">
        </div>

        <!-- Empty Cart Notice -->
        <div id="cart-empty" class="py-10 text-center text-slate-400">
          <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
          <p class="text-sm font-medium text-slate-600">Keranjang masih kosong</p>
          <p class="text-xs text-slate-400 mt-0.5">Klik produk atau scan barcode untuk menambahkan.</p>
        </div>

        <!-- Calculation & Checkout Form -->
        <div id="cart-summary" class="hidden space-y-3 pt-3 border-t border-slate-100">
          
          <form method="post" action="{{ route('kasir.proses') }}" id="form-checkout" onsubmit="return validateCheckout(event)">
            @csrf
            
            <div id="hidden-cart-inputs"></div>

            <!-- Rincian Hitungan -->
            <div class="space-y-1.5 text-xs text-slate-600">
              <div class="flex items-center justify-between">
                <span>Subtotal (<span id="summary-total-qty">0</span> unit)</span>
                <span id="summary-subtotal" class="font-bold text-slate-800">Rp 0</span>
              </div>

              <!-- Diskon Promo -->
              <div class="flex items-center justify-between gap-3 pt-1">
                <span class="font-medium text-slate-600">Diskon / Potongan Promo:</span>
                <div class="relative w-32">
                  <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-[11px] font-bold text-slate-400">Rp</span>
                  <input 
                    type="number" 
                    name="diskon" 
                    id="diskon" 
                    min="0" 
                    value="0" 
                    placeholder="0" 
                    oninput="recalculateAll()"
                    class="w-full pl-7 pr-2 py-1 text-right rounded-lg border border-slate-300 text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-primary-500"
                  >
                </div>
              </div>

              <!-- Donasi Kembalian ala Indomaret -->
              <div class="p-2.5 rounded-xl bg-indigo-50/70 border border-indigo-100 flex items-center justify-between gap-2 mt-2">
                <div class="flex items-center gap-2">
                  <input 
                    type="checkbox" 
                    id="toggle-donasi" 
                    onchange="toggleDonasiCheckbox(this.checked)" 
                    class="rounded text-primary-600 focus:ring-primary-500 cursor-pointer"
                  >
                  <label for="toggle-donasi" class="text-xs font-semibold text-indigo-900 cursor-pointer">
                    Donasikan Sisa Kembalian
                  </label>
                </div>
                <div class="relative w-28">
                  <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-[10px] font-bold text-indigo-400">Rp</span>
                  <input 
                    type="number" 
                    name="donasi" 
                    id="donasi" 
                    min="0" 
                    value="0" 
                    placeholder="0" 
                    oninput="recalculateAll()"
                    class="w-full pl-6 pr-2 py-0.5 text-right rounded-lg border border-indigo-200 bg-white text-xs font-bold text-indigo-700 focus:outline-none focus:ring-1 focus:ring-primary-500"
                  >
                </div>
              </div>
            </div>

            <!-- Total Akhir Tagihan -->
            <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-900 text-white mt-3">
              <div>
                <span class="text-xs font-medium text-slate-400 block">TOTAL TAGIHAN</span>
                <span class="text-[10px] text-slate-400">Sudah termasuk diskon & donasi</span>
              </div>
              <span id="summary-total-harga" class="text-2xl font-extrabold text-emerald-400 tracking-tight">Rp 0</span>
            </div>

            <!-- Metode Pembayaran -->
            <div class="mt-3">
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">Metode Pembayaran</label>
              <div class="grid grid-cols-4 gap-1.5">
                <label class="cursor-pointer">
                  <input type="radio" name="metode_pembayaran" value="Tunai" checked class="peer sr-only" onchange="updatePaymentMode(this.value)">
                  <div class="p-2 rounded-xl text-center text-xs font-semibold border border-slate-200 peer-checked:border-primary-500 peer-checked:bg-primary-50 peer-checked:text-primary-700 transition">
                    Tunai
                  </div>
                </label>
                <label class="cursor-pointer">
                  <input type="radio" name="metode_pembayaran" value="QRIS" class="peer sr-only" onchange="updatePaymentMode(this.value)">
                  <div class="p-2 rounded-xl text-center text-xs font-semibold border border-slate-200 peer-checked:border-primary-500 peer-checked:bg-primary-50 peer-checked:text-primary-700 transition">
                    QRIS
                  </div>
                </label>
                <label class="cursor-pointer">
                  <input type="radio" name="metode_pembayaran" value="Debit" class="peer sr-only" onchange="updatePaymentMode(this.value)">
                  <div class="p-2 rounded-xl text-center text-xs font-semibold border border-slate-200 peer-checked:border-primary-500 peer-checked:bg-primary-50 peer-checked:text-primary-700 transition">
                    Debit
                  </div>
                </label>
                <label class="cursor-pointer">
                  <input type="radio" name="metode_pembayaran" value="Transfer" class="peer sr-only" onchange="updatePaymentMode(this.value)">
                  <div class="p-2 rounded-xl text-center text-xs font-semibold border border-slate-200 peer-checked:border-primary-500 peer-checked:bg-primary-50 peer-checked:text-primary-700 transition">
                    Transfer
                  </div>
                </label>
              </div>
            </div>

            <!-- Input Uang Pembayaran -->
            <div class="mt-3">
              <label for="bayar" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Uang Diterima dari Pelanggan (Rp)
              </label>
              <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                  Rp
                </span>
                <input 
                  type="number" 
                  name="bayar" 
                  id="bayar" 
                  min="0"
                  required
                  placeholder="0" 
                  oninput="recalculateAll()"
                  class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-primary-500"
                >
              </div>

              <!-- Quick Nominal Buttons -->
              <div class="flex flex-wrap items-center gap-1.5 mt-2">
                <button type="button" onclick="setNominalPas()" class="px-2 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 transition cursor-pointer">
                  Uang Pas
                </button>
                <button type="button" onclick="addNominal(10000)" class="px-2 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 transition cursor-pointer">
                  +10rb
                </button>
                <button type="button" onclick="addNominal(20000)" class="px-2 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 transition cursor-pointer">
                  +20rb
                </button>
                <button type="button" onclick="addNominal(50000)" class="px-2 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 transition cursor-pointer">
                  +50rb
                </button>
                <button type="button" onclick="addNominal(100000)" class="px-2 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 transition cursor-pointer">
                  +100rb
                </button>
              </div>
            </div>

            <!-- Kembalian Display -->
            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200 mt-3 flex items-center justify-between">
              <span class="text-xs font-semibold text-slate-600">Kembalian:</span>
              <span id="display-kembalian" class="text-sm font-bold text-slate-500">Rp 0</span>
            </div>

            <!-- Catatan Tambahan (Opsional) -->
            <div class="mt-3">
              <input 
                type="text" 
                name="catatan" 
                placeholder="Catatan transaksi (opsional)..." 
                class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-primary-500"
              >
            </div>

            <!-- Tombol Bayar -->
            <button 
              type="submit" 
              id="btn-submit-order"
              class="w-full mt-4 py-3.5 px-4 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm shadow-md shadow-primary-500/25 transition cursor-pointer flex items-center justify-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
              <span>Selesaikan Transaksi & Cetak Struk</span>
            </button>
          </form>

        </div>

      </div>
    </div>

  </div>

</div>

<!-- Modal Scanner Kamera Barcode -->
<div id="modal-scanner" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 p-4 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in zoom-in duration-150">
    
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2.5">
        <span class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </span>
        <div>
          <h3 class="text-base font-bold text-slate-900">Scan Barcode Kamera</h3>
          <p class="text-[11px] text-slate-500">Arahkan kamera ke kode barcode kemasan</p>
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

    <div>
      <select id="camera-select" onchange="switchCamera(this.value)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
        <option value="">Memuat kamera...</option>
      </select>
    </div>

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

    <div id="scanner-feedback" class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-600 min-h-[44px] flex items-center justify-center">
      <span>Siap memindai barcode...</span>
    </div>

    <div class="flex items-center justify-between pt-1">
      <span class="text-[11px] text-slate-400">Otomatis masuk keranjang jika terdaftar</span>
      <button 
        type="button" 
        onclick="closeScannerModal()" 
        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition cursor-pointer"
      >
        Tutup Kamera
      </button>
    </div>

  </div>
</div>

<!-- Modal Buka Shift Kasir -->
<div id="modal-buka-shift" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in zoom-in duration-150">
    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
      <h3 class="text-base font-bold text-slate-900">Buka Shift Kasir</h3>
      <button type="button" onclick="closeBukaShiftModal()" class="text-slate-400 hover:text-slate-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form method="post" action="{{ route('kasir.buka-shift') }}" class="space-y-4">
      @csrf
      <div>
        <label for="modal_awal" class="block text-xs font-semibold text-slate-700 mb-1.5">
          Modal Awal Uang Kembalian di Laci (Rp)
        </label>
        <input 
          type="number" 
          name="modal_awal" 
          id="modal_awal" 
          value="100000" 
          min="0" 
          required 
          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-primary-500"
        >
        <p class="text-[11px] text-slate-400 mt-1">Uang fisik yang dimasukkan ke laci saat mulai buka kasir.</p>
      </div>
      <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs transition cursor-pointer">
        Mulai Buka Shift Sekarang
      </button>
    </form>
  </div>
</div>

<!-- Modal Tutup Shift Kasir (Settlement) -->
@if ($activeShift)
<div id="modal-tutup-shift" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in zoom-in duration-150">
    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
      <div>
        <h3 class="text-base font-bold text-slate-900">Tutup Shift Kasir #{{ $activeShift->id }}</h3>
        <p class="text-xs text-slate-500">Rekapitulasi penjualan dan pencocokan uang fisik di laci</p>
      </div>
      <button type="button" onclick="closeTutupShiftModal()" class="text-slate-400 hover:text-slate-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Ringkasan Shift -->
    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 text-xs space-y-2">
      <div class="flex justify-between">
        <span class="text-slate-500">Modal Awal:</span>
        <span class="font-bold text-slate-800">Rp {{ number_format($activeShift->modal_awal, 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Penjualan Tunai:</span>
        <span class="font-bold text-slate-800">Rp {{ number_format($activeShift->total_penjualan_tunai, 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Penjualan Non-Tunai (QRIS/Transfer):</span>
        <span class="font-bold text-slate-800">Rp {{ number_format($activeShift->total_penjualan_non_tunai, 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Total Donasi Terkumpul:</span>
        <span class="font-bold text-emerald-600">Rp {{ number_format($activeShift->total_donasi, 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between border-t border-dashed border-slate-300 pt-2 font-bold text-slate-900">
        <span>Ekspektasi Uang Tunai di Laci:</span>
        @php
          $ekspektasiKas = $activeShift->modal_awal + $activeShift->total_penjualan_tunai + $activeShift->total_donasi;
        @endphp
        <span class="text-primary-600 text-sm">Rp {{ number_format($ekspektasiKas, 0, ',', '.') }}</span>
      </div>
    </div>

    <form method="post" action="{{ route('kasir.tutup-shift', $activeShift) }}" class="space-y-3">
      @csrf
      <div>
        <label for="uang_aktual_laci" class="block text-xs font-semibold text-slate-700 mb-1">
          Uang Fisik Dihitung di Laci (Rp) <span class="text-rose-500">*</span>
        </label>
        <input 
          type="number" 
          name="uang_aktual_laci" 
          id="uang_aktual_laci" 
          min="0" 
          required 
          placeholder="Hitung uang di laci dan masukkan di sini..." 
          oninput="checkShiftDifference(this.value, {{ $ekspektasiKas }})"
          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-primary-500"
        >
        <div id="diff-status" class="text-xs font-bold mt-1.5 hidden"></div>
      </div>

      <div>
        <label for="shift_catatan" class="block text-xs font-semibold text-slate-700 mb-1">
          Catatan Shift (Opsional)
        </label>
        <input 
          type="text" 
          name="catatan" 
          id="shift_catatan" 
          placeholder="Misal: Uang receh 200 habis..." 
          class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-primary-500"
        >
      </div>

      <div class="flex items-center justify-end gap-2 pt-2">
        <button type="button" onclick="closeTutupShiftModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
          Batal
        </button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-black text-white font-bold text-xs transition cursor-pointer">
          Tutup Shift Sekarang
        </button>
      </div>
    </form>
  </div>
</div>
@endif

<!-- Modal Antrean Ditahan (Hold Carts) -->
<div id="modal-held-carts" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in zoom-in duration-150">
    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
      <div>
        <h3 class="text-base font-bold text-slate-900">Daftar Antrean Ditahan</h3>
        <p class="text-xs text-slate-500">Pilih antrean untuk melanjutkan transaksi</p>
      </div>
      <button type="button" onclick="closeHeldCartsModal()" class="text-slate-400 hover:text-slate-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <div class="max-h-[300px] overflow-y-auto divide-y divide-slate-100">
      @forelse ($heldCarts as $hc)
        <div class="py-3 flex items-center justify-between gap-3">
          <div>
            <p class="text-xs font-bold text-slate-900">{{ $hc->nama_pelanggan }}</p>
            <p class="text-[11px] text-slate-500">
              {{ count($hc->cart_items) }} macam barang &bull; {{ $hc->created_at->format('H:i') }} WIB
            </p>
          </div>
          <div class="flex items-center gap-1.5">
            <button 
              type="button" 
              onclick="restoreHeldCart({{ $hc->id }})" 
              class="px-3 py-1.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs transition cursor-pointer"
            >
              Lanjutkan
            </button>
            <button 
              type="button" 
              onclick="deleteHeldCart({{ $hc->id }})" 
              class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer"
              title="Hapus Antrean"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
          </div>
        </div>
      @empty
        <div class="py-8 text-center text-slate-400 text-xs">
          Tidak ada antrean yang sedang ditahan.
        </div>
      @endforelse
    </div>

    <div class="flex items-center justify-end pt-1">
      <button type="button" onclick="closeHeldCartsModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition cursor-pointer">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- Toast Floating Notifikasi Scan -->
<div id="scan-toast" class="hidden fixed bottom-6 right-6 z-50 p-4 rounded-2xl shadow-xl border text-xs font-semibold flex items-center gap-3 transition transform duration-200 max-w-sm">
  <span id="scan-toast-icon" class="w-7 h-7 rounded-xl flex items-center justify-center shrink-0"></span>
  <span id="scan-toast-msg" class="flex-1"></span>
</div>

<!-- Modal Struk Transaksi Sukses -->
@if ($transaksiTerbaru)
<div id="modal-struk" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in zoom-in duration-200">
    <div class="text-center">
      <span class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
      </span>
      <h3 class="text-lg font-bold text-slate-900">Pembayaran Berhasil!</h3>
      <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $transaksiTerbaru->nomor_transaksi }}</p>
    </div>

    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs space-y-2 font-mono">
      <div class="flex justify-between font-bold text-slate-800 border-b border-dashed border-slate-300 pb-2">
        <span>Total Belanja</span>
        <span>Rp {{ number_format($transaksiTerbaru->total_harga, 0, ',', '.') }}</span>
      </div>
      @if ($transaksiTerbaru->diskon > 0)
        <div class="flex justify-between text-rose-600">
          <span>Potongan Diskon</span>
          <span>- Rp {{ number_format($transaksiTerbaru->diskon, 0, ',', '.') }}</span>
        </div>
      @endif
      @if ($transaksiTerbaru->donasi > 0)
        <div class="flex justify-between text-indigo-600">
          <span>Donasi Kembalian</span>
          <span>+ Rp {{ number_format($transaksiTerbaru->donasi, 0, ',', '.') }}</span>
        </div>
      @endif
      <div class="flex justify-between text-slate-600">
        <span>Uang Diterima</span>
        <span>Rp {{ number_format($transaksiTerbaru->bayar, 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between font-bold text-emerald-600 pt-1 border-t border-dotted border-slate-300">
        <span>Kembalian</span>
        <span>Rp {{ number_format($transaksiTerbaru->kembalian, 0, ',', '.') }}</span>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-2 pt-2">
      <a 
        href="{{ route('kasir.struk', $transaksiTerbaru) }}" 
        target="_blank" 
        class="py-2.5 px-3 rounded-xl bg-slate-900 text-white font-semibold text-xs text-center hover:bg-slate-800 transition flex items-center justify-center gap-1.5"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        Cetak Struk
      </a>
      <button 
        type="button" 
        onclick="document.getElementById('modal-struk').remove()" 
        class="py-2.5 px-3 rounded-xl border border-slate-300 font-semibold text-xs text-slate-700 text-center hover:bg-slate-100 transition cursor-pointer"
      >
        Transaksi Baru
      </button>
    </div>
  </div>
</div>
@endif

<script>
  let cart = [];
  let html5QrCode = null;
  let lastScannedCode = '';
  let lastScannedTime = 0;

  function playBeep() {
    try {
      const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      const osc = audioCtx.createOscillator();
      const gain = audioCtx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(880, audioCtx.currentTime);
      gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.12);
      osc.connect(gain);
      gain.connect(audioCtx.destination);
      osc.start();
      osc.stop(audioCtx.currentTime + 0.12);
    } catch (e) {}
  }

  function showScanToast(message, isSuccess = true) {
    const toast = document.getElementById('scan-toast');
    const msg = document.getElementById('scan-toast-msg');
    const icon = document.getElementById('scan-toast-icon');

    msg.innerText = message;
    if (isSuccess) {
      toast.className = 'fixed bottom-6 right-6 z-50 p-4 rounded-2xl shadow-xl border bg-emerald-50 border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-3 transition transform duration-200 max-w-sm';
      icon.className = 'w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0';
      icon.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
    } else {
      toast.className = 'fixed bottom-6 right-6 z-50 p-4 rounded-2xl shadow-xl border bg-rose-50 border-rose-200 text-rose-900 text-xs font-semibold flex items-center gap-3 transition transform duration-200 max-w-sm';
      icon.className = 'w-7 h-7 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0';
      icon.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
    }

    toast.classList.remove('hidden');
    setTimeout(() => {
      toast.classList.add('hidden');
    }, 3000);
  }

  function lookupAndAddToCart(barcode) {
    const code = barcode.trim();
    if (!code) return;

    fetch(`/kasir/barcode/${encodeURIComponent(code)}`)
      .then(res => res.json())
      .then(res => {
        if (res.success && res.barang) {
          playBeep();
          const b = res.barang;
          addToCart(b.id, b.nama, b.harga, b.stok);
          showScanToast(`Berhasil menambahkan: ${b.nama}`);

          const feedback = document.getElementById('scanner-feedback');
          if (feedback) {
            feedback.innerHTML = `<span class="text-emerald-600 font-bold">Terpindai: ${b.nama} (${formatRupiah(b.harga)})</span>`;
          }
        } else {
          showScanToast(res.message || 'Barang tidak ditemukan', false);
          const feedback = document.getElementById('scanner-feedback');
          if (feedback) {
            feedback.innerHTML = `<span class="text-rose-500 font-bold">${res.message || 'Barang tidak ditemukan'}</span>`;
          }
        }
      })
      .catch(err => {
        showScanToast('Gagal menghubungi server', false);
      });
  }

  function addQuickBag(bagCode) {
    lookupAndAddToCart(bagCode);
  }

  function openScannerModal() {
    const modal = document.getElementById('modal-scanner');
    modal.classList.remove('hidden');

    const feedback = document.getElementById('scanner-feedback');
    feedback.innerText = 'Menghubungkan kamera...';

    if (!html5QrCode) {
      html5QrCode = new Html5Qrcode("camera-preview");
    }

    Html5Qrcode.getCameras().then(devices => {
      const select = document.getElementById('camera-select');
      select.innerHTML = '';
      if (devices && devices.length) {
        devices.forEach(device => {
          const opt = document.createElement('option');
          opt.value = device.id;
          opt.text = device.label || `Kamera ${select.length + 1}`;
          select.appendChild(opt);
        });

        const selectedCam = devices[devices.length - 1].id;
        select.value = selectedCam;
        startCameraScanner(selectedCam);
      } else {
        feedback.innerText = 'Tidak ada perangkat kamera yang terdeteksi.';
      }
    }).catch(err => {
      feedback.innerText = 'Izin kamera ditolak atau kamera tidak tersedia.';
    });
  }

  function startCameraScanner(cameraId) {
    const config = {
      fps: 15,
      qrbox: { width: 260, height: 140 },
      aspectRatio: 1.333334
    };

    html5QrCode.start(
      cameraId,
      config,
      (decodedText, decodedResult) => {
        const now = Date.now();
        if (decodedText === lastScannedCode && (now - lastScannedTime) < 1800) {
          return;
        }
        lastScannedCode = decodedText;
        lastScannedTime = now;

        lookupAndAddToCart(decodedText);
      },
      (errorMessage) => {}
    ).then(() => {
      document.getElementById('scanner-feedback').innerText = 'Kamera aktif. Dekatkan barcode produk...';
    }).catch(err => {
      document.getElementById('scanner-feedback').innerText = 'Gagal memulai kamera: ' + err;
    });
  }

  function switchCamera(cameraId) {
    if (html5QrCode && html5QrCode.isScanning) {
      html5QrCode.stop().then(() => {
        startCameraScanner(cameraId);
      });
    } else {
      startCameraScanner(cameraId);
    }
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

  // Shift & Hold Modals
  function openBukaShiftModal() {
    document.getElementById('modal-buka-shift').classList.remove('hidden');
  }

  function closeBukaShiftModal() {
    document.getElementById('modal-buka-shift').classList.add('hidden');
  }

  function openTutupShiftModal() {
    const el = document.getElementById('modal-tutup-shift');
    if (el) el.classList.remove('hidden');
  }

  function closeTutupShiftModal() {
    const el = document.getElementById('modal-tutup-shift');
    if (el) el.classList.add('hidden');
  }

  function openHeldCartsModal() {
    document.getElementById('modal-held-carts').classList.remove('hidden');
  }

  function closeHeldCartsModal() {
    document.getElementById('modal-held-carts').classList.add('hidden');
  }

  function checkShiftDifference(actual, expected) {
    const status = document.getElementById('diff-status');
    const val = Number(actual) || 0;
    const diff = val - expected;

    status.classList.remove('hidden');
    if (diff === 0) {
      status.innerText = 'Uang di laci klop / seimbang!';
      status.className = 'text-xs font-bold text-emerald-600 mt-1.5';
    } else if (diff > 0) {
      status.innerText = 'Uang lebih Rp ' + Number(diff).toLocaleString('id-ID');
      status.className = 'text-xs font-bold text-blue-600 mt-1.5';
    } else {
      status.innerText = 'Uang kurang (selisih minus) Rp ' + Number(Math.abs(diff)).toLocaleString('id-ID');
      status.className = 'text-xs font-bold text-rose-600 mt-1.5';
    }
  }

  function holdCurrentCart() {
    if (cart.length === 0) {
      alert('Keranjang belanja masih kosong, tidak ada antrean untuk ditahan.');
      return;
    }

    const nama = prompt('Masukkan nama pelanggan / no antrean:', 'Pelanggan #' + Math.floor(Math.random() * 900 + 100));
    if (nama === null) return;

    fetch('{{ route("kasir.hold-cart") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({
        nama_pelanggan: nama,
        cart_items: cart
      })
    })
    .then(res => res.json())
    .then(res => {
      if (res.success) {
        showScanToast(`Antrean ${nama} berhasil ditahan.`);
        cart = [];
        renderCart();
        window.location.reload();
      }
    });
  }

  function restoreHeldCart(id) {
    fetch(`/kasir/resume-cart/${id}`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(res => res.json())
    .then(res => {
      if (res.success && res.cart_items) {
        cart = res.cart_items;
        renderCart();
        closeHeldCartsModal();
        showScanToast('Antrean berhasil dimuat ke keranjang.');
        window.location.reload();
      }
    });
  }

  function deleteHeldCart(id) {
    if (!confirm('Hapus antrean ini?')) return;
    fetch(`/kasir/hold-cart/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(res => res.json())
    .then(res => {
      if (res.success) {
        window.location.reload();
      }
    });
  }

  let barcodeBuffer = '';
  let barcodeTimer = null;

  window.addEventListener('keydown', function(e) {
    const targetTag = e.target.tagName.toLowerCase();
    const isInput = targetTag === 'input' || targetTag === 'textarea';
    const isManualField = isInput && e.target.id !== 'pos-search';

    if (isManualField) return;

    if (e.key === 'Enter') {
      if (barcodeBuffer.length >= 3) {
        e.preventDefault();
        clearTimeout(searchTimeout);
        lookupAndAddToCart(barcodeBuffer);
        barcodeBuffer = '';
        if (isInput && e.target.id === 'pos-search') {
          e.target.value = '';
        }
      }
      return;
    }

    if (e.key.length === 1 && !e.ctrlKey && !e.altKey && !e.metaKey) {
      barcodeBuffer += e.key;
      clearTimeout(barcodeTimer);
      barcodeTimer = setTimeout(() => {
        barcodeBuffer = '';
      }, 80);
    }
  });

  document.getElementById('pos-search').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
      const val = this.value.trim();
      if (val.length >= 3) {
        e.preventDefault();
        clearTimeout(searchTimeout);
        lookupAndAddToCart(val);
        this.value = '';
        barcodeBuffer = '';
      }
    }
  });

  function formatRupiah(num) {
    return 'Rp ' + Number(num).toLocaleString('id-ID');
  }

  function addToCart(id, nama, harga, stok) {
    if (stok <= 0) {
      alert('Maaf, stok barang ini sudah habis!');
      return;
    }

    const existing = cart.find(item => item.id === id);
    if (existing) {
      if (existing.qty + 1 > stok) {
        alert('Tidak bisa menambah, stok maksimal tercapai (' + stok + ' unit).');
        return;
      }
      existing.qty++;
    } else {
      cart.push({ id, nama, harga, stok, qty: 1 });
    }

    renderCart();
  }

  function updateQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (!item) return;

    const newQty = item.qty + delta;
    if (newQty <= 0) {
      removeFromCart(id);
      return;
    }

    if (newQty > item.stok) {
      alert('Stok maksimal hanya ' + item.stok + ' unit.');
      return;
    }

    item.qty = newQty;
    renderCart();
  }

  function removeFromCart(id) {
    cart = cart.filter(i => i.id !== id);
    renderCart();
  }

  function clearCart() {
    if (cart.length === 0) return;
    if (confirm('Kosongkan keranjang belanja?')) {
      cart = [];
      renderCart();
    }
  }

  function renderCart() {
    const itemsContainer = document.getElementById('cart-items');
    const emptyNotice = document.getElementById('cart-empty');
    const summarySection = document.getElementById('cart-summary');
    const hiddenInputs = document.getElementById('hidden-cart-inputs');

    itemsContainer.innerHTML = '';
    hiddenInputs.innerHTML = '';

    if (cart.length === 0) {
      emptyNotice.classList.remove('hidden');
      summarySection.classList.add('hidden');
      return;
    }

    emptyNotice.classList.add('hidden');
    summarySection.classList.remove('hidden');

    let totalQty = 0;
    let subtotal = 0;

    cart.forEach((item, index) => {
      const itemSubtotal = item.harga * item.qty;
      totalQty += item.qty;
      subtotal += itemSubtotal;

      const row = document.createElement('div');
      row.className = 'py-2 flex items-center justify-between gap-2';
      row.innerHTML = `
        <div class="flex-1 min-w-0">
          <p class="text-xs font-semibold text-slate-800 truncate">${item.nama}</p>
          <p class="text-[11px] text-slate-500">${formatRupiah(item.harga)} &times; ${item.qty} = <span class="font-bold text-slate-700">${formatRupiah(itemSubtotal)}</span></p>
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
          <button type="button" onclick="updateQty(${item.id}, -1)" class="w-6 h-6 rounded-md border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center cursor-pointer">-</button>
          <span class="w-6 text-center text-xs font-bold text-slate-800">${item.qty}</span>
          <button type="button" onclick="updateQty(${item.id}, 1)" class="w-6 h-6 rounded-md border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center cursor-pointer">+</button>
          <button type="button" onclick="removeFromCart(${item.id})" class="text-slate-400 hover:text-rose-500 p-1 transition cursor-pointer" title="Hapus">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
          </button>
        </div>
      `;
      itemsContainer.appendChild(row);

      const inputId = document.createElement('input');
      inputId.type = 'hidden';
      inputId.name = `items[${index}][id]`;
      inputId.value = item.id;

      const inputQty = document.createElement('input');
      inputQty.type = 'hidden';
      inputQty.name = `items[${index}][jumlah]`;
      inputQty.value = item.qty;

      hiddenInputs.appendChild(inputId);
      hiddenInputs.appendChild(inputQty);
    });

    document.getElementById('summary-total-qty').innerText = totalQty;
    document.getElementById('summary-subtotal').innerText = formatRupiah(subtotal);

    recalculateAll();
  }

  function getRawSubtotal() {
    return cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
  }

  function recalculateAll() {
    const subtotal = getRawSubtotal();
    const diskonInput = document.getElementById('diskon');
    const donasiInput = document.getElementById('donasi');
    const bayarInput = document.getElementById('bayar');
    const display = document.getElementById('display-kembalian');

    let diskon = Number(diskonInput.value) || 0;
    if (diskon > subtotal) {
      diskon = subtotal;
      diskonInput.value = diskon;
    }

    const donasi = Number(donasiInput.value) || 0;
    const totalTagihan = Math.max(0, subtotal - diskon) + donasi;

    document.getElementById('summary-total-harga').innerText = formatRupiah(totalTagihan);

    const bayar = Number(bayarInput.value) || 0;

    if (bayar >= totalTagihan) {
      const kembalian = bayar - totalTagihan;
      display.innerText = formatRupiah(kembalian);
      display.className = 'text-sm font-bold text-emerald-600';
    } else {
      const kurang = totalTagihan - bayar;
      display.innerText = 'Kurang ' + formatRupiah(kurang);
      display.className = 'text-xs font-bold text-rose-500';
    }
  }

  function toggleDonasiCheckbox(checked) {
    const subtotal = getRawSubtotal();
    const diskon = Number(document.getElementById('diskon').value) || 0;
    const tagihanAwal = Math.max(0, subtotal - diskon);

    if (checked) {
      const sisaRatusan = tagihanAwal % 1000;
      if (sisaRatusan > 0) {
        const donasi = 1000 - sisaRatusan;
        document.getElementById('donasi').value = donasi;
      } else {
        document.getElementById('donasi').value = 500;
      }
    } else {
      document.getElementById('donasi').value = 0;
    }

    recalculateAll();
  }

  function setNominalPas() {
    const subtotal = getRawSubtotal();
    const diskon = Number(document.getElementById('diskon').value) || 0;
    const donasi = Number(document.getElementById('donasi').value) || 0;
    const total = Math.max(0, subtotal - diskon) + donasi;

    document.getElementById('bayar').value = total;
    recalculateAll();
  }

  function addNominal(amount) {
    const bayarInput = document.getElementById('bayar');
    const current = Number(bayarInput.value) || 0;
    bayarInput.value = current + amount;
    recalculateAll();
  }

  function updatePaymentMode(mode) {
    if (mode === 'QRIS' || mode === 'Debit' || mode === 'Transfer') {
      setNominalPas();
    }
  }

  function validateCheckout(event) {
    if (cart.length === 0) {
      alert('Keranjang belanja masih kosong!');
      event.preventDefault();
      return false;
    }

    const subtotal = getRawSubtotal();
    const diskon = Number(document.getElementById('diskon').value) || 0;
    const donasi = Number(document.getElementById('donasi').value) || 0;
    const total = Math.max(0, subtotal - diskon) + donasi;
    const bayar = Number(document.getElementById('bayar').value) || 0;

    if (bayar < total) {
      alert('Uang pembayaran masih kurang dari total belanja!');
      event.preventDefault();
      return false;
    }

    return true;
  }

  let searchTimeout = null;
  document.getElementById('pos-search').addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    const query = e.target.value.trim();
    searchTimeout = setTimeout(() => {
      const url = new URL(window.location.href);
      if (query) {
        url.searchParams.set('q', query);
      } else {
        url.searchParams.delete('q');
      }
      url.searchParams.delete('page');
      window.location.href = url.toString();
    }, 500);
  });
</script>
@endsection
