<?php
namespace App\Services;
use App\Contracts\Services\DriverServiceInterface;
use App\Models\Driver;
use App\Models\DriverLocation;
use App\Models\Order;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;
class DriverService implements DriverServiceInterface
{
    public function assignDriver(int $orderId, int $driverId)
    {
        return DB::transaction(function () use ($orderId, $driverId) {
            $order = Order::query()->lockForUpdate()->findOrFail($orderId);
            $driver = Driver::query()->lockForUpdate()->findOrFail($driverId);
            if ($order->type !== 'delivery') {
                throw new HttpException(422, 'Only delivery orders can be assigned to a driver.');
            }
            if ($order->status !== 'READY' || $order->driver_id !== null) {
                throw new HttpException(422, 'Only an unassigned READY delivery order can be assigned.');
            }
            if (!$driver->is_available) {
                throw new HttpException(422, 'Driver is not available.');
            }
            $order->forceFill(['driver_id' => $driver->id, 'status' => 'OUT_FOR_DELIVERY'])->save();
            $driver->forceFill(['is_available' => false])->save();
            return $order->load(['items.product', 'driver']);
        });
    }
    public function updateLocation(Driver $driver, int $orderId, array $data)
    {
        return DB::transaction(function () use ($driver, $orderId, $data) {
            $order = Order::query()->lockForUpdate()->findOrFail($orderId);
            if ((int) $order->driver_id !== (int) $driver->id || $order->status !== 'OUT_FOR_DELIVERY') {
                throw new HttpException(403, 'Only the assigned driver can update this order location while it is out for delivery.');
            }
            $location = DriverLocation::updateOrCreate(
                ['driver_id' => $driver->id, 'order_id' => $order->id],
                ['latitude' => $data['latitude'], 'longitude' => $data['longitude']]
            );
            return [
                'driver_id' => $driver->id,
                'order_id' => $order->id,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'updated_at' => $location->updated_at,
            ];
        });
    }
    public function getMyOrders(Driver $driver)
    {
        return Order::with('items.product')
            ->where('driver_id', $driver->id)
            ->where('status', 'OUT_FOR_DELIVERY')
            ->latest()
            ->get();
    }
    public function driverChangeStatus(Driver $driver, int $orderId, string $status)
    {
        if ($status !== 'DELIVERED') {
            throw new HttpException(422, 'Drivers can only mark an order as DELIVERED.');
        }
        return DB::transaction(function () use ($driver, $orderId) {
            $order = Order::query()->lockForUpdate()->findOrFail($orderId);
            $lockedDriver = Driver::query()->lockForUpdate()->findOrFail($driver->id);
            if ((int) $order->driver_id !== (int) $driver->id || $order->status !== 'OUT_FOR_DELIVERY') {
                throw new HttpException(403, 'Only the assigned driver can deliver this order from OUT_FOR_DELIVERY.');
            }
            $order->forceFill(['status' => 'DELIVERED'])->save();
            $lockedDriver->forceFill(['is_available' => true])->save();
            return $order->load(['items.product', 'driver']);
        });
    }
    public function driveLogout(Driver $driver)
    {
        $driver->currentAccessToken()?->delete();
        return true;
    }
    public function driveLogin(array $data)
    {
        $driver = Driver::where('email', $data['email'])->first();
        if (!$driver || !Hash::check($data['password'], $driver->password)) {
            throw new AuthenticationException('Invalid credentials.');
        }
        return ['driver' => $driver, 'token' => $driver->createToken('driver_token')->plainTextToken];
    }
    public function driverRefreshToken(Driver $driver)
    {
        $driver->currentAccessToken()?->delete();
        return $driver->createToken('driver_token')->plainTextToken;
    }
}
