<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Struk #{{ $transaksi->nomor_transaksi }} - Katalogia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      body { background: white !important; padding: 0 !important; }
      .no-print { display: none !important; }
      .receipt-paper { box-shadow: none !important; border: none !important; width: 100% !important; max-width: 100% !important; margin: 0 !important; }
    }
  </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 flex flex-col items-center justify-center font-mono text-slate-800 text-xs">

  <div class="no-print mb-4 flex items-center gap-2">
    <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-sans font-semibold text-xs shadow-md hover:bg-slate-800 transition flex items-center gap-1.5 cursor-pointer">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
      Cetak Struk (Print)
    </button>
    <a href="{{ route('kasir.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-slate-700 font-sans font-semibold text-xs hover:bg-slate-50 transition">
      Kembali ke Kasir
    </a>
  </div>

  <div class="receipt-paper bg-white p-6 rounded-2xl shadow-xl border border-slate-200/80 w-full max-w-sm space-y-3">
    
    <div class="text-center pb-3 border-b border-dashed border-slate-300">
      <h1 class="text-base font-bold tracking-tight text-slate-900 uppercase">KATALOGIA MART</h1>
      <p class="text-[11px] text-slate-500 mt-0.5">Sistem Kasir & Ritel Modern</p>
      <p class="text-[11px] text-slate-500">Jl. Kampus Pemrograman No. 5</p>
      <p class="text-[11px] text-slate-500">Telp: 0812-3456-7890</p>
    </div>

    <div class="space-y-1 text-[11px] text-slate-600 pb-2 border-b border-dashed border-slate-300">
      <div class="flex justify-between">
        <span>No. Nota</span>
        <span class="font-bold text-slate-800">{{ $transaksi->nomor_transaksi }}</span>
      </div>
      <div class="flex justify-between">
        <span>Tanggal</span>
        <span>{{ $transaksi->created_at->format('d/m/Y H:i:s') }}</span>
      </div>
      <div class="flex justify-between">
        <span>Kasir</span>
        <span>{{ $transaksi->user->name ?? 'Kasir Utama' }}</span>
      </div>
      @if ($transaksi->shift_id)
        <div class="flex justify-between">
          <span>Shift</span>
          <span>Shift #{{ $transaksi->shift_id }}</span>
        </div>
      @endif
      <div class="flex justify-between">
        <span>Metode</span>
        <span class="font-semibold text-slate-800 uppercase">{{ $transaksi->metode_pembayaran }}</span>
      </div>
    </div>

    <div class="space-y-2 py-2 border-b border-dashed border-slate-300">
      @foreach ($transaksi->details as $item)
        <div>
          <p class="font-bold text-slate-800 text-[11px]">{{ $item->nama_barang }}</p>
          <div class="flex justify-between text-slate-600 text-[11px]">
            <span>{{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</span>
            <span class="font-semibold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
          </div>
        </div>
      @endforeach
    </div>

    <div class="space-y-1.5 text-[11px] pt-1">
      @php
        $subtotalKotor = $transaksi->details->sum('subtotal');
      @endphp

      @if ($transaksi->diskon > 0 || $transaksi->donasi > 0)
        <div class="flex justify-between text-slate-600">
          <span>Subtotal</span>
          <span>Rp {{ number_format($subtotalKotor, 0, ',', '.') }}</span>
        </div>
      @endif

      @if ($transaksi->diskon > 0)
        <div class="flex justify-between text-rose-600 font-medium">
          <span>Diskon Promosi</span>
          <span>- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
        </div>
      @endif

      @if ($transaksi->donasi > 0)
        <div class="flex justify-between text-emerald-600 font-medium">
          <span>Donasi Kembalian</span>
          <span>+ Rp {{ number_format($transaksi->donasi, 0, ',', '.') }}</span>
        </div>
      @endif

      <div class="flex justify-between font-bold text-slate-900 text-xs border-t border-dotted border-slate-300 pt-1">
        <span>TOTAL BELANJA</span>
        <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
      </div>
      
      <div class="flex justify-between text-slate-600">
        <span>BAYAR ({{ strtoupper($transaksi->metode_pembayaran) }})</span>
        <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
      </div>

      <div class="flex justify-between font-bold text-slate-900 border-t border-dotted border-slate-300 pt-1">
        <span>KEMBALIAN</span>
        <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
      </div>
    </div>

    @if ($transaksi->donasi > 0)
      <div class="p-2 rounded bg-emerald-50/70 border border-emerald-100 text-[10px] text-emerald-700 text-center">
        Terima kasih atas donasi sebesar Rp {{ number_format($transaksi->donasi, 0, ',', '.') }}. Donasi disalurkan melalui Lembaga Amal Peduli Kasih.
      </div>
    @endif

    @if ($transaksi->catatan)
      <div class="p-2 rounded bg-slate-50 text-[10px] text-slate-500 italic text-center">
        Catatan: {{ $transaksi->catatan }}
      </div>
    @endif

    <div class="text-center pt-4 border-t border-dashed border-slate-300 space-y-1 text-[10px] text-slate-500">
      <p class="font-bold uppercase tracking-wider text-slate-700">Terima Kasih Atas Kunjungan Anda</p>
      <p>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.</p>
      <p class="text-[9px] text-slate-400">Katalogia Point of Sale System</p>
    </div>

  </div>

</body>
</html>
