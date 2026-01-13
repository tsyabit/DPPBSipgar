<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const Biaya_Layanan = 25000;
    protected $fillable = [
        'user_id', 'total', 'status',
        'payment_method', 'paid_at',
        'phone', 'notes'
    ];

    protected $dates = ['paid_at'];

    // protected $casts = [
    //     'total_harga' => 'decimal:2',
    //     'Biaya_Layanan' => 'decimal:2',
    //     'paid_at' => 'datetime',
    // ];

    /* ================= RELATIONS ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    
    // Status helpers
    // public function getStatusBadgeAttribute(): string
    // {
    //     return match($this->status) {
    //         'pending' => 'warning',
    //         'paid' => 'info',
    //         'processing' => 'primary',
    //         'shipped' => 'info',
    //         'completed' => 'success',
    //         'cancelled' => 'danger',
    //         default => 'secondary',
    //     };
    // }

    // public function getStatusLabelAttribute(): string
    // {
    //     return match($this->status) {
    //         'pending' => 'Menunggu Pembayaran',
    //         'paid' => 'Sudah Dibayar',
    //         'processing' => 'Diproses',
    //         'shipped' => 'Dalam Pengiriman',
    //         'completed' => 'Selesai',
    //         'cancelled' => 'Dibatalkan',
    //         default => ucfirst($this->status),
    //     };
    // }
}
