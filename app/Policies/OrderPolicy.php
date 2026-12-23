<?php
namespace App\Policies;
use App\Models\Order;
use App\Models\User;
class OrderPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, ['admin', 'client'], true); }
    public function view(User $user, Order $order): bool { return $user->role === 'admin' || (int) $order->user_id === (int) $user->id; }
    public function create(User $user): bool { return in_array($user->role, ['admin', 'client'], true); }
    public function update(User $user, Order $order): bool { return $this->view($user, $order); }
    public function delete(User $user, Order $order): bool { return $this->view($user, $order); }
    public function changeStatus(User $user, ?Order $order = null): bool { return $user->role === 'admin'; }
    public function assignDriver(User $user, ?Order $order = null): bool { return $user->role === 'admin'; }
    // Backwards-compatible names used by older code paths.
    public function get(User $user): bool { return $this->viewAny($user); }
}
