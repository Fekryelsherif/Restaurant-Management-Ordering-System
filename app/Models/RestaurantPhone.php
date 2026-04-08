<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantPhone extends Model
{
    protected $fillable = [
        'restaurant_id',
        'phone'
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}