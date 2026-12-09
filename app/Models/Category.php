<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    public function destinations()
    {
        return $this->hasMany(Destination::class);
    }

    public function culturalEvents()
    {
        return $this->hasMany(CulturalEvent::class);
    }
}