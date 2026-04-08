<?php

namespace App\Policies;

class ProductPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function before($user)
    {
        if($user->role === 'admin')
        {
            return true;
        }
    }
}
