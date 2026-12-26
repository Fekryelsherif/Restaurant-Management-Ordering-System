<?php
namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Restaurant Ordering API',
    description: 'Restaurant menu and ordering API with dine-in, take-away and delivery workflows, server-side price snapshots, driver assignment and location updates.',
    contact: new OA\Contact(name: 'Ahmed Fekry', url: 'https://github.com/Fekryelsherif')
)]
#[OA\Server(url: '/', description: 'Configured API server')]
#[OA\SecurityScheme(securityScheme: 'sanctumAuth', type: 'http', scheme: 'bearer', bearerFormat: 'Sanctum')]
class SwaggerInfo {}
