<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'shift_id',
        'nomor_transaksi',
        'total_harga',
        'diskon',
        'bayar',
        'kembalian',
        'donasi',
        'laba_bersih',
        'metode_pembayaran',
        'catatan',
        'user_id',
    ];

    public function details()
    {
        return $this->hasMany(TransaksiDetail::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
