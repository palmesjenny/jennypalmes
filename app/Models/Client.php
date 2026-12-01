<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $primaryKey = 'client_id';

    protected $fillable = [
        'client_name',
        'client_phone'
    ];

    public function cateringEvents()
    {
        return $this->hasMany(CateringEvent::class, 'client_id');
    }
}
