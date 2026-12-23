<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Driver;
use App\Models\DriverLocation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantPhone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('DEMO_USER_PASSWORD');
        if (!$password) {
            return;
        }
        DB::transaction(function () use ($password) {
            $admin = User::updateOrCreate(
                ['email' => env('DEMO_ADMIN_EMAIL', 'admin@restaurant.test')],
                ['fname' => 'Demo', 'lname' => 'Admin', 'phone' => '01000000011', 'role' => 'admin', 'password' => Hash::make($password)]
            );
            $client = User::updateOrCreate(
                ['email' => env('DEMO_CLIENT_EMAIL', 'client@restaurant.test')],
                ['fname' => 'Demo', 'lname' => 'Client', 'phone' => '01000000012', 'role' => 'client', 'password' => Hash::make($password)]
            );
            $driver = Driver::updateOrCreate(
                ['email' => env('DEMO_DRIVER_EMAIL', 'driver@restaurant.test')],
                ['fname' => 'Demo', 'lname' => 'Driver', 'phone' => '01000000013', 'password' => Hash::make($password), 'is_available' => false]
            );
            Driver::updateOrCreate(
                ['email' => env('DEMO_DRIVER_2_EMAIL', 'driver2@restaurant.test')],
                ['fname' => 'Available', 'lname' => 'Driver', 'phone' => '01000000014', 'password' => Hash::make($password), 'is_available' => true]
            );
            $restaurant = Restaurant::updateOrCreate(
                ['name' => 'Demo Restaurant'],
                ['address' => 'Demo Street, Al Ahsa', 'working_hours' => '09:00-23:00', 'logo' => null]
            );
            foreach (['01000000021', '01000000022'] as $phone) {
                RestaurantPhone::updateOrCreate(['restaurant_id' => $restaurant->id, 'phone' => $phone]);
            }
            $categories = [];
            foreach (['Pizza', 'Burgers', 'Drinks', 'Desserts'] as $name) {
                $categories[$name] = Category::updateOrCreate(['name' => $name], ['image' => null]);
            }
            $productData = [
                ['Margherita Pizza', 'Pizza', 120], ['Pepperoni Pizza', 'Pizza', 160],
                ['Classic Burger', 'Burgers', 95], ['Cheese Burger', 'Burgers', 115],
                ['Orange Juice', 'Drinks', 35], ['Soft Drink', 'Drinks', 20],
                ['Chocolate Cake', 'Desserts', 55], ['Cheesecake', 'Desserts', 65],
            ];
            $products = [];
            foreach ($productData as [$name, $category, $price]) {
                $products[$name] = Product::updateOrCreate(
                    ['name' => $name],
                    ['category_id' => $categories[$category]->id, 'description' => $name . ' demo item.', 'price' => $price, 'image' => null]
                );
            }
            $orders = [
                ['DEMO-DINE-001', 'dine_in', 'PREPARING', null, [['Margherita Pizza', 1], ['Orange Juice', 2]], ['table_number' => 5]],
                ['DEMO-TAKE-001', 'take_away', 'READY', null, [['Classic Burger', 2], ['Soft Drink', 2]], []],
                ['DEMO-DELIVERY-001', 'delivery', 'OUT_FOR_DELIVERY', $driver->id, [['Pepperoni Pizza', 1], ['Chocolate Cake', 1]], ['address' => 'Demo delivery address']],
                ['DEMO-DELIVERY-002', 'delivery', 'NEW', null, [['Cheese Burger', 1], ['Cheesecake', 1]], ['address' => 'Another demo address']],
                ['DEMO-DINE-002', 'dine_in', 'RECEIVED', null, [['Margherita Pizza', 2]], ['table_number' => 8]],
            ];
            foreach ($orders as [$number, $type, $status, $driverId, $items, $extra]) {
                $order = Order::updateOrCreate(
                    ['order_number' => $number],
                    array_merge([
                        'user_id' => $client->id,
                        'type' => $type,
                        'status' => $status,
                        'customer_name' => 'Demo Client',
                        'phone' => $client->phone,
                        'address' => null,
                        'table_number' => null,
                        'driver_id' => $driverId,
                        'total_price' => 0,
                    ], $extra)
                );
                $total = 0;
                foreach ($items as [$productName, $quantity]) {
                    $product = $products[$productName];
                    $lineTotal = round((float) $product->price * $quantity, 2);
                    OrderItem::updateOrCreate(
                        ['order_id' => $order->id, 'product_id' => $product->id],
                        ['quantity' => $quantity, 'price_snapshot' => $product->price, 'total' => $lineTotal]
                    );
                    $total += $lineTotal;
                }
                $order->forceFill(['total_price' => $total])->save();
                if ($number === 'DEMO-DELIVERY-001') {
                    DriverLocation::updateOrCreate(
                        ['driver_id' => $driver->id, 'order_id' => $order->id],
                        ['latitude' => 25.3830000, 'longitude' => 49.5860000]
                    );
                }
            }
            // Keep the seeded admin referenced so static analysers do not treat it as unused.
            $admin->touch();
        });
    }
}
