<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'kode_order',
        'nama_pelanggan',
        'no_hp',
        'lokasi',
        'catatan',
        'kurir_nama',
        'kurir_hp',
        'total',
        'status',
        'metode_pembayaran',
        'status_pembayaran',
        'reference_code',
        'payment_url',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}