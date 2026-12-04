<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi', 30)->unique()->index();
            $table->unsignedInteger('total_harga')->default(0);
            $table->unsignedInteger('bayar')->default(0);
            $table->unsignedInteger('kembalian')->default(0);
            $table->string('metode_pembayaran', 30)->default('Tunai');
            $table->string('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
