<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalOrder extends Model
{
    protected $guarded = [];

    protected $casts = [
        'rental_date' => 'date',
    ];

    public const STATUSES = [
        'booked' => ['label' => 'Dipesan', 'color' => 'info'],
        'picked_up' => ['label' => 'Sedang Disewa', 'color' => 'warning'],
        'returned' => ['label' => 'Dikembalikan', 'color' => 'success'],
        'cancelled' => ['label' => 'Dibatalkan', 'color' => 'secondary'],
    ];

    public const PAYMENT_METHODS = [
        'cash' => 'Bayar di Tempat',
        'bank_transfer' => 'Transfer Bank',
        'ewallet' => 'E-Wallet',
        'qris' => 'QRIS',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => ['label' => 'Belum Dibayar', 'color' => 'danger'],
        'waiting' => ['label' => 'Menunggu Verifikasi', 'color' => 'warning'],
        'paid' => ['label' => 'Lunas', 'color' => 'success'],
    ];

    public function tourist()
    {
        return $this->belongsTo(Tourist::class);
    }

    public function rentalItem()
    {
        return $this->belongsTo(RentalItem::class);
    }

    /** Pilihan bayar untuk form: "metode|channel" => label */
    public static function paymentOptions(): array
    {
        $options = ['cash|' => self::PAYMENT_METHODS['cash'], 'qris|' => self::PAYMENT_METHODS['qris']];

        foreach (config('rental.channels') as $method => $channels) {
            foreach (array_keys($channels) as $name) {
                $options["$method|$name"] = self::PAYMENT_METHODS[$method].' '.$name;
            }
        }

        return $options;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        $label = self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;

        return $this->payment_channel ? $label.' ('.$this->payment_channel.')' : $label;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status]['label'] ?? $this->payment_status;
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status]['color'] ?? 'secondary';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUSES[$this->status]['color'] ?? 'secondary';
    }
}