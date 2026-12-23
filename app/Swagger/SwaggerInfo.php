<?php
namespace App\Swagger;
/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="Restaurant Ordering API",
 *         version="1.0.0",
 *         description="Restaurant menu and ordering API with dine-in, take-away and delivery workflows, server-side price snapshots, driver assignment and location updates.",
 *         @OA\Contact(name="Ahmed Fekry", url="https://github.com/Fekryelsherif")
 *     ),
 *     @OA\Server(url=L5_SWAGGER_CONST_HOST, description="Configured API server")
 * )
 * @OA\SecurityScheme(securityScheme="sanctumAuth", type="http", scheme="bearer", bearerFormat="Sanctum")
 */
class SwaggerInfo {}
