<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'metode_pembayaran',
        'nama_bank',
        'total_harga',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
