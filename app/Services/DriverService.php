<?php

namespace App\Services;

use App\Contracts\Services\DriverServiceInterface;
use App\Models\Driver;
use App\Models\DriverLocation;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DriverService implements DriverServiceInterface
{
    // This service will handle driver-related business logic, such as assigning drivers to orders.
  public function assignDriver(int $orderId, int $driverId)
{
    return DB::transaction(function () use ($orderId, $driverId) {

        $order = Order::findOrFail($orderId);

        if ($order->type !== 'delivery') {
            throw new Exception('لا يمكن تعيين سائق إلا للطلبات التي نوعها توصيل');
        }

        if ($order->status !== 'READY') {
            throw new Exception('لا يمكن تعيين سائق إلا عندما يكون الطلب جاهز');
        }

        $driver = Driver::findOrFail($driverId);

        if (!$driver->is_available) {
            throw new Exception('السائق غير متوفر');
        }

        $order->driver_id = $driver->id;
        $order->status = 'OUT_FOR_DELIVERY';
        $order->save();

        $driver->update([
            'is_available' => false
        ]);

        return $order->load('driver');
    });
}
// i want driver_id is autimatic recorded in the table by token in autherization
   public function updateLocation(int $driverId,int $orderId, array $data)
    {
        $location = DriverLocation::updateOrCreate(
            ['driver_id' => $driverId],
            ['order_id' => $orderId ],
            [
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude']
            ]
        );

        return [
            'latitude' => $location->latitude,
            'longitude' => $location->longitude
        ];
    }

    public function getMyOrders()
    {
        return Order::where('driver_id', auth('driver')->id())
            ->where('status', 'OUT_FOR_DELIVERY')
            ->get();
    }

    // function for driver to change status after delivery to delivered and make himself available again
    public function driverChangeStatus($orderId, $status)
    {
        $order = Order::findOrFail($orderId);
        if ($order->type === 'delivery') {
            $order->status = 'DELIVERED';
            $order->save();

            $driver = Driver::findOrFail($order->driver_id);
            $driver->update([
                'is_available' => true
            ]);

            return $order;
        } else {
            throw new Exception('الحالة غير صحيحة');
        }
    }

        public function driveLogout()
        {
            auth()->user()->tokens()->delete();

            return response()->json([
                'message'=>'تم تسجيل الخروج بنجاح'
            ],200);


        }


        public function driveLogin($data)
        {
            $driver = Driver::where('email',$data['email'])->first();

            if(!$driver || !Hash::check($data['password'],$driver->password))
            {
            throw new Exception("بيانات الدخول غير صحيحة");
            }

            $token = $driver->createToken('driver_token')->plainTextToken;

            return [
            'token'=>$token,
            'driver'=>$driver
            ];
        }

        public function driverRefreshToken($driver)
        {
            $driver->tokens()->delete();

            return $driver->createToken('driver_token')->plainTextToken;
        }

}