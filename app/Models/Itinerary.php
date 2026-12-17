<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function tourist()
    {
        return $this->belongsTo(Tourist::class);
    }

    public function items()
    {
        return $this->hasMany(ItineraryItem::class);
    }
}