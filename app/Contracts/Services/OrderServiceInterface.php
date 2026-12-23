<?php
namespace App\Contracts\Services;
use App\Models\Order;
use App\Models\User;
interface OrderServiceInterface
{
    public function getAll(User $user);
    public function getAllByType(User $user, string $type);
    public function getById($id);
    public function create(User $user, array $data);
    public function update(User $user, Order $order, array $data);
    public function delete(Order $order);
    public function trackOrder(string $number, ?User $viewer = null);
    public function changeStatus(Order $order, string $status);
    public function getOrderStatus($id);
}
