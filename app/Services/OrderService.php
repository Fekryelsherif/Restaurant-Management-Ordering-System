<?php
namespace App\Services;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Services\OrderServiceInterface;
use App\Models\DriverLocation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Support\OrderStatusFlow;
use App\Traits\CalculateOrderPrice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
class OrderService implements OrderServiceInterface
{
    use CalculateOrderPrice;
    public function __construct(protected OrderRepositoryInterface $repo) {}
    public function getAll(User $user) { return $this->repo->paginateForUser($user); }
    public function getAllByType(User $user, string $type)
    {
        if (!in_array($type, ['dine_in', 'take_away', 'delivery'], true)) {
            throw ValidationException::withMessages(['type' => ['Invalid order type.']]);
        }
        return $this->repo->getAllByTypeForUser($user, $type);
    }
    public function getById($id) { return $this->repo->find($id); }
    public function create(User $user, array $data)
    {
        $this->validateTypeFields($data['type'], $data);
        return DB::transaction(function () use ($user, $data) {
            $order = $this->repo->create([
                'user_id' => $user->id,
                'type' => $data['type'],
                'status' => 'NEW',
                'customer_name' => $data['customer_name'] ?? $user->fname . ' ' . $user->lname,
                'phone' => $data['phone'] ?? $user->phone,
                'address' => $data['type'] === 'delivery' ? $data['address'] : null,
                'table_number' => $data['type'] === 'dine_in' ? $data['table_number'] : null,
                'order_number' => $this->generateOrderNumber(),
                'total_price' => 0,
            ]);
            $order->forceFill(['total_price' => $this->replaceItems($order, $data['items'])])->save();
            return $this->repo->find($order->id);
        });
    }
    public function update(User $user, Order $order, array $data)
    {
        $allowedStates = $user->role === 'admin' ? ['NEW', 'CONFIRMED'] : ['NEW'];
        if (!in_array($order->status, $allowedStates, true)) {
            throw new HttpException(422, 'This order can no longer be updated.');
        }
        $merged = array_merge($order->only(['type', 'customer_name', 'phone', 'address', 'table_number']), $data);
        $this->validateTypeFields($merged['type'], $merged);
        return DB::transaction(function () use ($order, $data, $merged) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            $locked->forceFill([
                'type' => $merged['type'],
                'customer_name' => $merged['customer_name'] ?? null,
                'phone' => $merged['phone'] ?? null,
                'address' => $merged['type'] === 'delivery' ? ($merged['address'] ?? null) : null,
                'table_number' => $merged['type'] === 'dine_in' ? ($merged['table_number'] ?? null) : null,
            ])->save();
            if (array_key_exists('items', $data)) {
                $locked->forceFill(['total_price' => $this->replaceItems($locked, $data['items'])])->save();
            }
            return $this->repo->find($locked->id);
        });
    }
    public function delete(Order $order)
    {
        if (!in_array($order->status, ['NEW', 'CANCELLED'], true)) {
            throw new HttpException(422, 'Only NEW or CANCELLED orders can be deleted.');
        }
        return DB::transaction(function () use ($order) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            $locked->items()->delete();
            return $locked->delete();
        });
    }
    public function trackOrder(string $number, ?User $viewer = null)
    {
        $order = Order::with(['items.product', 'driver'])->where('order_number', $number)->firstOrFail();
        $data = [
            'order_number' => $order->order_number,
            'type' => $order->type,
            'status' => $order->status,
            'total_price' => (float) $order->total_price,
            'items' => $order->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'product_name' => $item->product?->name,
                'quantity' => $item->quantity,
                'price_snapshot' => (float) $item->price_snapshot,
                'total' => (float) $item->total,
            ])->values(),
        ];
        $canSeePrivate = $viewer && ($viewer->role === 'admin' || (int) $viewer->id === (int) $order->user_id);
        if ($canSeePrivate && $order->type === 'delivery') {
            $location = DriverLocation::where('order_id', $order->id)->latest()->first();
            $data['driver'] = $order->driver ? trim($order->driver->fname . ' ' . $order->driver->lname) : null;
            $data['location'] = $location ? [
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'updated_at' => $location->updated_at,
            ] : null;
        }
        return $data;
    }
    public function changeStatus(Order $order, string $status)
    {
        return DB::transaction(function () use ($order, $status) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            if ($status === 'OUT_FOR_DELIVERY') {
                throw new HttpException(422, 'Use assign-driver to move a delivery order out for delivery.');
            }
            $flow = $locked->type === 'delivery' ? OrderStatusFlow::delivery() : OrderStatusFlow::dineInTakeAway();
            $allowed = $flow[$locked->status] ?? [];
            if (!in_array($status, $allowed, true)) {
                throw new HttpException(422, "Cannot change order status from {$locked->status} to {$status}.");
            }
            $locked->forceFill(['status' => $status])->save();
            return $this->repo->find($locked->id);
        });
    }
    public function getOrderStatus($id) { return $this->repo->find($id)->status; }
    private function replaceItems(Order $order, array $items): float
    {
        $quantities = [];
        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $item['quantity'];
            if ($quantities[$productId] > 100) {
                throw ValidationException::withMessages(['items' => ['Quantity per product cannot exceed 100.']]);
            }
        }
        ksort($quantities);
        $products = Product::query()->whereIn('id', array_keys($quantities))->lockForUpdate()->get()->keyBy('id');
        if ($products->count() !== count($quantities)) {
            throw ValidationException::withMessages(['items' => ['One or more products do not exist.']]);
        }
        $order->items()->delete();
        $total = 0.0;
        foreach ($quantities as $productId => $quantity) {
            $product = $products[$productId];
            $itemTotal = round($this->calculate((float) $product->price, $quantity), 2);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price_snapshot' => $product->price,
                'total' => $itemTotal,
            ]);
            $total += $itemTotal;
        }
        return round($total, 2);
    }
    private function validateTypeFields(string $type, array $data): void
    {
        $errors = [];
        if ($type === 'delivery') {
            foreach (['customer_name', 'phone', 'address'] as $field) {
                if (empty($data[$field])) $errors[$field][] = "The {$field} field is required for delivery orders.";
            }
            if (!empty($data['table_number'])) $errors['table_number'][] = 'Table number is only for dine-in orders.';
        } elseif ($type === 'dine_in') {
            if (empty($data['table_number'])) $errors['table_number'][] = 'Table number is required for dine-in orders.';
            if (!empty($data['address'])) $errors['address'][] = 'Address is only for delivery orders.';
        } elseif ($type === 'take_away') {
            if (!empty($data['table_number'])) $errors['table_number'][] = 'Table number is only for dine-in orders.';
            if (!empty($data['address'])) $errors['address'][] = 'Address is only for delivery orders.';
        }
        if ($errors) throw ValidationException::withMessages($errors);
    }
    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . strtoupper(Str::random(8));
        } while (Order::where('order_number', $number)->exists());
        return $number;
    }
}
