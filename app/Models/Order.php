<?php

namespace App\Models;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;


    protected $fillable=[
    'user_id',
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

    protected $casts = [
        'table_number' => 'integer',
        'total_price' => 'decimal:2',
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
