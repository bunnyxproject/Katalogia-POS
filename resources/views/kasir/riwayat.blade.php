@extends('layout')

@section('content')
<div class="space-y-6">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Transaksi Penjualan</h1>
      <p class="text-sm text-slate-500 mt-0.5">Daftar rekapan transaksi Katalogia, cetak ulang struk, pantau omzet, dan margin laba.</p>
    </div>
    <div class="flex items-center gap-2.5">
      <a href="{{ route('kasir.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm shadow-md shadow-primary-500/20 transition cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buka Kasir Baru
      </a>
    </div>
  </div>

  <!-- Metric Stat Cards Hari Ini -->
  <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Omzet Hari Ini</span>
        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold text-emerald-600 mt-2">Rp {{ number_format($statHariIni['total_omzet'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Penjualan per {{ date('d M Y') }}</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Laba Bersih Toko</span>
        <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold text-teal-600 mt-2">Rp {{ number_format($statHariIni['total_laba'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Setelah dikurangi modal</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Donasi Konsumen</span>
        <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold text-indigo-600 mt-2">Rp {{ number_format($statHariIni['total_donasi'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Peduli Amal Ritel</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Transaksi Selesai</span>
        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-2">{{ number_format($statHariIni['total_transaksi'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Nota belanja</p>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs col-span-2 lg:col-span-1">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Unit Terjual</span>
        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        </span>
      </div>
      <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-2">{{ number_format($statHariIni['total_item'], 0, ',', '.') }}</h3>
      <p class="text-xs text-slate-400 mt-0.5">Barang keluar</p>
    </div>
  </div>

  <!-- Filter & Pencarian -->
  <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
    <form method="get" action="{{ route('kasir.riwayat') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
      
      <!-- Nomor Transaksi Search -->
      <div class="lg:col-span-5 relative">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <input 
          type="search" 
          name="q" 
          value="{{ $q }}" 
          placeholder="Cari nomor nota TRX..." 
          class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 shadow-2xs"
        >
      </div>

      <!-- Tanggal Dari -->
      <div class="lg:col-span-3">
        <input 
          type="date" 
          name="dari" 
          value="{{ $dari }}" 
          title="Dari tanggal"
          class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white"
        >
      </div>

      <!-- Tanggal Sampai -->
      <div class="lg:col-span-3">
        <input 
          type="date" 
          name="sampai" 
          value="{{ $sampai }}" 
          title="Sampai tanggal"
          class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white"
        >
      </div>

      <!-- Submit Filter -->
      <div class="lg:col-span-1">
        <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-sm transition cursor-pointer flex items-center justify-center">
          Filter
        </button>
      </div>

    </form>
  </div>

  <!-- Table Container -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-3.5 px-4 sm:px-6">No. Transaksi</th>
            <th class="py-3.5 px-4 sm:px-6">Waktu</th>
            <th class="py-3.5 px-4 sm:px-6">Kasir / Shift</th>
            <th class="py-3.5 px-4 sm:px-6">Rincian Belanja</th>
            <th class="py-3.5 px-4 sm:px-6 text-right">Total Tagihan</th>
            <th class="py-3.5 px-4 sm:px-6 text-right">Laba Bersih</th>
            <th class="py-3.5 px-4 sm:px-6 text-center">Metode</th>
            <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($transaksis as $t)
            <tr class="hover:bg-slate-50/70 transition">
              <td class="py-3.5 px-4 sm:px-6 font-mono text-xs font-bold text-slate-800 whitespace-nowrap">
                <a href="{{ route('kasir.struk', $t) }}" target="_blank" class="text-primary-600 hover:underline">
                  {{ $t->nomor_transaksi }}
                </a>
                <div class="flex items-center gap-1 mt-0.5">
                  @if ($t->diskon > 0)
                    <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-semibold bg-rose-50 text-rose-600 border border-rose-200">
                      Diskon -Rp {{ number_format($t->diskon, 0, ',', '.') }}
                    </span>
                  @endif
                  @if ($t->donasi > 0)
                    <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-600 border border-indigo-200">
                      Donasi +Rp {{ number_format($t->donasi, 0, ',', '.') }}
                    </span>
                  @endif
                </div>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-xs text-slate-500 whitespace-nowrap">
                {{ $t->created_at->format('d/m/Y H:i') }}
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-xs text-slate-700 whitespace-nowrap">
                <div>{{ $t->user->name ?? 'Kasir' }}</div>
                @if ($t->shift_id)
                  <span class="text-[10px] text-slate-400 font-mono">Shift #{{ $t->shift_id }}</span>
                @endif
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-xs text-slate-600">
                <div class="max-w-xs truncate">
                  @php
                    $detailNames = $t->details->map(fn($d) => $d->nama_barang . ' (' . $d->jumlah . ')')->implode(', ');
                  @endphp
                  {{ $detailNames }}
                </div>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                <span class="font-bold text-slate-900 text-sm">
                  Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                </span>
                <div class="text-[10px] text-slate-400">
                  Bayar: Rp {{ number_format($t->bayar, 0, ',', '.') }}
                </div>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                <span class="font-semibold text-teal-600 text-xs">
                  +Rp {{ number_format($t->laba_bersih, 0, ',', '.') }}
                </span>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-center whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $t->metode_pembayaran === 'Tunai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                  {{ $t->metode_pembayaran }}
                </span>
              </td>
              <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a 
                    href="{{ route('kasir.struk', $t) }}" 
                    target="_blank" 
                    title="Cetak Struk"
                    class="p-1.5 rounded-lg text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                  </a>
                  <form method="post" action="{{ route('kasir.destroy', $t) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini? Stok barang akan dikembalikan ke gudang.')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button 
                      type="submit" 
                      title="Batalkan & Kembalikan Stok"
                      class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-12 text-center text-slate-400 text-sm">
                Tidak ada riwayat transaksi penjualan yang ditemukan.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($transaksis->hasPages())
      <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
        <span class="text-xs text-slate-500">
          Menampilkan {{ $transaksis->firstItem() ?? 0 }} - {{ $transaksis->lastItem() ?? 0 }} dari {{ $transaksis->total() }} transaksi
        </span>
        <div class="flex items-center gap-1.5">
          @if ($transaksis->onFirstPage())
            <span class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-400 bg-slate-100 cursor-not-allowed">Sebelumnya</span>
          @else
            <a href="{{ $transaksis->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition">Sebelumnya</a>
          @endif

          @if ($transaksis->hasMorePages())
            <a href="{{ $transaksis->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition">Berikutnya</a>
          @else
            <span class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-400 bg-slate-100 cursor-not-allowed">Berikutnya</span>
          @endif
        </div>
      </div>
    @endif
  </div>

</div>
@endsection
