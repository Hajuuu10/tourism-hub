<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CulturalEvent extends Model
{
    protected $guarded = [];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function eventTenants()
    {
        return $this->hasMany(EventTenant::class);
    }

    public function rentalItems()
    {
        return $this->hasMany(RentalItem::class);
    }
}