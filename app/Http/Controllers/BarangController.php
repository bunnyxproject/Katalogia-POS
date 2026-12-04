<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = trim((string) $request->query('kategori'));
        $status = trim((string) $request->query('status'));
        $sort = trim((string) $request->query('sort', 'nama_asc'));

        $query = Barang::query()
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%")
            ))
            ->when($kategori !== '' && $kategori !== 'Semua', fn ($w) => $w->where('kategori', $kategori))
            ->when($status === 'menipis', fn ($w) => $w->where('stok', '>', 0)->where('stok', '<', 10))
            ->when($status === 'habis', fn ($w) => $w->where('stok', '<=', 0))
            ->when($status === 'tersedia', fn ($w) => $w->where('stok', '>=', 10));

        match ($sort) {
            'nama_desc'  => $query->orderBy('nama', 'desc'),
            'harga_asc'  => $query->orderBy('harga', 'asc'),
            'harga_desc' => $query->orderBy('harga', 'desc'),
            'stok_asc'   => $query->orderBy('stok', 'asc'),
            'stok_desc'  => $query->orderBy('stok', 'desc'),
            'terbaru'    => $query->latest('id'),
            default      => $query->orderBy('nama', 'asc'),
        };

        $items = $query->paginate(15)->withQueryString();

        $stat = [
            'produk'        => Barang::count(),
            'stok'          => (int) Barang::sum('stok'),
            'nilai'         => (int) Barang::sum(DB::raw('stok * harga')),
            'potensi_laba'  => (int) Barang::sum(DB::raw('stok * (harga - COALESCE(harga_modal, 0))')),
            'menipis'       => Barang::where('stok', '>', 0)->where('stok', '<', 10)->count(),
            'habis'         => Barang::where('stok', '<=', 0)->count(),
        ];

        $kategoris = Barang::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori');

        return view('barang.index', compact('items', 'stat', 'q', 'kategori', 'status', 'sort', 'kategoris'));
    }

    public function create()
    {
        $kategoriList = $this->getKategoriOptions();

        return view('barang.form', [
            'b' => new Barang(['kategori' => 'Makanan']),
            'kategoriList' => $kategoriList,
        ]);
    }

    public function store(Request $request)
    {
        return $this->simpan($request);
    }

    public function edit(Barang $barang)
    {
        $kategoriList = $this->getKategoriOptions();

        return view('barang.form', [
            'b' => $barang,
            'kategoriList' => $kategoriList,
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        return $this->simpan($request, $barang);
    }

    public function quickStock(Request $request, Barang $barang)
    {
        $request->validate([
            'aksi'   => 'required|in:tambah,kurang',
            'jumlah' => 'required|integer|min:1',
        ]);

        $jumlah = (int) $request->input('jumlah');

        if ($request->input('aksi') === 'kurang') {
            if ($barang->stok < $jumlah) {
                return back()->withErrors(['error' => 'Stok tidak boleh bernilai negatif.']);
            }
            $barang->decrement('stok', $jumlah);
            $pesan = "Stok {$barang->nama} dikurangi {$jumlah}.";
        } else {
            $barang->increment('stok', $jumlah);
            $pesan = "Stok {$barang->nama} ditambah {$jumlah}.";
        }

        return back()->with('success', $pesan);
    }

    public function destroy(Barang $barang)
    {
        $nama = $barang->nama;
        $barang->delete();

        return redirect()->route('barang.index')->with('success', "Barang '{$nama}' berhasil dihapus.");
    }

    private function simpan(Request $request, ?Barang $barang = null)
    {
        $data = $request->validate([
            'kode'        => ['required', 'alpha_num', 'max:20', Rule::unique('barangs', 'kode')->ignore($barang?->id)],
            'nama'        => 'required|string|max:100',
            'kategori'    => 'required|string|max:50',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|integer|min:0',
            'harga_modal' => 'nullable|integer|min:0',
        ]);

        $data['harga_modal'] = (int) ($data['harga_modal'] ?? 0);

        try {
            $isUpdate = (bool) $barang;
            $barang ? $barang->update($data) : Barang::create($data);
        } catch (\Throwable $e) {
            Log::error('Gagal simpan barang: ' . $e->getMessage());

            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan sistem, silakan coba lagi.']);
        }

        $pesan = $isUpdate ? "Data barang '{$data['nama']}' berhasil diperbarui." : "Barang '{$data['nama']}' berhasil ditambahkan.";

        return redirect()->route('barang.index')->with('success', $pesan);
    }

    private function getKategoriOptions(): array
    {
        $defaults = ['Makanan', 'Minuman', 'Sembako', 'Snack', 'Perawatan', 'Kebersihan', 'Kesehatan', 'Elektronik', 'Lainnya'];
        $fromDb = Barang::query()->whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->pluck('kategori')->toArray();

        return array_values(array_unique(array_merge($defaults, $fromDb)));
    }
}
