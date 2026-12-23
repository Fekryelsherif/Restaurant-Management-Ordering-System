<?php
namespace App\Swagger\Endpoints;
/**
 * @OA\Tag(name="Orders", description="Orders endpoints")
 */
class OrderEndpoints
{
    /**
     * @OA\Get(
     *     path="/api/orders", operationId="get_orders", summary="List orders (own for client, all for admin)", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_orders() {}
    /**
     * @OA\Post(
     *     path="/api/orders", operationId="post_orders", summary="Create order", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/CreateOrderRequest"))),
     *     @OA\Response(response=201, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function post_orders() {}
    /**
     * @OA\Get(
     *     path="/api/orders/type/{type}", operationId="get_orders_type_type", summary="List orders by type", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="type", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_orders_type_type() {}
    /**
     * @OA\Get(
     *     path="/api/orders/{id}", operationId="get_orders_id", summary="Show order", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_orders_id() {}
    /**
     * @OA\Put(
     *     path="/api/orders/{id}", operationId="put_orders_id", summary="Update own order", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/UpdateOrderRequest"))),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function put_orders_id() {}
    /**
     * @OA\Delete(
     *     path="/api/orders/{id}", operationId="delete_orders_id", summary="Delete own NEW/CANCELLED order", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function delete_orders_id() {}
    /**
     * @OA\Put(
     *     path="/api/orders/{id}/status", operationId="put_orders_id_status", summary="Change order status (admin)", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/OrderStatusRequest"))),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function put_orders_id_status() {}
    /**
     * @OA\Patch(
     *     path="/api/orders/{id}/assign-driver", operationId="patch_orders_id_assign_driver", summary="Assign driver (admin)", tags={"Orders"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json", @OA\Schema(ref="#/components/schemas/AssignDriverRequest"))),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=401, description="Unauthenticated", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function patch_orders_id_assign_driver() {}
    /**
     * @OA\Get(
     *     path="/api/orders/track/{number}", operationId="get_orders_track_number", summary="Track order (limited public status)", tags={"Orders"},
     *     @OA\Parameter(name="number", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Successful response", @OA\JsonContent(ref="#/components/schemas/ApiResponse")),
     *     @OA\Response(response=403, description="Forbidden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="Not found", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=422, description="Validation or workflow error", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function get_orders_track_number() {}
}
