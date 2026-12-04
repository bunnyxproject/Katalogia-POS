<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = ['kode', 'nama', 'kategori', 'harga_modal', 'stok', 'harga'];

    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}
