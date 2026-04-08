<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'address',
        'working_hours'
    ];

    public function phones()
    {
        return $this->hasMany(RestaurantPhone::class);
    }

    public function images()
    {
        return $this->hasMany(RestaurantImage::class);
    }
}