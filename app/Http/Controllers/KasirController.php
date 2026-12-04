<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\HoldCart;
use App\Models\Shift;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = trim((string) $request->query('kategori'));

        $barangs = Barang::query()
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%")
            ))
            ->when($kategori !== '' && $kategori !== 'Semua', fn ($w) => $w->where('kategori', $kategori))
            ->orderByRaw('CASE WHEN stok > 0 THEN 0 ELSE 1 END')
            ->orderBy('nama')
            ->paginate(16)
            ->withQueryString();

        $kategoris = Barang::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori');

        $activeShift = Shift::where('user_id', Auth::id())
            ->where('status', 'buka')
            ->latest('id')
            ->first();

        $heldCarts = HoldCart::where('user_id', Auth::id())
            ->latest('id')
            ->get();

        $transaksiTerbaru = null;
        if (session('transaksi_id')) {
            $transaksiTerbaru = Transaksi::with(['details', 'shift'])->find(session('transaksi_id'));
        }

        return view('kasir.index', compact(
            'barangs',
            'kategoris',
            'q',
            'kategori',
            'transaksiTerbaru',
            'activeShift',
            'heldCarts'
        ));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));

        if ($q === '') {
            return response()->json([]);
        }

        $items = Barang::query()
            ->where('nama', 'like', "%{$q}%")
            ->orWhere('kode', 'like', "%{$q}%")
            ->limit(10)
            ->get(['id', 'kode', 'nama', 'kategori', 'harga', 'harga_modal', 'stok']);

        return response()->json($items);
    }

    public function barcode(Request $request, string $kode)
    {
        $kode = trim($kode);
        $stripped = ltrim($kode, '0');
        $candidates = array_values(array_unique(array_filter([
            $kode,
            $stripped,
            $stripped !== '' ? '0' . $stripped : null,
            $stripped !== '' ? '00' . $stripped : null,
        ])));

        $barang = Barang::whereIn('kode', $candidates)
            ->first(['id', 'kode', 'nama', 'kategori', 'harga', 'harga_modal', 'stok']);

        if (! $barang) {
            return response()->json([
                'success' => false,
                'message' => "Barang dengan barcode '{$kode}' tidak ditemukan.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'barang'  => $barang,
        ]);
    }

    public function proses(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.id'        => 'required|exists:barangs,id',
            'items.*.jumlah'    => 'required|integer|min:1',
            'bayar'             => 'required|integer|min:0',
            'diskon'            => 'nullable|integer|min:0',
            'donasi'            => 'nullable|integer|min:0',
            'metode_pembayaran' => 'nullable|string|max:30',
            'catatan'           => 'nullable|string|max:255',
        ]);

        $itemInputs = collect($request->input('items'))->keyBy('id');
        $barangIds = $itemInputs->keys();

        try {
            $transaksi = DB::transaction(function () use ($itemInputs, $barangIds, $request) {
                $barangs = Barang::whereIn('id', $barangIds)->lockForUpdate()->get()->keyBy('id');

                $subtotalKotor = 0;
                $totalHargaModal = 0;
                $detailData = [];

                foreach ($itemInputs as $id => $input) {
                    $barang = $barangs->get($id);
                    $jumlah = (int) $input['jumlah'];

                    if (! $barang) {
                        throw ValidationException::withMessages([
                            'items' => "Barang dengan ID {$id} tidak ditemukan.",
                        ]);
                    }

                    if ($barang->stok < $jumlah) {
                        throw ValidationException::withMessages([
                            'items' => "Stok untuk '{$barang->nama}' tidak mencukupi (Tersedia: {$barang->stok}, Diminta: {$jumlah}).",
                        ]);
                    }

                    $subtotal = $barang->harga * $jumlah;
                    $subtotalKotor += $subtotal;
                    $totalHargaModal += ($barang->harga_modal ?? 0) * $jumlah;

                    $detailData[] = [
                        'barang_id'    => $barang->id,
                        'nama_barang'  => $barang->nama,
                        'harga_satuan' => $barang->harga,
                        'harga_modal'  => $barang->harga_modal ?? 0,
                        'jumlah'       => $jumlah,
                        'subtotal'     => $subtotal,
                    ];
                }

                $diskon = (int) $request->input('diskon', 0);
                $diskon = min($diskon, $subtotalKotor);

                $donasi = (int) $request->input('donasi', 0);

                $totalAkhir = max(0, $subtotalKotor - $diskon) + $donasi;
                $bayar = (int) $request->input('bayar');

                if ($bayar < $totalAkhir) {
                    throw ValidationException::withMessages([
                        'bayar' => "Uang pembayaran kurang. Total Tagihan: Rp " . number_format($totalAkhir, 0, ',', '.') . ", dibayar: Rp " . number_format($bayar, 0, ',', '.'),
                    ]);
                }

                $kembalian = $bayar - $totalAkhir;
                $labaBersih = ($subtotalKotor - $diskon) - $totalHargaModal;

                $prefix = 'TRX-' . date('Ymd') . '-';
                $todayCount = Transaksi::whereDate('created_at', now()->toDateString())->count();
                $nomorTransaksi = $prefix . str_pad((string) ($todayCount + 1), 4, '0', STR_PAD_LEFT);

                while (Transaksi::where('nomor_transaksi', $nomorTransaksi)->exists()) {
                    $todayCount++;
                    $nomorTransaksi = $prefix . str_pad((string) ($todayCount + 1), 4, '0', STR_PAD_LEFT);
                }

                $activeShift = Shift::where('user_id', Auth::id())
                    ->where('status', 'buka')
                    ->latest('id')
                    ->first();

                $trx = Transaksi::create([
                    'shift_id'          => $activeShift?->id,
                    'nomor_transaksi'   => $nomorTransaksi,
                    'total_harga'       => $totalAkhir,
                    'diskon'            => $diskon,
                    'bayar'             => $bayar,
                    'kembalian'         => $kembalian,
                    'donasi'            => $donasi,
                    'laba_bersih'       => $labaBersih,
                    'metode_pembayaran' => $request->input('metode_pembayaran', 'Tunai') ?: 'Tunai',
                    'catatan'           => $request->input('catatan'),
                    'user_id'           => Auth::id(),
                ]);

                foreach ($detailData as $data) {
                    $data['transaksi_id'] = $trx->id;
                    TransaksiDetail::create($data);

                    Barang::where('id', $data['barang_id'])->decrement('stok', $data['jumlah']);
                }

                if ($activeShift) {
                    $metode = $trx->metode_pembayaran;
                    $nominalNetto = max(0, $subtotalKotor - $diskon);

                    if ($metode === 'Tunai') {
                        $activeShift->increment('total_penjualan_tunai', $nominalNetto);
                    } else {
                        $activeShift->increment('total_penjualan_non_tunai', $nominalNetto);
                    }

                    if ($donasi > 0) {
                        $activeShift->increment('total_donasi', $donasi);
                    }
                }

                return $trx;
            });
        } catch (ValidationException $e) {
            return back()->withInput()->withErrors($e->errors());
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'error' => 'Gagal memproses transaksi: ' . $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('kasir.index')
            ->with('success', "Transaksi {$transaksi->nomor_transaksi} berhasil diproses!")
            ->with('transaksi_id', $transaksi->id);
    }

    public function riwayat(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $query = Transaksi::with(['user', 'details'])
            ->when($q !== '', fn ($w) => $w->where('nomor_transaksi', 'like', "%{$q}%"))
            ->when($dari, fn ($w) => $w->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn ($w) => $w->whereDate('created_at', '<=', $sampai));

        $statHariIni = [
            'total_omzet'     => (int) Transaksi::whereDate('created_at', now()->toDateString())->sum('total_harga'),
            'total_laba'      => (int) Transaksi::whereDate('created_at', now()->toDateString())->sum('laba_bersih'),
            'total_donasi'    => (int) Transaksi::whereDate('created_at', now()->toDateString())->sum('donasi'),
            'total_transaksi' => Transaksi::whereDate('created_at', now()->toDateString())->count(),
            'total_item'      => (int) TransaksiDetail::whereHas('transaksi', fn ($w) => $w->whereDate('created_at', now()->toDateString()))->sum('jumlah'),
        ];

        $transaksis = (clone $query)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('kasir.riwayat', compact('transaksis', 'statHariIni', 'q', 'dari', 'sampai'));
    }

    public function struk(Transaksi $transaksi)
    {
        $transaksi->load(['details', 'user', 'shift']);

        return view('kasir.struk', compact('transaksi'));
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            foreach ($transaksi->details as $detail) {
                if ($detail->barang_id) {
                    Barang::where('id', $detail->barang_id)->increment('stok', $detail->jumlah);
                }
            }
            $transaksi->delete();
        });

        return redirect()->route('kasir.riwayat')->with('success', 'Transaksi berhasil dibatalkan dan stok telah dikembalikan.');
    }

    public function bukaShift(Request $request)
    {
        $request->validate([
            'modal_awal' => 'required|integer|min:0',
        ]);

        $active = Shift::where('user_id', Auth::id())->where('status', 'buka')->first();
        if ($active) {
            return back()->withErrors(['error' => 'Anda masih memiliki shift yang sedang aktif.']);
        }

        Shift::create([
            'user_id'    => Auth::id(),
            'waktu_buka' => now(),
            'modal_awal' => (int) $request->input('modal_awal'),
            'status'     => 'buka',
        ]);

        return back()->with('success', 'Shift kasir berhasil dibuka dengan modal Rp ' . number_format($request->input('modal_awal'), 0, ',', '.'));
    }

    public function tutupShift(Request $request, Shift $shift)
    {
        if ($shift->user_id !== Auth::id() || $shift->status !== 'buka') {
            return back()->withErrors(['error' => 'Shift tidak valid atau sudah ditutup.']);
        }

        $request->validate([
            'uang_aktual_laci' => 'required|integer|min:0',
            'catatan'          => 'nullable|string|max:255',
        ]);

        $uangAktual = (int) $request->input('uang_aktual_laci');
        $ekspektasi = $shift->modal_awal + $shift->total_penjualan_tunai + $shift->total_donasi;
        $selisih = $uangAktual - $ekspektasi;

        $shift->update([
            'waktu_tutup'      => now(),
            'uang_aktual_laci' => $uangAktual,
            'selisih'          => $selisih,
            'status'           => 'tutup',
            'catatan'          => $request->input('catatan'),
        ]);

        $pesanSelisih = $selisih === 0 ? 'Saldo fisik laci klop (seimbang).' : ($selisih > 0 ? 'Selisih lebih Rp ' . number_format($selisih, 0, ',', '.') : 'Selisih kurang Rp ' . number_format(abs($selisih), 0, ',', '.'));

        return back()->with('success', "Shift kasir resmi ditutup. {$pesanSelisih}");
    }

    public function holdCart(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'nullable|string|max:50',
            'cart_items'     => 'required|array|min:1',
        ]);

        $count = HoldCart::where('user_id', Auth::id())->count();
        $nama = trim((string) $request->input('nama_pelanggan')) ?: 'Pelanggan Antrean #' . ($count + 1);

        $hold = HoldCart::create([
            'user_id'        => Auth::id(),
            'nama_pelanggan' => $nama,
            'cart_items'     => $request->input('cart_items'),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Keranjang {$nama} berhasil ditahan.",
            'hold'    => $hold,
        ]);
    }

    public function resumeCart(HoldCart $holdCart)
    {
        if ($holdCart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $items = $holdCart->cart_items;
        $holdCart->delete();

        return response()->json([
            'success'    => true,
            'cart_items' => $items,
        ]);
    }

    public function hapusHoldCart(HoldCart $holdCart)
    {
        if ($holdCart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $holdCart->delete();

        return response()->json([
            'success' => true,
        ]);
    }
}
