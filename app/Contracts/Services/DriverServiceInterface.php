<?php

namespace App\Contracts\Services;

interface DriverServiceInterface
{
    public function assignDriver(int $orderId, int $driverId);

    public function updateLocation(int $driverId,int $orderId, array $data);

    public function getMyOrders();

    public function driverChangeStatus($orderId, $status);

    public function driveLogout();

    public function driveLogin($data);

    public function driverRefreshToken($driver);
}