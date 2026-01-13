<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description',
        'location', 'price_per_day',
        'languages', 'experience_years',
        'image', 'is_active'
    ];

    public function penyedia()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
