<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $fillable = [
        'penginapan_id', 'type', 'price_per_night',
        'total_beds', 'capacity', 'facilities', 'image'
    ];

    public function penginapan()
    {
        return $this->belongsTo(Penginapan::class);
    }
}
