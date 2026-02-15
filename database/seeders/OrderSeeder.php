<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'nguyenvana@example.com')->first();
        $user2 = User::where('email', 'tranthib@example.com')->first();

        $products = Product::active()->take(6)->get();
        if ($products->isEmpty()) {
            return;
        }

        $ordersData = [
            [
                'code' => 'DH202502150001',
                'user' => $user,
                'customer_name' => 'Nguyễn Văn A',
                'customer_email' => 'nguyenvana@example.com',
                'customer_phone' => '0912345678',
                'customer_address' => '456 Đường XYZ, Quận 3, TP.HCM',
                'note' => 'Giao giờ hành chính',
                'status' => 'delivered',
                'payment_status' => 'paid',
                'payment_method' => 'cod',
                'items' => [
                    ['product' => $products[0], 'quantity' => 1],
                    ['product' => $products[1], 'quantity' => 2],
                ],
            ],
            [
                'code' => 'DH202502150002',
                'user' => $user,
                'customer_name' => 'Nguyễn Văn A',
                'customer_email' => 'nguyenvana@example.com',
                'customer_phone' => '0912345678',
                'customer_address' => '456 Đường XYZ, Quận 3, TP.HCM',
                'note' => null,
                'status' => 'shipping',
                'payment_status' => 'paid',
                'payment_method' => 'bank_transfer',
                'items' => [
                    ['product' => $products[2], 'quantity' => 1],
                    ['product' => $products[3], 'quantity' => 3],
                ],
            ],
            [
                'code' => 'DH202502150003',
                'user' => $user2,
                'customer_name' => 'Trần Thị B',
                'customer_email' => 'tranthib@example.com',
                'customer_phone' => '0987654321',
                'customer_address' => '789 Đường DEF, Quận 7, TP.HCM',
                'note' => 'Gọi trước khi giao',
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => 'cod',
                'items' => [
                    ['product' => $products[4], 'quantity' => 1],
                    ['product' => $products[5], 'quantity' => 2],
                ],
            ],
        ];

        foreach ($ordersData as $data) {
            $user = $data['user'];
            $items = $data['items'];
            $code = $data['code'] ?? Order::generateCode();
            unset($data['user'], $data['items'], $data['code']);

            $subtotal = 0;
            foreach ($items as $item) {
                $p = $item['product'];
                $price = $p->sale_price && $p->sale_price < $p->price ? $p->sale_price : $p->price;
                $subtotal += $price * $item['quantity'];
            }
            $shippingFee = 30000;
            $total = $subtotal + $shippingFee;

            $order = Order::updateOrCreate(
                ['code' => $code],
                [
                    'user_id' => $user?->id,
                    'customer_name' => $data['customer_name'],
                    'customer_email' => $data['customer_email'],
                    'customer_phone' => $data['customer_phone'],
                    'customer_address' => $data['customer_address'],
                    'note' => $data['note'],
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'total' => $total,
                    'status' => $data['status'],
                    'payment_status' => $data['payment_status'],
                    'payment_method' => $data['payment_method'],
                ]
            );
            $order->items()->delete();

            foreach ($items as $item) {
                $p = $item['product'];
                $price = $p->sale_price && $p->sale_price < $p->price ? $p->sale_price : $p->price;
                $qty = $item['quantity'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'product_sku' => $p->sku,
                    'price' => $price,
                    'quantity' => $qty,
                    'total' => $price * $qty,
                ]);
            }
        }
    }
}
