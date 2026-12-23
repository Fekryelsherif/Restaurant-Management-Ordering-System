<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
class RestaurantOrderingTest extends TestCase
{
    use RefreshDatabase;
    private User $admin; private User $client; private User $other; private Driver $driver; private Product $pizza; private Product $drink;
    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = $this->makeUser('admin@test.local', 'admin', '01000000101');
        $this->client = $this->makeUser('client@test.local', 'client', '01000000102');
        $this->other = $this->makeUser('other@test.local', 'client', '01000000103');
        $this->driver = Driver::create(['fname'=>'Demo','lname'=>'Driver','email'=>'driver@test.local','phone'=>'01000000104','password'=>Hash::make('password123'),'is_available'=>true]);
        $category = Category::create(['name'=>'Pizza']);
        $this->pizza = Product::create(['category_id'=>$category->id,'name'=>'Pizza','price'=>120]);
        $this->drink = Product::create(['category_id'=>$category->id,'name'=>'Drink','price'=>30]);
    }
    private function makeUser(string $email, string $role, string $phone): User
    {
        return User::create(['fname'=>'Test','lname'=>'User','email'=>$email,'phone'=>$phone,'role'=>$role,'password'=>Hash::make('password123')]);
    }
    private function deliveryPayload(): array
    {
        return ['type'=>'delivery','customer_name'=>'Client','phone'=>'01000000102','address'=>'Demo address','items'=>[['product_id'=>$this->pizza->id,'quantity'=>2],['product_id'=>$this->drink->id,'quantity'=>1]]];
    }
    public function test_register_forces_client_and_login_returns_plain_token(): void
    {
        $this->postJson('/api/auth/register', ['fname'=>'New','lname'=>'Client','email'=>'new@test.local','phone'=>'01000000110','password'=>'password123','password_confirmation'=>'password123','role'=>'admin'])->assertUnprocessable();
        $response = $this->postJson('/api/auth/register', ['fname'=>'New','lname'=>'Client','email'=>'new@test.local','phone'=>'01000000110','password'=>'password123','password_confirmation'=>'password123'])
            ->assertCreated()->assertJsonPath('user.role', 'client');
        $this->assertIsString($response->json('token'));
        $login = $this->postJson('/api/auth/login', ['email'=>'new@test.local','password'=>'password123'])->assertOk();
        $this->assertIsString($login->json('token'));
    }
    public function test_refresh_requires_token_and_rotates_current_token(): void
    {
        $this->postJson('/api/auth/refresh')->assertUnauthorized();
        $token = $this->client->createToken('test')->plainTextToken;
        $newToken = $this->withToken($token)->postJson('/api/auth/refresh')->assertOk()->json('token');
        $this->assertIsString($newToken);
        $this->assertNotSame($token, $newToken);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
        $this->withToken($newToken)->getJson('/api/user')->assertOk();
    }
    public function test_catalog_writes_are_admin_only(): void
    {
        Sanctum::actingAs($this->client);
        $this->getJson('/api/categories')->assertOk();
        $this->postJson('/api/categories', ['name'=>'Burgers'])->assertForbidden();
        $this->postJson('/api/products', ['category_id'=>1,'name'=>'Burger','price'=>90])->assertForbidden();
        $this->getJson('/api/admin/drivers')->assertForbidden();
        Sanctum::actingAs($this->admin);
        $this->postJson('/api/categories', ['name'=>'Burgers'])->assertCreated();
        $this->getJson('/api/admin/drivers')->assertOk();
    }
    public function test_order_uses_server_price_snapshot_and_owner_scope(): void
    {
        Sanctum::actingAs($this->client);
        $response = $this->postJson('/api/orders', $this->deliveryPayload())->assertCreated();
        $orderId = $response->json('order.id');
        $response->assertJsonPath('order.total_price', '270.00');
        $this->pizza->update(['price'=>999]);
        $this->getJson("/api/orders/{$orderId}")->assertOk()->assertJsonPath('order.total_price', '270.00');
        $this->assertDatabaseHas('order_items', ['order_id'=>$orderId,'product_id'=>$this->pizza->id,'price_snapshot'=>'120.00','total'=>'240.00']);
        Sanctum::actingAs($this->other);
        $this->getJson("/api/orders/{$orderId}")->assertForbidden();
        $this->putJson("/api/orders/{$orderId}", ['customer_name'=>'Hacked'])->assertForbidden();
        $this->deleteJson("/api/orders/{$orderId}")->assertForbidden();
        $this->getJson('/api/orders')->assertOk()->assertJsonCount(0, 'orders.data');
    }
    public function test_order_validation_and_protected_fields(): void
    {
        Sanctum::actingAs($this->client);
        $payload = $this->deliveryPayload(); unset($payload['address']);
        $this->postJson('/api/orders', $payload)->assertUnprocessable()->assertJsonValidationErrors('address');
        $payload = $this->deliveryPayload(); $payload['items'][] = ['product_id'=>$this->pizza->id,'quantity'=>1];
        $this->postJson('/api/orders', $payload)->assertUnprocessable();
        $payload = $this->deliveryPayload(); $payload['status'] = 'DELIVERED';
        $this->postJson('/api/orders', $payload)->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->postJson('/api/orders', ['type'=>'dine_in','items'=>[['product_id'=>$this->pizza->id,'quantity'=>1]]])->assertUnprocessable()->assertJsonValidationErrors('table_number');
    }
    public function test_status_flow_and_driver_assignment_location_delivery(): void
    {
        Sanctum::actingAs($this->client);
        $orderId = $this->postJson('/api/orders', $this->deliveryPayload())->assertCreated()->json('order.id');
        $this->putJson("/api/orders/{$orderId}/status", ['status'=>'CONFIRMED'])->assertForbidden();
        Sanctum::actingAs($this->admin);
        $this->putJson("/api/orders/{$orderId}/status", ['status'=>'READY'])->assertUnprocessable();
        foreach (['CONFIRMED','PREPARING','READY'] as $status) {
            $this->putJson("/api/orders/{$orderId}/status", ['status'=>$status])->assertOk();
        }
        $this->putJson("/api/orders/{$orderId}/status", ['status'=>'OUT_FOR_DELIVERY'])->assertUnprocessable();
        $this->patchJson("/api/orders/{$orderId}/assign-driver", ['driver_id'=>$this->driver->id])->assertOk()->assertJsonPath('order.status', 'OUT_FOR_DELIVERY');
        $this->assertFalse($this->driver->fresh()->is_available);
        $this->patchJson("/api/orders/{$orderId}/assign-driver", ['driver_id'=>$this->driver->id])->assertUnprocessable();
        $otherDriver = Driver::create(['fname'=>'Other','lname'=>'Driver','email'=>'other-driver@test.local','phone'=>'01000000105','password'=>Hash::make('password123'),'is_available'=>true]);
        Sanctum::actingAs($otherDriver, [], 'driver');
        $this->postJson("/api/driver/orders/{$orderId}/location", ['latitude'=>25.1,'longitude'=>49.1])->assertForbidden();
        $this->putJson("/api/driver/orders/{$orderId}/status", ['status'=>'DELIVERED'])->assertForbidden();
        Sanctum::actingAs($this->driver, [], 'driver');
        $this->getJson('/api/driver/my-orders')->assertOk()->assertJsonCount(1, 'orders');
        $this->postJson("/api/driver/orders/{$orderId}/location", ['latitude'=>25.383,'longitude'=>49.586])->assertOk()->assertJsonPath('location.latitude', 25.383);
        $this->assertDatabaseHas('driver_locations', ['driver_id'=>$this->driver->id,'order_id'=>$orderId]);
        $this->putJson("/api/driver/orders/{$orderId}/status", ['status'=>'DELIVERED'])->assertOk()->assertJsonPath('order.status', 'DELIVERED');
        $this->assertTrue($this->driver->fresh()->is_available);
    }
    public function test_public_tracking_hides_private_data(): void
    {
        Sanctum::actingAs($this->client);
        $order = $this->postJson('/api/orders', $this->deliveryPayload())->assertCreated()->json('order');
        $this->app['auth']->forgetGuards();
        $response = $this->getJson('/api/orders/track/'.$order['order_number'])->assertOk();
        $response->assertJsonMissingPath('order.phone')->assertJsonMissingPath('order.address')->assertJsonMissingPath('order.driver')->assertJsonMissingPath('order.location');
    }
    public function test_driver_login_refresh_and_logout_use_driver_guard(): void
    {
        $login = $this->postJson('/api/auth/driver-login', ['email'=>'driver@test.local','password'=>'password123'])->assertOk();
        $this->assertIsString($login->json('token'));
        $login->assertJsonPath('driver.email', 'driver@test.local')->assertJsonMissingPath('driver.password');
        $token = $login->json('token');
        $newToken = $this->withToken($token)->postJson('/api/auth/driver-refresh')->assertOk()->json('token');
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/driver/my-orders')->assertUnauthorized();
        $this->app['auth']->forgetGuards();
        $this->withToken($newToken)->postJson('/api/auth/driver-logout')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->withToken($newToken)->getJson('/api/driver/my-orders')->assertUnauthorized();
    }
    public function test_demo_seeder_is_idempotent(): void
    {
        putenv('DEMO_USER_PASSWORD=Demo@Restaurant2026!');
        $_ENV['DEMO_USER_PASSWORD'] = 'Demo@Restaurant2026!';
        $_SERVER['DEMO_USER_PASSWORD'] = 'Demo@Restaurant2026!';
        (new DemoSeeder())->run();
        $counts = [User::count(), Driver::count(), Category::count(), Product::count(), Order::count()];
        (new DemoSeeder())->run();
        $this->assertSame($counts, [User::count(), Driver::count(), Category::count(), Product::count(), Order::count()]);
        $this->assertDatabaseHas('users', ['email'=>'admin@restaurant.test','role'=>'admin']);
        $this->assertDatabaseHas('orders', ['order_number'=>'DEMO-DELIVERY-001','status'=>'OUT_FOR_DELIVERY']);
    }
}
