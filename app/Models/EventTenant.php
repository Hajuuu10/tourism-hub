<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventTenant extends Model
{
    protected $guarded = [];

    public function culturalEvent()
    {
        return $this->belongsTo(CulturalEvent::class);
    }

    public function umkmMerchant()
    {
        return $this->belongsTo(UmkmMerchant::class);
    }
}