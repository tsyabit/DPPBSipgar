<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'location',
        'facilities', 'image', 'is_active'
    ];

    public function penyedia()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }
}
