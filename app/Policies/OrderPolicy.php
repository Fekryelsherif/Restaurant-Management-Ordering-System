<?php

namespace App\Policies;

use App\Models\User;

class OrderPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    // public function create(User $user)
    // {
    //   return in_array($user->role,['admin','client']);
    // }

    public function update(User $user)
    {
      return in_array($user->role,['admin','client']);
    }

    public function delete(User $user)
    {
      return in_array($user->role,['admin','client']);
    }

    public function changeStatus(User $user)
    {
      return in_array($user->role,['admin','driver']);
    }

    public function get(User $user){
       if($user->role === 'admin')
       {
           return true;
       }
       else {
            return response()->json([
                'message'=>'غير مصرح لك بالوصول إلى هذه البيانات'
            ],403);
        }
    }
}