<?php

namespace App\Contracts\Services;

interface OrderServiceInterface
{
    public function getAll();
    public function getAllByType($type);
    public function getById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function trackOrder($number);
    public function changeStatus($id, $status);
    public function getOrderStatus($id);
}
