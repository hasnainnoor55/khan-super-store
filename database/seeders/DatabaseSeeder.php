<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * TEST DATA ONLY. Creates fake orders (emails end with @demo.local) so the
 * dashboard charts have something to show. Remove them again with:
 *   App\Models\Order::where('email', 'like', '%@demo.local')->delete();
 */
class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::where('is_active', true)->get();

        if ($products->isEmpty()) {
            $this->command->error('No products found. Run: php artisan db:seed');

            return;
        }

        // How often each status appears (completed is the most common)
        $pool = array_merge(
            array_fill(0, 2, Order::STATUS_PENDING),
            array_fill(0, 2, Order::STATUS_CONFIRMED),
            array_fill(0, 1, Order::STATUS_PREPARING),
            array_fill(0, 1, Order::STATUS_OUT_FOR_DELIVERY),
            array_fill(0, 6, Order::STATUS_COMPLETED),
            array_fill(0, 1, Order::STATUS_CANCELLED),
        );

        $names = ['Ali Raza', 'Sara Khan', 'Ahmed Ali', 'Fatima Noor', 'Usman Tariq', 'Ayesha Malik', 'Bilal Hussain', 'Hina Shah'];
        $freeFrom = (float) config('store.free_delivery_above');

        DB::transaction(function () use ($products, $pool, $names, $freeFrom) {
            for ($i = 0; $i < 40; $i++) {
                $date = now()->subDays(random_int(0, 29))->setTime(random_int(9, 21), random_int(0, 59), random_int(0, 59));

                // Next free order number for that day
                $prefix = 'KSS-' . $date->format('Ymd') . '-';
                $last = Order::where('order_number', 'like', $prefix . '%')->orderByDesc('order_number')->value('order_number');
                $number = $prefix . str_pad((string) ($last ? ((int) substr($last, -4)) + 1 : 1), 4, '0', STR_PAD_LEFT);

                $items = [];
                $subtotal = 0.0;
                foreach ($products->random(random_int(1, 4)) as $product) {
                    $quantity = random_int(1, 3);
                    $line = round((float) $product->price * $quantity, 2);
                    $subtotal += $line;
                    $items[] = [$product, $quantity, $line];
                }

                $delivery = ($freeFrom > 0 && $subtotal >= $freeFrom) ? 0.0 : (float) config('store.delivery_charge');
                $name = $names[array_rand($names)];

                $order = new Order([
                    'order_number' => $number,
                    'user_id' => null,
                    'customer_name' => $name,
                    'phone' => '0300 0000000',
                    'email' => 'demo' . ($i + 1) . '@demo.local',
                    'address' => 'Demo address, House 1, Street 1',
                    'area' => 'Musharaf Colony',
                    'city' => 'Karachi',
                    'notes' => null,
                    'subtotal' => round($subtotal, 2),
                    'delivery_charge' => $delivery,
                    'total' => round($subtotal + $delivery, 2),
                    'payment_method' => 'cod',
                    'status' => $pool[array_rand($pool)],
                ]);
                $order->created_at = $date;
                $order->updated_at = $date;
                $order->save();

                foreach ($items as [$product, $quantity, $line]) {
                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_image' => $product->image,
                        'price' => $product->price,
                        'quantity' => $quantity,
                        'subtotal' => $line,
                    ]);
                }
            }
        });

        $this->command->info('40 demo orders created (emails end with @demo.local).');
    }
}