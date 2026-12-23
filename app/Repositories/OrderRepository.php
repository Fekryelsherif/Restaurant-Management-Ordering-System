<?php
namespace App\Repositories;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\User;
class OrderRepository implements OrderRepositoryInterface
{
    public function paginateForUser(User $user)
    {
        return $this->baseQuery($user)->paginate(15);
    }
    public function paginate()
    {
        return Order::with('items.product')->latest()->paginate(15);
    }
    public function getAllByTypeForUser(User $user, string $type)
    {
        return $this->baseQuery($user)->where('type', $type)->paginate(15);
    }
    public function getAllByType($type)
    {
        return Order::with('items.product')->where('type', $type)->latest()->paginate(15);
    }
    public function find($id)
    {
        return Order::with(['items.product', 'driver'])->findOrFail($id);
    }
    public function create(array $data)
    {
        return Order::create($data);
    }
    public function update($id, array $data)
    {
        $order = $this->find($id);
        $order->update($data);
        return $order;
    }
    public function delete($id)
    {
        return Order::destroy($id);
    }
    private function baseQuery(User $user)
    {
        return Order::with(['items.product', 'driver'])
            ->when($user->role !== 'admin', fn ($query) => $query->where('user_id', $user->id))
            ->latest();
    }
}
