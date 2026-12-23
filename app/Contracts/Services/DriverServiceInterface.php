<?php
namespace App\Contracts\Services;
use App\Models\Driver;
interface DriverServiceInterface
{
    public function assignDriver(int $orderId, int $driverId);
    public function updateLocation(Driver $driver, int $orderId, array $data);
    public function getMyOrders(Driver $driver);
    public function driverChangeStatus(Driver $driver, int $orderId, string $status);
    public function driveLogout(Driver $driver);
    public function driveLogin(array $data);
    public function driverRefreshToken(Driver $driver);
}
