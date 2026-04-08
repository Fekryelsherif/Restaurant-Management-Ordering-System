<?php

namespace App\Contracts\Repositories;

interface RestaurantRepositoryInterface
{
    public function create(array $data);

    public function update($id , array $data);

    public function find($id);

    public function all();

    public function delete($id);
}