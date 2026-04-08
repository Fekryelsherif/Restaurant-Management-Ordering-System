<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\RestaurantServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Restaurant\CreateRestaurantRequest;
use App\Http\Requests\Restaurant\UpdateRestaurantRequest;
use App\Models\Restaurant;

class RestaurantController extends Controller
{
    protected $restaurantService;

    public function __construct(RestaurantServiceInterface $restaurantService)
    {
        $this->restaurantService = $restaurantService;
    }

    public function index()
    {
        $restaurants = $this->restaurantService->getAll();
        return response()->json([
            'message' => 'تم استرجاع المطاعم بنجاح',
            'data' => $restaurants
        ], 200);

    }

    public function store(CreateRestaurantRequest $request)
    {
        $this->authorize('before', Restaurant::class);
        $restaurant = $this->restaurantService->create($request->validated());

        return response()->json([
            'message' => 'تم إنشاء المطعم بنجاح',
            'data' => $restaurant
        ], 201);
    }

    public function show($id)
    {
        $restaurant = $this->restaurantService->getById($id);
        return response()->json([
            'message' => 'تم استرجاع المطعم بنجاح',
            'data' => $restaurant
        ], 200);
    }

    public function update(UpdateRestaurantRequest $request , $id)
    {
        $this->authorize('before', Restaurant::class);
        $restaurant = $this->restaurantService->update($id, $request->validated());

        return response()->json([
            'message' => 'تم تحديث المطعم بنجاح',
            'data' => $restaurant
        ], 200);
    }

    public function destroy($id)
    {
        $this->restaurantService->delete($id);
        return response()->json([
            'message' => 'تم حذف المطعم بنجاح'
        ], 200);



    }
}
