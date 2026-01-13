<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'service_type', 'service_id',
        'service_name', 'price', 'quantity', 'subtotal'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

     public function review()
    {
        return $this->hasOne(Review::class, 'service_id', 'service_id')
            ->where('service_type', $this->service_type);
    }

    public function service()
    {
        return match ($this->service_type) {
            'wisata'      => $this->belongsTo(Wisata::class, 'service_id'),
            'penginapan'  => $this->belongsTo(Penginapan::class, 'service_id'),
            'kamar'       => $this->belongsTo(Kamar::class, 'service_id'),
            'tour_guide'  => $this->belongsTo(TourGuide::class, 'service_id'),
            default       => null,
        };
    }
}
