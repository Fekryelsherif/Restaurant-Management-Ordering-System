<?php

namespace App\Providers;

use App\Contracts\Repositories\AuthRepositoryInterface;
use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Contracts\Repositories\OrderRepositoryInterface;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Repositories\RestaurantRepositoryInterface;
use App\Contracts\Services\AuthServiceInterface;
use App\Contracts\Services\CategoryServiceInterface;
use App\Contracts\Services\DriverServiceInterface;
use App\Contracts\Services\OrderServiceInterface;
use App\Contracts\Services\ProductServiceInterface;
use App\Contracts\Services\RestaurantServiceInterface;
use App\Repositories\AuthRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Repositories\RestaurantRepository;
use App\Services\AuthService;
use App\Services\CategoryService;
use App\Services\DriverService;
use App\Services\OrderService;
use App\Services\ProductService;
use App\Services\RestaurantService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(RestaurantRepositoryInterface::class,RestaurantRepository::class);
        $this->app->bind(ProductRepositoryInterface::class,ProductRepository::class);
        $this->app->bind(OrderRepositoryInterface::class,OrderRepository::class);
        $this->app->bind(ProductRepositoryInterface::class,ProductRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class,CategoryRepository::class);


        $this->app->bind(AuthServiceInterface::class,AuthService::class);
        $this->app->bind(RestaurantServiceInterface::class,RestaurantService::class);
        $this->app->bind(CategoryServiceInterface::class,CategoryService::class);
        $this->app->bind(ProductServiceInterface::class,ProductService::class);
        $this->app->bind(OrderServiceInterface::class,OrderService::class);
        $this->app->bind(DriverServiceInterface::class,DriverService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Keep the Swagger analyser object out of cached config: set it only
        // for web requests and docs generation, never during config:cache.
        if (!app()->runningInConsole() || in_array('l5-swagger:generate', $_SERVER['argv'] ?? [], true)) {
            config(['l5-swagger.defaults.scanOptions.analyser' => new \OpenApi\Analysers\ReflectionAnalyser([new \OpenApi\Analysers\AttributeAnnotationFactory(), new \OpenApi\Analysers\DocBlockAnnotationFactory()])]);
        }
    }
}
