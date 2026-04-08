<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeOrderStatusRequest;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderService;

class OrderController extends Controller
{

    protected $service;

    public function __construct(OrderService $service)
    {
      $this->service=$service;
    }

    public function index()
    {
     $this->authorize('get',Order::class);

     $orders = $this->service->getAll();
      return response()->json([
        'message'=>'قائمة الطلبات',
        'orders'=>$orders
      ],200);

    }

    public function getByType($type)
    {
        $this->authorize('get',Order::class);

        $orders = $this->service->getAllByType($type);
        return response()->json([
            'message'=>'قائمة الطلبات',
            'orders'=>$orders
        ],200);

    }

    public function store(CreateOrderRequest $request)
    {
      $orders= $this->service->create($request->validated());
        return response()->json([
            'message'=>'تم إنشاء الطلب بنجاح',
            'order'=>$orders
        ],201);
    }

    public function show($id)
    {
      $order = $this->service->getById($id);
      return response()->json([
          'message'=>'تفاصيل الطلب',
          'order'=>$order
      ],200);
    }

    public function update(UpdateOrderRequest $request,$id)
    {
      $order = $this->service->update($id,$request->validated());
      return response()->json([
          'message'=>'تم تحديث الطلب بنجاح',
          'order'=>$order
      ],200);
    }

    public function destroy($id)
    {
      $order= $this->service->delete($id);
      return response()->json([
          'message'=>'تم حذف الطلب بنجاح',
          'order'=>$order
      ],200);
    }

  public function track($number)
{

    $order = $this->service->trackOrder($number);

    return response()->json([

        'message'=>'تتبع الطلب',

        'order'=>$order

    ],200);

}

    public function changeStatus(ChangeOrderStatusRequest $request,$id)
    {

        $this->authorize('changeStatus',Order::class);

        $order =$this->service->changeStatus(
            $id,
            $request->status
        );

        return response()->json([
            'message'=>'تم تغيير حالة الطلب بنجاح',
            'order'=>$order
        ],200);

    }

    public function getStatus($id)
    {
        $status= $this->service->getOrderStatus($id);
        return response()->json([
            'message'=>'حالة الطلب',
            'status'=>$status
        ],200);
    }

}
