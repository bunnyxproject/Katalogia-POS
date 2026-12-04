<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('waktu_buka');
            $table->dateTime('waktu_tutup')->nullable();
            $table->unsignedInteger('modal_awal')->default(0);
            $table->unsignedInteger('total_penjualan_tunai')->default(0);
            $table->unsignedInteger('total_penjualan_non_tunai')->default(0);
            $table->unsignedInteger('total_donasi')->default(0);
            $table->unsignedInteger('uang_aktual_laci')->nullable();
            $table->integer('selisih')->nullable();
            $table->string('status', 20)->default('buka')->index();
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->unsignedInteger('harga_modal')->default(0)->after('kategori');
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->foreignId('shift_id')->nullable()->after('id')->constrained('shifts')->nullOnDelete();
            $table->unsignedInteger('diskon')->default(0)->after('total_harga');
            $table->unsignedInteger('donasi')->default(0)->after('kembalian');
            $table->integer('laba_bersih')->default(0)->after('donasi');
        });

        Schema::table('transaksi_details', function (Blueprint $table) {
            $table->unsignedInteger('harga_modal')->default(0)->after('harga_satuan');
        });

        Schema::create('hold_carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pelanggan', 50)->default('Pelanggan');
            $table->text('cart_items');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hold_carts');

        Schema::table('transaksi_details', function (Blueprint $table) {
            $table->dropColumn('harga_modal');
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropForeign(['shift_id']);
            $table->dropColumn(['shift_id', 'diskon', 'donasi', 'laba_bersih']);
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('harga_modal');
        });

        Schema::dropIfExists('shifts');
    }
};
