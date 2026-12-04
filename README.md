# Katalogia POS

Aplikasi kasir ritel (Point of Sale) dan manajemen inventaris berbasis web yang dibangun menggunakan Laravel dan Blade. Dirancang untuk operasional toko ritel/minimarket dengan dukungan pemindaian barcode, manajemen shift kasir, antrean transaksi, dan pencatatan laba bersih.

## Fitur Utama

- **Point of Sale (Kasir):** Pencarian barang instan, tambah kantong belanja cepat, potongan diskon, pembulatan donasi kembalian, serta multi-metode pembayaran (Tunai, QRIS, Debit, Transfer).
- **Dual-Mode Barcode Scanner:** Mendukung alat scanner fisik USB/Wireless (HID Keyboard Wedge) maupun pemindaian langsung melalui kamera perangkat (`html5-qrcode`) untuk kode EAN-13/UPC-A.
- **Manajemen Shift Kasir:** Pencatatan modal awal laci, rekapitulasi penjualan tunai/non-tunai selama shift berlangsung, dan rekonsiliasi selisih uang fisik saat tutup shift.
- **Tahan & Lanjutkan Antrean (Hold Cart):** Menyimpan sementara keranjang belanja pelanggan dan melanjutkannya kembali tanpa kehilangan data.
- **Manajemen Inventaris & HPP:** Pengelolaan katalog produk, penyesuaian stok cepat (*quick stock*), pencatatan Harga Pokok Penjualan (HPP), valuasi aset, dan perhitungan margin laba bersih per transaksi.
- **Cetak Struk Thermal:** Tampilan struk belanja siap cetak untuk printer kasir *thermal*.
- **Keamanan Aplikasi:** Autentikasi sesi dengan regenerasi session ID, *rate limiting* pada login, proteksi CSRF & XSS, validasi input *server-side*, serta transaksi database atomik (`DB::transaction` & *row locking*) agar stok tetap konsisten.

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade Template Engine, Tailwind CSS, HTML5-QRCode
- **Database:** SQLite / MySQL

## Cara Menjalankan di Lokal

1. Clone repository ini:
   ```bash
   git clone https://github.com/bunnyxproject/Katalogia-POS.git
   cd Katalogia-POS
   ```

2. Install dependensi PHP:
   ```bash
   composer install
   ```

3. Salin konfigurasi environment dan buat *application key*:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. Buat file database SQLite (jika menggunakan SQLite default) lalu jalankan migrasi beserta data awal:
   ```bash
   type nul > database/database.sqlite
   php artisan migrate --seed
   ```

5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000` di browser.

## Akun Demo (Seeder)

- **Email:** `admin@example.com`
- **Password:** `admin123`
