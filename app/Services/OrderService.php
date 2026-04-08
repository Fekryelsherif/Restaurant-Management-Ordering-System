<?php

namespace App\Services;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Services\OrderServiceInterface;
use App\Models\DriverLocation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\OrderStatusFlow;
use App\Traits\CalculateOrderPrice;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService implements OrderServiceInterface
{

    use CalculateOrderPrice;

    protected $repo;

    public function __construct(OrderRepositoryInterface $repo)
    {
      $this->repo=$repo;
    }

    public function getAll()
    {
        return $this->repo->paginate();
    }

    public function getAllByType($type)
    {
        return $this->repo->getAllByType($type);
    }

    public function getById($id)
    {
       return $this->repo->find($id);
    }

  public function create($data)
{
    return DB::transaction(function() use ($data){

        $order = $this->repo->create([
            'user_id'=>auth()->id(),
            'type'=>$data['type'],
            'customer_name'=>$data['customer_name'] ?? null,
            'phone'=>$data['phone'] ?? null,
            'address'=>$data['address'] ?? null,
            'table_number'=>$data['table_number'] ?? null,
            'order_number'=>$this->generateOrderNumber()
        ]);

        $total = 0;

        foreach($data['items'] as $item)
        {

            $product = Product::find($item['product_id']);

            $itemTotal = $this->calculate(
                $product->price,
                $item['quantity']
            );

            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$product->id,
                'quantity'=>$item['quantity'],
                'price_snapshot'=>$product->price,
                'total'=>$itemTotal
            ]);

            $total += $itemTotal;
        }

        $order->update([
            'total_price'=>$total
        ]);

        return $this->repo->find($order->id);

    });
}


    public function update($id,$data)
    {
        $order = $this->repo->find($id);

        if(!$this->canUpdateOrder($order))
        {
            throw new Exception("Order cannot be updated");
        }

        return DB::transaction(function() use ($order,$data){

            $this->repo->update($order->id,$data);

            if(isset($data['items']))
            {
                OrderItem::where('order_id',$order->id)->delete();

                $total = 0;

                foreach($data['items'] as $item)
                {

                    $product = Product::find($item['product_id']);

                    $itemTotal = $this->calculate(
                        $product->price,
                        $item['quantity']
                    );

                    OrderItem::create([
                        'order_id'=>$order->id,
                        'product_id'=>$product->id,
                        'quantity'=>$item['quantity'],
                        'price_snapshot'=>$product->price,
                        'total'=>$itemTotal
                    ]);

                    $total += $itemTotal;
                }

                $order->update([
                    'total_price'=>$total
                ]);
            }
             return $order->load(['items.product']);

        });

}

    public function delete($id)
    {
        $order = $this->repo->find($id);

        if(!$this->canDeleteOrder($order))
        {
            throw new Exception("Order cannot be deleted");
        }

        return DB::transaction(function() use ($order){

            OrderItem::where('order_id',$order->id)->delete();

            $this->repo->delete($order->id);

        });
    }

    private function generateOrderNumber()
    {
        return 'ORD-' . strtoupper(Str::random(8));
    }

    private function canUpdateOrder($order)
    {
        return !in_array($order->status, ['RECEIVED','DELIVERED','CANCELLED']);
    }

    private function canDeleteOrder($order)
    {
        return !in_array($order->status,['PREPARING','READY','OUT_FOR_DELIVERY','DELIVERED']);
    }

   public function trackOrder($number)
{

    $order = Order::where('order_number',$number)
        ->with('items.product','driver')
        ->firstOrFail();

    $data = [

        'order_number'=>$order->order_number,

        'type'=>$order->type,

        'status'=>$order->status,

        'total_price'=>$order->total_price,

        'items'=>$order->items

    ];

    if($order->type === 'delivery')
    {

        $location = DriverLocation::where('order_id',$order->id)
            ->latest()
            ->first();
        //concatenate fname and lname
        $data['driver'] = $order->driver?->fname. ' ' . $order->driver?->lname;

        $data['location'] = [

            'latitude'=>$location?->latitude,

            'longitude'=>$location?->longitude

        ];

    }

    return $data;

}

  // make the function to change status to new status which written in the request and make persons who change the status out of delivery to delivered by admin and driver


    public function changeStatus($orderId,$status)
    {

        $order = $this->repo->find($orderId);

        if(!$this->canChangeStatus($order,$status))
        {
            throw new Exception("Status cannot be changed");
        }

        $flow = $order->type === 'delivery'
        ? OrderStatusFlow::delivery()
        : OrderStatusFlow::dineInTakeAway();

        $current = $order->status;

        $allowed = $flow[$current] ?? [];

        if(!in_array($status,$allowed))
        {
            // throw new Exception بالعربى
          throw new Exception("لا يمكن تغيير الحالة من $current إلى $status");
        }

        $order->update([
        'status'=>$status
        ]);

        return $order;

    }

    // function to show order status and split it for client and admin

    public function getOrderStatus($orderId)
    {
        $order = $this->repo->find($orderId);
        return $order->status;
    }

    private function canChangeStatus($order,$newStatus)
    {
        if(auth()->user()->role==='admin')
        {
            return true;
        }

        if(auth()->user()->role==='driver')
        {
            return $order->type === 'delivery' &&
                   $newStatus === 'DELIVERED' &&
                   $order->status === 'OUT_FOR_DELIVERY';
        }

        return false;
    }


}
