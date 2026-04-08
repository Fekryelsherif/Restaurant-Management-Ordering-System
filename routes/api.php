<?php

use App\Http\Controllers\Api\AdminDriverController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RestaurantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;








/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/login', [AuthController::class, 'login']);

    Route::post('/driver-login', [DriverController::class, 'driveLogin']);

     Route::post('/refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::post('/driver-logout', [DriverController::class, 'driveLogout']);

        Route::post('/driver-refresh', [AuthController::class, 'refresh']);

        Route::post('/refresh', [AuthController::class, 'refresh']);

    });

});

Route::middleware('auth:sanctum')->group(function(){
    Route::post('restaurants',[RestaurantController::class,'store']);
    Route::get('restaurants/{id}',[RestaurantController::class,'show']);
    //Route::get('restaurants',RestaurantController::class,'index');
    Route::put('restaurants/{id}',[RestaurantController::class,'update']);
    Route::delete('restaurants/{id}',[RestaurantController::class,'destroy']);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::post('categories',[CategoryController::class,'store']);
    Route::get('categories/{id}',[CategoryController::class,'show']);
    Route::get('categories',[CategoryController::class,'index']);
    Route::put('categories/{id}',[CategoryController::class,'update']);
    Route::delete('categories/{id}',[CategoryController::class,'destroy']);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::post('products',[ProductController::class,'store']);
    Route::get('products/{id}',[ProductController::class,'show']);
    Route::get('products',[ProductController::class,'index']);
    Route::put('products/{id}',[ProductController::class,'update']);
    Route::delete('products/{id}',[ProductController::class,'destroy']);
    Route::get('categories/{id}/products', [ProductController::class, 'getProductsByCategory']);
});

Route::group([],function(){
    Route::post('orders',[OrderController::class,'store']);
    Route::get('orders/{id}',[OrderController::class,'show']);
    Route::put('orders/{id}',[OrderController::class,'update']);
    Route::delete('orders/{id}',[OrderController::class,'destroy']);
    Route::get('orders/track/{number}',[OrderController::class,'track']);
    //Route::get('orders/{id}/status', [OrderController::class, 'getStatus']);

    Route::middleware('auth:sanctum')->group(function(){
        Route::get('orders',[OrderController::class,'index']);
        Route::get('orders/type/{type}',[OrderController::class,'getByType']);
        Route::put('orders/{id}/status', [OrderController::class, 'changeStatus']);
        Route::patch('orders/{id}/assign-driver',[DriverController::class,'assignDriver']);
    });

});

Route::middleware(['auth:driver'])->prefix('driver')->group(function () {

    Route::get('/my-orders', [DriverController::class,'myOrders']);
    Route::post('/orders/{order}/location', [DriverController::class,'updateLocation']);
    Route::put('/orders/{orderId}/status', [DriverController::class,'driverChangeStatus']);

});

Route::middleware('auth:sanctum')->group(function(){
    Route::get('admin/drivers',[AdminDriverController::class,'index']);
    Route::get('admin/drivers/available',[AdminDriverController::class,'gettAllAvailableDrivers']);
    Route::post('admin/drivers',[AdminDriverController::class,'store']);
    Route::get('admin/drivers/{id}',[AdminDriverController::class,'show']);
    Route::put('admin/drivers/{id}',[AdminDriverController::class,'update']);
    Route::delete('admin/drivers/{id}',[AdminDriverController::class,'destroy']);
});


// Route::middleware('auth:sanctum')->group(function(){
//     Route::get('admin/clients',[AdminClientController::class,'index']);
//     Route::post('admin/clients',[AdminClientController::class,'store']);
//     Route::get('admin/clients/{id}',[AdminClientController::class,'show']);
//     Route::put('admin/clients/{id}',[AdminClientController::class,'update']);
//     Route::delete('admin/clients/{id}',[AdminClientController::class,'destroy']);
// });
