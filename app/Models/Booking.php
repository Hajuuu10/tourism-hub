<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
    ];

    public function tourist()
    {
        return $this->belongsTo(Tourist::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }
}