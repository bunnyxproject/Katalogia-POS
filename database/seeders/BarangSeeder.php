<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            // Mi & Makanan Instan
            ['kode' => '089686010947', 'nama' => 'Indomie Goreng 85g', 'kategori' => 'Makanan', 'harga' => 3500, 'harga_modal' => 2800, 'stok' => 120],
            ['kode' => '8998866200224', 'nama' => 'Indomie Soto Mie 70g', 'kategori' => 'Makanan', 'harga' => 3300, 'harga_modal' => 2650, 'stok' => 95],
            ['kode' => '8991002105423', 'nama' => 'Indomie Ayam Bawang 69g', 'kategori' => 'Makanan', 'harga' => 3300, 'harga_modal' => 2650, 'stok' => 80],
            ['kode' => '8998866103013', 'nama' => 'Mie Sedaap Goreng 91g', 'kategori' => 'Makanan', 'harga' => 3500, 'harga_modal' => 2800, 'stok' => 110],
            ['kode' => '8998866103020', 'nama' => 'Mie Sedaap Soto 75g', 'kategori' => 'Makanan', 'harga' => 3300, 'harga_modal' => 2650, 'stok' => 85],
            ['kode' => '8992388121012', 'nama' => 'Pop Mie Ayam 75g', 'kategori' => 'Makanan', 'harga' => 6500, 'harga_modal' => 5200, 'stok' => 60],
            ['kode' => '8992388121029', 'nama' => 'Pop Mie Baso 75g', 'kategori' => 'Makanan', 'harga' => 6500, 'harga_modal' => 5200, 'stok' => 55],
            ['kode' => '8992388131011', 'nama' => 'Sarimi Isi 2 Kaldu Ayam', 'kategori' => 'Makanan', 'harga' => 4200, 'harga_modal' => 3350, 'stok' => 70],

            // Sembako & Bahan Pokok
            ['kode' => '8991234500011', 'nama' => 'Beras Premium 5kg', 'kategori' => 'Sembako', 'harga' => 74000, 'harga_modal' => 65000, 'stok' => 30],
            ['kode' => '8991234500028', 'nama' => 'Beras Medium 5kg', 'kategori' => 'Sembako', 'harga' => 66000, 'harga_modal' => 58000, 'stok' => 25],
            ['kode' => '8992745100018', 'nama' => 'Gula Pasir Gulaku 1kg', 'kategori' => 'Sembako', 'harga' => 17500, 'harga_modal' => 15000, 'stok' => 50],
            ['kode' => '8992388211010', 'nama' => 'Minyak Goreng Bimoli 1L', 'kategori' => 'Sembako', 'harga' => 18500, 'harga_modal' => 16000, 'stok' => 45],
            ['kode' => '8992388212017', 'nama' => 'Minyak Goreng Bimoli 2L', 'kategori' => 'Sembako', 'harga' => 36000, 'harga_modal' => 31000, 'stok' => 40],
            ['kode' => '8992388311017', 'nama' => 'Tepung Terigu Segitiga Biru 1kg', 'kategori' => 'Sembako', 'harga' => 13500, 'harga_modal' => 11000, 'stok' => 35],
            ['kode' => '8992747180017', 'nama' => 'Santan Kara 65ml', 'kategori' => 'Sembako', 'harga' => 5000, 'harga_modal' => 3800, 'stok' => 75],
            ['kode' => '8992752011013', 'nama' => 'Susu Kental Manis Frisian Flag 370g', 'kategori' => 'Sembako', 'harga' => 13500, 'harga_modal' => 11200, 'stok' => 40],

            // Air & Minuman Kemasan
            ['kode' => '8886008101053', 'nama' => 'Aqua Botol 600ml', 'kategori' => 'Minuman', 'harga' => 4000, 'harga_modal' => 2800, 'stok' => 150],
            ['kode' => '8886008101091', 'nama' => 'Aqua Botol 1.5L', 'kategori' => 'Minuman', 'harga' => 7000, 'harga_modal' => 5200, 'stok' => 90],
            ['kode' => '8996001600269', 'nama' => 'Le Minerale 600ml', 'kategori' => 'Minuman', 'harga' => 3500, 'harga_modal' => 2400, 'stok' => 140],
            ['kode' => '8996001600399', 'nama' => 'Le Minerale 1.5L', 'kategori' => 'Minuman', 'harga' => 6000, 'harga_modal' => 4500, 'stok' => 80],
            ['kode' => '8999999055845', 'nama' => 'Teh Botol Sosro 450ml', 'kategori' => 'Minuman', 'harga' => 5500, 'harga_modal' => 4100, 'stok' => 100],
            ['kode' => '8996001600146', 'nama' => 'Teh Pucuk Harum 350ml', 'kategori' => 'Minuman', 'harga' => 4000, 'harga_modal' => 2900, 'stok' => 130],
            ['kode' => '8999999014149', 'nama' => 'Fruit Tea Apel 350ml', 'kategori' => 'Minuman', 'harga' => 4500, 'harga_modal' => 3300, 'stok' => 75],
            ['kode' => '8997035600041', 'nama' => 'Pocari Sweat 500ml', 'kategori' => 'Minuman', 'harga' => 8500, 'harga_modal' => 6800, 'stok' => 65],
            ['kode' => '8992761139012', 'nama' => 'Coca-Cola 390ml', 'kategori' => 'Minuman', 'harga' => 6000, 'harga_modal' => 4600, 'stok' => 60],
            ['kode' => '8992761239019', 'nama' => 'Sprite 390ml', 'kategori' => 'Minuman', 'harga' => 6000, 'harga_modal' => 4600, 'stok' => 50],
            ['kode' => '8992761339016', 'nama' => 'Fanta Stroberi 390ml', 'kategori' => 'Minuman', 'harga' => 6000, 'harga_modal' => 4600, 'stok' => 45],
            ['kode' => '8998009010231', 'nama' => 'Ultra Milk Cokelat 250ml', 'kategori' => 'Minuman', 'harga' => 6500, 'harga_modal' => 5100, 'stok' => 85],
            ['kode' => '8998009010224', 'nama' => 'Ultra Milk Full Cream 250ml', 'kategori' => 'Minuman', 'harga' => 6500, 'harga_modal' => 5100, 'stok' => 70],
            ['kode' => '8992696404441', 'nama' => 'Susu Bear Brand 189ml', 'kategori' => 'Minuman', 'harga' => 10500, 'harga_modal' => 8900, 'stok' => 55],

            // Kopi & Minuman Seduh
            ['kode' => '8991002125001', 'nama' => 'Kopi Kapal Api Special 165g', 'kategori' => 'Minuman', 'harga' => 14500, 'harga_modal' => 11800, 'stok' => 40],
            ['kode' => '8992753211115', 'nama' => 'Good Day Cappuccino Sachet', 'kategori' => 'Minuman', 'harga' => 2000, 'harga_modal' => 1450, 'stok' => 200],
            ['kode' => '8996001411018', 'nama' => 'Kopiko Brown Coffee Sachet', 'kategori' => 'Minuman', 'harga' => 2000, 'harga_modal' => 1450, 'stok' => 180],
            ['kode' => '8999999026418', 'nama' => 'Teh Celup Sariwangi 25s', 'kategori' => 'Minuman', 'harga' => 7500, 'harga_modal' => 5800, 'stok' => 50],
            ['kode' => '8992696422018', 'nama' => 'Milo Sachet 3in1', 'kategori' => 'Minuman', 'harga' => 2500, 'harga_modal' => 1900, 'stok' => 160],
            ['kode' => '8996001421017', 'nama' => 'Energen Cokelat Sachet', 'kategori' => 'Minuman', 'harga' => 2500, 'harga_modal' => 1850, 'stok' => 150],

            // Snack & Biskuit
            ['kode' => '0089686598599', 'nama' => 'Chitato Sapi Panggang 68g', 'kategori' => 'Snack', 'harga' => 11500, 'harga_modal' => 9200, 'stok' => 45],
            ['kode' => '0089686732009', 'nama' => 'Chitato Lite Rumput Laut 68g', 'kategori' => 'Snack', 'harga' => 11500, 'harga_modal' => 9200, 'stok' => 40],
            ['kode' => '8992388141010', 'nama' => 'Qtela Singkong Balado 60g', 'kategori' => 'Snack', 'harga' => 9500, 'harga_modal' => 7400, 'stok' => 50],
            ['kode' => '8992742111017', 'nama' => 'Taro Net Seaweed 36g', 'kategori' => 'Snack', 'harga' => 5500, 'harga_modal' => 4100, 'stok' => 60],
            ['kode' => '8996001355756', 'nama' => 'Beng-Beng Wafer Cokelat', 'kategori' => 'Snack', 'harga' => 2500, 'harga_modal' => 1800, 'stok' => 180],
            ['kode' => '8991102111019', 'nama' => 'Tango Wafer Vanilla 130g', 'kategori' => 'Snack', 'harga' => 10500, 'harga_modal' => 8200, 'stok' => 55],
            ['kode' => '8996001311011', 'nama' => 'Roma Malkist Cokelat 105g', 'kategori' => 'Snack', 'harga' => 7500, 'harga_modal' => 5900, 'stok' => 65],
            ['kode' => '8992760121021', 'nama' => 'Oreo Vanila 133g', 'kategori' => 'Snack', 'harga' => 9500, 'harga_modal' => 7500, 'stok' => 70],
            ['kode' => '8991001111722', 'nama' => 'SilverQueen Cashew 58g', 'kategori' => 'Snack', 'harga' => 18500, 'harga_modal' => 14900, 'stok' => 35],
            ['kode' => '8992772111014', 'nama' => 'Kacang Garuda Rasa Bawang 100g', 'kategori' => 'Snack', 'harga' => 9500, 'harga_modal' => 7300, 'stok' => 50],

            // Bumbu Dapur
            ['kode' => '8999999014651', 'nama' => 'Kecap Manis Bango 220ml', 'kategori' => 'Sembako', 'harga' => 12500, 'harga_modal' => 10100, 'stok' => 45],
            ['kode' => '8998866301112', 'nama' => 'Saus Sambal ABC 335ml', 'kategori' => 'Sembako', 'harga' => 11500, 'harga_modal' => 9200, 'stok' => 50],
            ['kode' => '8999999011018', 'nama' => 'Royco Rasa Ayam Sachet', 'kategori' => 'Sembako', 'harga' => 1000, 'harga_modal' => 700, 'stok' => 300],
            ['kode' => '8992770111016', 'nama' => 'Masako Rasa Sapi Sachet', 'kategori' => 'Sembako', 'harga' => 1000, 'harga_modal' => 700, 'stok' => 250],
            ['kode' => '8992388171017', 'nama' => 'Bumbu Racik Nasi Goreng', 'kategori' => 'Sembako', 'harga' => 3500, 'harga_modal' => 2600, 'stok' => 80],

            // Perawatan Tubuh & Kebersihan
            ['kode' => '8999999052608', 'nama' => 'Lifebuoy Sabun Mandi Cair 450ml', 'kategori' => 'Perawatan', 'harga' => 22500, 'harga_modal' => 18200, 'stok' => 30],
            ['kode' => '8999999002627', 'nama' => 'Pepsodent Pasta Gigi 190g', 'kategori' => 'Perawatan', 'harga' => 14500, 'harga_modal' => 11600, 'stok' => 40],
            ['kode' => '8999999034017', 'nama' => 'Rinso Detergen Bubuk 770g', 'kategori' => 'Kebersihan', 'harga' => 22500, 'harga_modal' => 18400, 'stok' => 35],
            ['kode' => '8999999004867', 'nama' => 'Sunlight Pencuci Piring 755ml', 'kategori' => 'Kebersihan', 'harga' => 16500, 'harga_modal' => 13200, 'stok' => 45],
            ['kode' => '8993053111011', 'nama' => 'Tisu Paseo 250 Lembar', 'kategori' => 'Kebersihan', 'harga' => 14500, 'harga_modal' => 11500, 'stok' => 50],
            ['kode' => '8992748111013', 'nama' => 'Baygon Spray 600ml', 'kategori' => 'Kebersihan', 'harga' => 38500, 'harga_modal' => 31500, 'stok' => 20],

            // Kesehatan & Obat
            ['kode' => '8998888111188', 'nama' => 'Tolak Angin Cair Sachet', 'kategori' => 'Kesehatan', 'harga' => 3500, 'harga_modal' => 2700, 'stok' => 120],
            ['kode' => '8992735111017', 'nama' => 'Minyak Kayu Putih Cap Lang 60ml', 'kategori' => 'Kesehatan', 'harga' => 22500, 'harga_modal' => 18300, 'stok' => 35],
            ['kode' => '8992735211014', 'nama' => 'Minyak Telon Lang 60ml', 'kategori' => 'Kesehatan', 'harga' => 23500, 'harga_modal' => 19100, 'stok' => 30],
            ['kode' => '8992739111013', 'nama' => 'Hansaplast Plester Kain Isi 10', 'kategori' => 'Kesehatan', 'harga' => 6500, 'harga_modal' => 4800, 'stok' => 60],

            // Perlengkapan & Kantong Belanja Ritel
            ['kode' => '8992788100019', 'nama' => 'Korek Api Gas Tokai', 'kategori' => 'Lainnya', 'harga' => 3500, 'harga_modal' => 2200, 'stok' => 80],
            ['kode' => '8992737010011', 'nama' => 'Pulpen Standard AE7 Hitam', 'kategori' => 'Lainnya', 'harga' => 3000, 'harga_modal' => 2000, 'stok' => 100],
            ['kode' => 'KRESEK-01', 'nama' => 'Kantong Plastik Sedang', 'kategori' => 'Lainnya', 'harga' => 300, 'harga_modal' => 100, 'stok' => 1000],
            ['kode' => 'SPUNBOND-01', 'nama' => 'Tas Belanja Spunbond Ramah Lingkungan', 'kategori' => 'Lainnya', 'harga' => 3500, 'harga_modal' => 2000, 'stok' => 200],
        ];

        $now = now();
        foreach ($produk as $item) {
            DB::table('barangs')->updateOrInsert(
                ['kode' => $item['kode']],
                [
                    'nama'        => $item['nama'],
                    'kategori'    => $item['kategori'],
                    'harga'       => $item['harga'],
                    'harga_modal' => $item['harga_modal'],
                    'stok'        => $item['stok'],
                    'updated_at'  => $now,
                    'created_at'  => $now,
                ]
            );
        }
    }
}
