<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Driver\UpdateLocationRequest;
use App\Models\Driver;
use App\Services\DriverService;
use Exception;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    protected $service;

    public function __construct(DriverService $service)
    {
        $this->service = $service;
    }

    public function assignDriver(Request $request, int $orderId){

      $this->authorize('assignDriver',Driver::class);
      $request->validate([
        'driver_id'=>'required|exists:drivers,id'
      ]);

       $order= $this->service->assignDriver(
        $orderId,
        $request->driver_id
        );
       if($order){
        return response()->json([
            'message'=>'تم تعيين السائق بنجاح',
            'order'=>$order
        ],200);
       }else{

        return response()->json([
            'message'=>'فشل تعيين السائق'
        ],400);
       }

    }

    public function myOrders()
    {
        $this->authorize('myOrders',Driver::class);
        $orders = $this->service->getMyOrders();
        return response()->json([
            'message'=>'تم جلب الطلبات بنجاح',
            'orders'=>$orders
        ],200);
    }


   public function updateLocation(UpdateLocationRequest $request, $orderId)
{
    $this->authorize('updateLocation', Driver::class);

    $driverId = auth('driver')->id();

    $location = $this->service->updateLocation(
        $driverId,
        $orderId,
        $request->validated()
    );

    return response()->json([
        'message' => 'تم تحديث الموقع بنجاح',
        'location' => $location
    ],200);
}

    public function driverChangeStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:DELIVERED'
        ]);

        try {
            $order = $this->service->driverChangeStatus($orderId, $request->status);

            return response()->json([
                'message' => 'تم تحديث حالة الطلب بنجاح',
                'order' => $order
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

        public function driveLogout()
        {
            $this->service->driveLogout();

            return response()->json([
                'message'=>'تم تسجيل الخروج بنجاح'
            ],200);

        }

        public function driveLogin(Request $request)
        {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);

            $result = $this->service->driveLogin($request->all());

            return response()->json([
                'message' => 'تم تسجيل الدخول بنجاح',
                'user' => $result['user'],
                'token' => $result
            ], 200);
        }

        public function driverRefreshToken()
        {
            $token = $this->service->driverRefreshToken(auth()->user());

            return response()->json([
                'message' => 'تم تحديث التوكن بنجاح',
                'token' => $token,
                'user' => auth()->user()
            ]);
        }


}
