<?php
namespace App\Policies;
use App\Models\Driver;
use App\Models\User;
class DriverPolicy
{
    public function viewAny(User $user): bool { return $user->role === 'admin'; }
    public function view(User $user, Driver $driver): bool { return $user->role === 'admin'; }
    public function create(User $user): bool { return $user->role === 'admin'; }
    public function update(User $user, Driver $driver): bool { return $user->role === 'admin'; }
    public function delete(User $user, Driver $driver): bool { return $user->role === 'admin'; }
    public function assignDriver(User $user): bool { return $user->role === 'admin'; }
    public function myOrders(Driver $driver): bool { return auth('driver')->id() === $driver->id; }
    public function updateLocation(Driver $driver): bool { return auth('driver')->id() === $driver->id; }
    public function deliver(Driver $driver): bool { return auth('driver')->id() === $driver->id; }
}
