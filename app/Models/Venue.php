<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $primaryKey = 'venue_id';

    protected $fillable = [
        'venue_address'
    ];

    public function cateringEvents()
    {
        return $this->hasMany(CateringEvent::class, 'venue_id');
    }
}
