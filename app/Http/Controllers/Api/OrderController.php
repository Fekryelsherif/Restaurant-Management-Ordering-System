<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeOrderStatusRequest;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
class OrderController extends Controller
{
    public function __construct(protected OrderService $service) {}
    public function index(Request $request)
    {
        $this->authorize('viewAny', Order::class);
        return response()->json(['message' => 'Orders retrieved successfully.', 'orders' => $this->service->getAll($request->user())]);
    }
    public function getByType(Request $request, string $type)
    {
        $this->authorize('viewAny', Order::class);
        return response()->json(['message' => 'Orders retrieved successfully.', 'orders' => $this->service->getAllByType($request->user(), $type)]);
    }
    public function store(CreateOrderRequest $request)
    {
        $this->authorize('create', Order::class);
        return response()->json(['message' => 'Order created successfully.', 'order' => $this->service->create($request->user(), $request->validated())], 201);
    }
    public function show(int $id)
    {
        $order = $this->service->getById($id);
        $this->authorize('view', $order);
        return response()->json(['message' => 'Order retrieved successfully.', 'order' => $order]);
    }
    public function update(UpdateOrderRequest $request, int $id)
    {
        $order = $this->service->getById($id);
        $this->authorize('update', $order);
        return response()->json(['message' => 'Order updated successfully.', 'order' => $this->service->update($request->user(), $order, $request->validated())]);
    }
    public function destroy(int $id)
    {
        $order = $this->service->getById($id);
        $this->authorize('delete', $order);
        $this->service->delete($order);
        return response()->json(['message' => 'Order deleted successfully.']);
    }
    public function track(Request $request, string $number)
    {
        $viewer = auth('sanctum')->user();
        return response()->json(['message' => 'Order tracking retrieved successfully.', 'order' => $this->service->trackOrder($number, $viewer)]);
    }
    public function changeStatus(ChangeOrderStatusRequest $request, int $id)
    {
        $order = $this->service->getById($id);
        $this->authorize('changeStatus', $order);
        return response()->json(['message' => 'Order status updated successfully.', 'order' => $this->service->changeStatus($order, $request->validated()['status'])]);
    }
}
