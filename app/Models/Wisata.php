<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'price',
        'price_type', 'quota', 'location', 'image',
        'opening_info', 'category', 'is_active'
    ];

    // protected $casts = [
    //     'price' => 'decimal:2',
    //     'is_active' => 'boolean',
    // ];

    public function penyedia()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function reviews()
    {
        return $this->hasMany(Review::class, 'service_id')
            ->where('service_type', 'wisata');
    }

}
