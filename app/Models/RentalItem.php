<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const TYPES = [
        'motor' => ['label' => 'Motor', 'icon' => 'bx-cycling'],
        'sepeda' => ['label' => 'Sepeda', 'icon' => 'bx-cycling'],
        'kamera' => ['label' => 'Kamera', 'icon' => 'bx-camera'],
        'peralatan' => ['label' => 'Peralatan', 'icon' => 'bx-wrench'],
        'lainnya' => ['label' => 'Lainnya', 'icon' => 'bx-package'],
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function culturalEvent()
    {
        return $this->belongsTo(CulturalEvent::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Nama tempat wisata / event tempat barang ini disewakan */
    public function getPlaceNameAttribute(): string
    {
        return $this->destination?->name ?? $this->culturalEvent?->title ?? '-';
    }

    public function getPlaceKindAttribute(): string
    {
        return $this->destination_id ? 'Objek Wisata' : 'Event';
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->rental_type]['label'] ?? 'Lainnya';
    }

    public function getTypeIconAttribute(): string
    {
        return self::TYPES[$this->rental_type]['icon'] ?? 'bx-package';
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('uploads/rentals/'.$this->photo) : null;
    }

    public function getHasCoordinatesAttribute(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    /** Link Google Maps: pakai koordinat bila ada, jika tidak cari berdasarkan nama lokasi */
    public function getMapUrlAttribute(): string
    {
        $query = $this->has_coordinates
            ? $this->latitude.','.$this->longitude
            : $this->pickup_location.' '.$this->place_name;

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($query);
    }
}