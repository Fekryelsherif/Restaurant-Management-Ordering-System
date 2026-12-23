<?php
namespace App\Swagger\Schemas;
/**
 * @OA\Schema(schema="ApiResponse", type="object", @OA\Property(property="message", type="string", example="Success."))
 * @OA\Schema(schema="ErrorResponse", type="object", @OA\Property(property="message", type="string", example="Unauthenticated."))
 * @OA\Schema(schema="RegisterRequest", type="object", required={"fname","lname","email","phone","password","password_confirmation"},
 *   @OA\Property(property="fname", type="string", example="Demo"), @OA\Property(property="lname", type="string", example="Client"),
 *   @OA\Property(property="email", type="string", format="email", example="client@example.test"),
 *   @OA\Property(property="phone", type="string", example="01000000000"),
 *   @OA\Property(property="password", type="string", format="password", example="ExamplePassword123!"),
 *   @OA\Property(property="password_confirmation", type="string", format="password", example="ExamplePassword123!"))
 * @OA\Schema(schema="LoginRequest", type="object", required={"email","password"},
 *   @OA\Property(property="email", type="string", format="email", example="client@example.test"),
 *   @OA\Property(property="password", type="string", format="password", example="ExamplePassword123!"))
 * @OA\Schema(schema="RestaurantRequest", type="object", required={"name","address","working_hours","phones"},
 *   @OA\Property(property="name", type="string", example="Demo Restaurant"), @OA\Property(property="address", type="string", example="Demo Street"),
 *   @OA\Property(property="working_hours", type="string", example="09:00-23:00"),
 *   @OA\Property(property="phones", type="array", @OA\Items(type="string", example="01000000000")))
 * @OA\Schema(schema="CategoryRequest", type="object", required={"name"}, @OA\Property(property="name", type="string", example="Pizza"))
 * @OA\Schema(schema="ProductRequest", type="object", required={"category_id","name","price"},
 *   @OA\Property(property="category_id", type="integer", example=1), @OA\Property(property="name", type="string", example="Margherita Pizza"),
 *   @OA\Property(property="description", type="string", example="Tomato and mozzarella"), @OA\Property(property="price", type="number", format="float", example=120))
 * @OA\Schema(schema="OrderItemRequest", type="object", required={"product_id","quantity"},
 *   @OA\Property(property="product_id", type="integer", example=1), @OA\Property(property="quantity", type="integer", example=2))
 * @OA\Schema(schema="CreateOrderRequest", type="object", required={"type","items"},
 *   @OA\Property(property="type", type="string", enum={"dine_in","take_away","delivery"}, example="delivery"),
 *   @OA\Property(property="customer_name", type="string", example="Demo Client"), @OA\Property(property="phone", type="string", example="01000000000"),
 *   @OA\Property(property="address", type="string", example="Demo delivery address"), @OA\Property(property="table_number", type="integer", example=5),
 *   @OA\Property(property="items", type="array", @OA\Items(ref="#/components/schemas/OrderItemRequest")))
 * @OA\Schema(schema="UpdateOrderRequest", type="object",
 *   @OA\Property(property="type", type="string", enum={"dine_in","take_away","delivery"}),
 *   @OA\Property(property="customer_name", type="string"), @OA\Property(property="phone", type="string"),
 *   @OA\Property(property="address", type="string"), @OA\Property(property="table_number", type="integer"),
 *   @OA\Property(property="items", type="array", @OA\Items(ref="#/components/schemas/OrderItemRequest")))
 * @OA\Schema(schema="OrderStatusRequest", type="object", required={"status"},
 *   @OA\Property(property="status", type="string", enum={"NEW","CONFIRMED","PREPARING","READY","RECEIVED","DELIVERED","CANCELLED"}, example="CONFIRMED"))
 * @OA\Schema(schema="AssignDriverRequest", type="object", required={"driver_id"}, @OA\Property(property="driver_id", type="integer", example=1))
 * @OA\Schema(schema="DriverRequest", type="object", required={"fname","lname","email","phone","password","password_confirmation"},
 *   @OA\Property(property="fname", type="string", example="Demo"), @OA\Property(property="lname", type="string", example="Driver"),
 *   @OA\Property(property="email", type="string", format="email", example="driver@example.test"), @OA\Property(property="phone", type="string", example="01000000001"),
 *   @OA\Property(property="password", type="string", format="password", example="ExamplePassword123!"),
 *   @OA\Property(property="password_confirmation", type="string", format="password", example="ExamplePassword123!"),
 *   @OA\Property(property="is_available", type="boolean", example=true))
 * @OA\Schema(schema="UpdateDriverRequest", type="object",
 *   @OA\Property(property="fname", type="string"), @OA\Property(property="lname", type="string"),
 *   @OA\Property(property="email", type="string", format="email"), @OA\Property(property="phone", type="string"),
 *   @OA\Property(property="is_available", type="boolean"))
 * @OA\Schema(schema="LocationRequest", type="object", required={"latitude","longitude"},
 *   @OA\Property(property="latitude", type="number", format="float", example=25.383), @OA\Property(property="longitude", type="number", format="float", example=49.586))
 * @OA\Schema(schema="DeliveredRequest", type="object", required={"status"}, @OA\Property(property="status", type="string", enum={"DELIVERED"}, example="DELIVERED"))
 */
class RequestSchemas {}
