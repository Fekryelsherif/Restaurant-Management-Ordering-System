<?php
namespace App\Swagger\Endpoints;
/**
 * @OA\Tag(name="Drivers", description="Drivers endpoints")
 */
class DriverEndpoints
{
    /**
     * @OA\Get(
     *     path="/api/admin/drivers", operationId="get_admin_drivers", summary="List drivers (admin)", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_admin_drivers() {}
    /**
     * @OA\Get(
     *     path="/api/admin/drivers/available", operationId="get_admin_drivers_available", summary="List available drivers (admin)", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_admin_drivers_available() {}
    /**
     * @OA\Post(
     *     path="/api/admin/drivers", operationId="post_admin_drivers", summary="Create driver (admin)", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/DriverRequest"))),
     *     @OA\Response(response=201, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function post_admin_drivers() {}
    /**
     * @OA\Get(
     *     path="/api/admin/drivers/{id}", operationId="get_admin_drivers_id", summary="Show driver (admin)", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_admin_drivers_id() {}
    /**
     * @OA\Put(
     *     path="/api/admin/drivers/{id}", operationId="put_admin_drivers_id", summary="Update driver (admin)", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/UpdateDriverRequest"))),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function put_admin_drivers_id() {}
    /**
     * @OA\Delete(
     *     path="/api/admin/drivers/{id}", operationId="delete_admin_drivers_id", summary="Delete driver (admin)", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function delete_admin_drivers_id() {}
    /**
     * @OA\Get(
     *     path="/api/driver/my-orders", operationId="get_driver_my_orders", summary="Driver active orders", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_driver_my_orders() {}
    /**
     * @OA\Post(
     *     path="/api/driver/orders/{order}/location", operationId="post_driver_orders_order_location", summary="Update driver location", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="order", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/LocationRequest"))),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function post_driver_orders_order_location() {}
    /**
     * @OA\Put(
     *     path="/api/driver/orders/{orderId}/status", operationId="put_driver_orders_orderid_status", summary="Mark order delivered", tags={"Drivers"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="orderId", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/DeliveredRequest"))),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function put_driver_orders_orderid_status() {}
}
