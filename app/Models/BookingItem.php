<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingItem extends Model
{
    protected $guarded = [];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function culturalEvent()
    {
        return $this->belongsTo(CulturalEvent::class);
    }
}