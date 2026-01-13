<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_id',
        'service_type', 'service_id',
        'rating', 'comment'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function scopeRatingSummary(
        Builder $query,
        string $type,
        int $id
    ) {
        return $query
            ->where('service_type', $type)
            ->where('service_id', $id)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_review')
            ->first();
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
