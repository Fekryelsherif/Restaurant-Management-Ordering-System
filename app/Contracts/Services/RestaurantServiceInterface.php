<?php

namespace App\Contracts\Services;

interface RestaurantServiceInterface
{
    public function create(array $data);

    public function update($id , array $data);

    public function getAll();

    public function getById($id);

    public function delete($id);
}