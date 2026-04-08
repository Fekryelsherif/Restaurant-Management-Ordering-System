<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;


class OrderRepository implements OrderRepositoryInterface
{

   //paginate and filter orders by three types dine-in, take-away and delivery
    public function paginate()
    {
        return Order::with('items.product')->paginate(6);
    }

    public function getAllByType($type)
    {
        return Order::with('items.product')->where('type',$type)->paginate(6);
    }

    public function find($id)
    {
      return Order::with('items.product')->findOrFail($id);
    }

    public function create(array $data)
    {
      return Order::create($data);
    }

    public function update($id,array $data)
    {

        $order=$this->find($id);

        $order->update($data);

        return $order;

    }

    public function delete($id)
    {
      return Order::destroy($id);
    }

}
