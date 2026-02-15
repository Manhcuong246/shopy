<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Điện thoại & Phụ kiện',
                'slug' => 'dien-thoai-phu-kien',
                'description' => 'Điện thoại thông minh, tai nghe, sạc dự phòng, ốp lưng và phụ kiện chính hãng.',
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Laptop & Máy tính',
                'slug' => 'laptop-may-tinh',
                'description' => 'Laptop, PC lắp ráp, màn hình, bàn phím, chuột và linh kiện máy tính.',
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a3c8?w=400',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Thời trang Nam',
                'slug' => 'thoi-trang-nam',
                'description' => 'Áo thun, áo sơ mi, quần jean, quần âu, giày dép nam thời trang.',
                'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=400',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Thời trang Nữ',
                'slug' => 'thoi-trang-nu',
                'description' => 'Váy, áo nữ, túi xách, giày dép nữ, phụ kiện thời trang.',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Đồng hồ',
                'slug' => 'dong-ho',
                'description' => 'Đồng hồ nam, nữ, thông minh, cao cấp chính hãng.',
                'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Điện gia dụng',
                'slug' => 'dien-gia-dung',
                'description' => 'Tủ lạnh, máy giặt, quạt, nồi cơm điện, thiết bị nhà bếp.',
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
