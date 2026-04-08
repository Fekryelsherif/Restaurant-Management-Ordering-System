<?php

namespace App\Policies;

use App\Models\Driver;
use App\Models\User;

class DriverPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    // assign driver to order
    public function assignDriver(User $user)
    {
        return $user->role === 'admin';
    }

    // update driver location

   public function myOrders(Driver $driver)
    {
        return auth('driver')->check();
    }

    public function updateLocation(Driver $driver)
    {
        return auth('driver')->check();
    }
}