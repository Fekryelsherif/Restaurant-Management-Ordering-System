<?php

namespace App\Repositories;

use App\Models\Restaurant;
use App\Contracts\Repositories\RestaurantRepositoryInterface;

class RestaurantRepository implements RestaurantRepositoryInterface
{
    public function create(array $data)
    {
        return Restaurant::create($data);
    }

    public function update($id , array $data)
    {
        $restaurant = Restaurant::findOrFail($id);

        $restaurant->update($data);

        return $restaurant;
    }

    public function find($id)
    {
        return Restaurant::with(['phones','images'])->findOrFail($id);
    }

    public function all()
    {
        return Restaurant::with(['phones','images'])->get();
    }

    public function delete($id)
    {
        return Restaurant::destroy($id);
    }
}