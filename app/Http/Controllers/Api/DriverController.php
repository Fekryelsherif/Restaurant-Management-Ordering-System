<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Driver\UpdateLocationRequest;
use App\Models\Order;
use App\Services\DriverService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
class DriverController extends Controller
{
    public function __construct(protected DriverService $service) {}
    public function assignDriver(Request $request, int $orderId)
    {
        $order = Order::findOrFail($orderId);
        $this->authorize('assignDriver', $order);
        $data = $request->validate(['driver_id' => ['required', 'integer', 'exists:drivers,id']]);
        return response()->json([
            'message' => 'Driver assigned successfully.',
            'order' => $this->service->assignDriver($orderId, (int) $data['driver_id']),
        ]);
    }
    public function myOrders(Request $request)
    {
        $driver = $request->user('driver');
        $this->authorize('myOrders', $driver);
        return response()->json(['message' => 'Driver orders retrieved successfully.', 'orders' => $this->service->getMyOrders($driver)]);
    }
    public function updateLocation(UpdateLocationRequest $request, int $order)
    {
        $driver = $request->user('driver');
        $this->authorize('updateLocation', $driver);
        return response()->json([
            'message' => 'Location updated successfully.',
            'location' => $this->service->updateLocation($driver, $order, $request->validated()),
        ]);
    }
    public function driverChangeStatus(Request $request, int $orderId)
    {
        $driver = $request->user('driver');
        $this->authorize('deliver', $driver);
        $data = $request->validate(['status' => ['required', 'in:DELIVERED']]);
        return response()->json([
            'message' => 'Order delivered successfully.',
            'order' => $this->service->driverChangeStatus($driver, $orderId, $data['status']),
        ]);
    }
    public function driveLogout(Request $request)
    {
        $this->service->driveLogout($request->user('driver'));
        return response()->json(['message' => 'Logged out successfully.']);
    }
    public function driveLogin(LoginRequest $request)
    {
        try {
            $result = $this->service->driveLogin($request->validated());
        } catch (AuthenticationException $e) {
            return response()->json(['message' => $e->getMessage()], 401);
        }
        return response()->json(['message' => 'Logged in successfully.', 'driver' => $result['driver'], 'token' => $result['token']]);
    }
    public function driverRefreshToken(Request $request)
    {
        $driver = $request->user('driver');
        return response()->json([
            'message' => 'Token refreshed successfully.',
            'driver' => $driver,
            'token' => $this->service->driverRefreshToken($driver),
        ]);
    }
}
