<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringEvent extends Model
{
    public const GUESTS_PER_WAITER = 20;

    protected $primaryKey = 'booking_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'booking_id',
        'client_id',
        'venue_id',
        'package_id',
        'event_date',
        'guest_count',
        'extra_waiter_count',
        'waiter_rate',
        'total_event_cost',
        'deposit_amount',
    ];

    protected $casts = [
        'event_date' => 'date',
        'guest_count' => 'integer',
        'extra_waiter_count' => 'integer',
        'waiter_rate' => 'decimal:2',
        'total_event_cost' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function menuPackage()
    {
        return $this->belongsTo(
            MenuPackage::class,
            'package_id',
            'package_id'
        );
    }

    public function minimumWaitersRequired(): int
    {
        return (int) ceil($this->guest_count / self::GUESTS_PER_WAITER);
    }
}
