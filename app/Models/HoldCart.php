<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoldCart extends Model
{
    protected $fillable = [
        'user_id',
        'nama_pelanggan',
        'cart_items',
    ];

    protected function casts(): array
    {
        return [
            'cart_items' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
