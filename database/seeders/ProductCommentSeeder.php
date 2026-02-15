<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductComment;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductCommentSeeder extends Seeder
{
    public function run(): void
    {
        $nguyenvana = User::where('email', 'nguyenvana@example.com')->first();
        $tranthib = User::where('email', 'tranthib@example.com')->first();
        $levanc = User::where('email', 'levanc@example.com')->first();
        if (!$nguyenvana || !$tranthib || !$levanc) {
            return;
        }
        $products = Product::take(10)->get();
        $comments = [
            ['user' => $nguyenvana, 'product_index' => 0, 'content' => 'Điện thoại rất đẹp, pin trâu. Giao hàng nhanh.', 'rating' => 5],
            ['user' => $tranthib, 'product_index' => 0, 'content' => 'Đã mua 2 lần, hài lòng.', 'rating' => 5],
            ['user' => $nguyenvana, 'product_index' => 1, 'content' => 'S Pen tiện, camera chụp đẹp.', 'rating' => 4],
            ['user' => $tranthib, 'product_index' => 4, 'content' => 'MacBook dùng mượt, màn hình sắc nét.', 'rating' => 5],
            ['user' => $levanc, 'product_index' => 4, 'content' => 'Giá hơi cao nhưng xứng đáng.', 'rating' => 4],
            ['user' => $nguyenvana, 'product_index' => 7, 'content' => 'Áo cotton mềm, size vừa.', 'rating' => 5],
            ['user' => $tranthib, 'product_index' => 9, 'content' => 'Váy đẹp, mặc đi làm rất hợp.', 'rating' => 5],
        ];
        foreach ($comments as $c) {
            $product = $products->get($c['product_index']);
            if (!$product) {
                continue;
            }
            ProductComment::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'user_id' => $c['user']->id,
                ],
                [
                    'content' => $c['content'],
                    'rating' => $c['rating'],
                ]
            );
        }
    }
}
