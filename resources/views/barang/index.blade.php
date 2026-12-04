@extends('layout')

@section('content')
<div class="space-y-6">

  <!-- Header & Action -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Katalog Data Barang</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola data inventaris produk, stok, dan harga toko.</p>
    </div>
    <div class="flex items-center gap-2.5">
      <a href="{{ route('kasir.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-primary-200 text-primary-700 bg-primary-50 hover:bg-primary-100 font-semibold text-sm transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        Buka Kasir POS
      </a>
      <a href="{{ route('barang.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm shadow-md shadow-primary-500/20 transition cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Barang
      </a>
    </div>
  </div>

  <!-- Metric Stat Cards -->
  <div class="grid grid-cols-2 lg:grid-cols-6 gap-3 sm:gap-4">
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Produk</span>
        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-2">{{ number_format($stat['produk'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Item terdaftar</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Stok</span>
        <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-2">{{ number_format($stat['stok'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Unit di gudang</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nilai Aset Jual</span>
        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
      </div>
      <h3 class="text-lg sm:text-xl font-bold text-emerald-600 mt-2">Rp {{ number_format($stat['nilai'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Valuasi omzet</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Potensi Laba</span>
        <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </span>
      </div>
      <h3 class="text-lg sm:text-xl font-bold text-teal-600 mt-2">Rp {{ number_format($stat['potensi_laba'] ?? 0, 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Margin kotor stok</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok Menipis</span>
        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold {{ $stat['menipis'] > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-2">{{ $stat['menipis'] }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">&lt; 10 unit</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok Habis</span>
        <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold {{ $stat['habis'] > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-2">{{ $stat['habis'] }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Perlu restock</p>
    </div>
  </div>

  <!-- Filters & Search Bar -->
  <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-3">
    <form method="get" action="{{ route('barang.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
      
      <!-- Search -->
      <div class="lg:col-span-5 relative">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <input 
          type="search" 
          name="q" 
          value="{{ $q }}" 
          placeholder="Cari nama atau kode barang..." 
          class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs"
        >
      </div>

      <!-- Kategori Filter -->
      <div class="lg:col-span-3">
        <select 
          name="kategori" 
          onchange="this.form.submit()" 
          class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white"
        >
          <option value="">Semua Kategori</option>
          @foreach ($kategoris as $kat)
            <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
          @endforeach
        </select>
      </div>

      <!-- Status Filter -->
      <div class="lg:col-span-2">
        <select 
          name="status" 
          onchange="this.form.submit()" 
          class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white"
        >
          <option value="">Status Stok</option>
          <option value="tersedia" {{ $status === 'tersedia' ? 'selected' : '' }}>Stok Aman (&ge;10)</option>
          <option value="menipis" {{ $status === 'menipis' ? 'selected' : '' }}>Menipis (&lt;10)</option>
          <option value="habis" {{ $status === 'habis' ? 'selected' : '' }}>Habis (0)</option>
        </select>
      </div>

      <!-- Sort -->
      <div class="lg:col-span-2">
        <select 
          name="sort" 
          onchange="this.form.submit()" 
          class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white"
        >
          <option value="nama_asc" {{ $sort === 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
          <option value="nama_desc" {{ $sort === 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
          <option value="harga_asc" {{ $sort === 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
          <option value="harga_desc" {{ $sort === 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
          <option value="stok_asc" {{ $sort === 'stok_asc' ? 'selected' : '' }}>Stok Tersedikit</option>
          <option value="stok_desc" {{ $sort === 'stok_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
          <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
        </select>
      </div>

    </form>
  </div>

  <!-- Table Container -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-3.5 px-4 sm:px-6">Kode Barcode</th>
            <th class="py-3.5 px-4 sm:px-6">Nama Produk</th>
            <th class="py-3.5 px-4 sm:px-6">Kategori</th>
            <th class="py-3.5 px-4 sm:px-6 text-right">Modal (HPP)</th>
            <th class="py-3.5 px-4 sm:px-6 text-right">Harga Jual</th>
            <th class="py-3.5 px-4 sm:px-6 text-right">Margin</th>
            <th class="py-3.5 px-4 sm:px-6 text-center">Stok</th>
            <th class="py-3.5 px-4 sm:px-6 text-center">Quick Stok</th>
            <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $b)
            <tr class="hover:bg-slate-50/70 transition">
              <td class="py-3.5 px-4 sm:px-6 font-mono text-xs text-slate-600 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded-md bg-slate-100 border border-slate-200">
                  {{ $b->kode }}
                </span>
              </td>
              <td class="py-3.5 px-4 sm:px-6 font-medium text-slate-900">
                {{ $b->nama }}
              </td>
              <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                  {{ $b->kategori ?? 'Umum' }}
                </span>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-slate-500 text-right whitespace-nowrap text-xs">
                Rp {{ number_format($b->harga_modal ?? 0, 0, ',', '.') }}
              </td>
              <td class="py-3.5 px-4 sm:px-6 font-semibold text-slate-900 text-right whitespace-nowrap">
                Rp {{ number_format($b->harga, 0, ',', '.') }}
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                <span class="font-semibold text-teal-600 text-xs">
                  +Rp {{ number_format(max(0, $b->harga - ($b->harga_modal ?? 0)), 0, ',', '.') }}
                </span>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-center whitespace-nowrap">
                @if ($b->stok <= 0)
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                    Habis (0)
                  </span>
                @elseif ($b->stok < 10)
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                    {{ $b->stok }} (Menipis)
                  </span>
                @else
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    {{ $b->stok }}
                  </span>
                @endif
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-center whitespace-nowrap">
                <div class="inline-flex items-center gap-1">
                  <!-- Kurang 1 -->
                  <form method="post" action="{{ route('barang.quick-stock', $b) }}" class="inline">
                    @csrf
                    <input type="hidden" name="aksi" value="kurang">
                    <input type="hidden" name="jumlah" value="1">
                    <button type="submit" title="Kurangi 1 unit" class="w-7 h-7 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs transition cursor-pointer" {{ $b->stok <= 0 ? 'disabled' : '' }}>
                      -1
                    </button>
                  </form>
                  <!-- Tambah 1 -->
                  <form method="post" action="{{ route('barang.quick-stock', $b) }}" class="inline">
                    @csrf
                    <input type="hidden" name="aksi" value="tambah">
                    <input type="hidden" name="jumlah" value="1">
                    <button type="submit" title="Tambah 1 unit" class="w-7 h-7 rounded-lg border border-slate-200 hover:border-slate-300 hover:bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs transition cursor-pointer">
                      +1
                    </button>
                  </form>
                  <!-- Tambah 5 -->
                  <form method="post" action="{{ route('barang.quick-stock', $b) }}" class="inline">
                    @csrf
                    <input type="hidden" name="aksi" value="tambah">
                    <input type="hidden" name="jumlah" value="5">
                    <button type="submit" title="Tambah 5 unit" class="w-7 h-7 rounded-lg border border-primary-200 bg-primary-50 hover:bg-primary-100 text-primary-700 flex items-center justify-center font-bold text-xs transition cursor-pointer">
                      +5
                    </button>
                  </form>
                </div>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-2">
                  <a href="{{ route('barang.edit', $b) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-primary-600 hover:bg-primary-50 transition" title="Ubah Data">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                  </a>
                  <form method="post" action="{{ route('barang.destroy', $b) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')" class="inline">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer" title="Hapus Barang">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="py-12 text-center text-slate-500">
                <div class="flex flex-col items-center justify-center">
                  <span class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                  </span>
                  <p class="font-medium text-slate-700">Tidak ada barang ditemukan</p>
                  <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter yang dipilih.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if ($items->hasPages())
      <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
        <div>
          Menampilkan <span class="font-semibold text-slate-700">{{ $items->firstItem() }}</span> - <span class="font-semibold text-slate-700">{{ $items->lastItem() }}</span> dari total <span class="font-semibold text-slate-700">{{ $items->total() }}</span> barang
        </div>
        <div class="flex items-center gap-1.5">
          @if ($items->onFirstPage())
            <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">&laquo; Sebelumnya</span>
          @else
            <a href="{{ $items->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-medium transition">&laquo; Sebelumnya</a>
          @endif

          <span class="px-3 py-1.5 rounded-lg bg-primary-600 text-white font-semibold">
            {{ $items->currentPage() }}
          </span>

          @if ($items->hasMorePages())
            <a href="{{ $items->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-medium transition">Berikutnya &raquo;</a>
          @else
            <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">Berikutnya &raquo;</span>
          @endif
        </div>
      </div>
    @endif

  </div>

</div>
@endsection
