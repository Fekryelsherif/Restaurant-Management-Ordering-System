<?php

namespace App\Models;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;


    protected $fillable=[
    'type',
    'order_number',
    'status',
    'customer_name',
    'phone',
    'address',
    'table_number',
    'total_price',
    'driver_id'
    ];

    public function items()
    {
      return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
      return $this->belongsTo(User::class);
    }

    public function driver()
    {
       return $this->belongsTo(Driver::class);
    }


    public function driverLocations()
    {
      return $this->hasMany(DriverLocation::class);
    }

}
