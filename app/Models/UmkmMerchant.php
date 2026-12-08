<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmkmMerchant extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function eventTenants()
    {
        return $this->hasMany(EventTenant::class);
    }
}