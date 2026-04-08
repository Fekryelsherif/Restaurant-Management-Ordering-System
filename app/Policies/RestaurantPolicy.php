<?php

namespace App\Policies;


class RestaurantPolicy
{
   

public function before($user)
{
    if($user->role === 'admin')
    {
        return true;
    }
}
}