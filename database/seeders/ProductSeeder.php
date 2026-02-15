<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryPhone = Category::where('slug', 'dien-thoai-phu-kien')->first();
        $categoryLaptop = Category::where('slug', 'laptop-may-tinh')->first();
        $categoryNam = Category::where('slug', 'thoi-trang-nam')->first();
        $categoryNu = Category::where('slug', 'thoi-trang-nu')->first();
        $categoryDongHo = Category::where('slug', 'dong-ho')->first();
        $categoryGiaDung = Category::where('slug', 'dien-gia-dung')->first();

        $products = [
            // Điện thoại & Phụ kiện
            [
                'category' => $categoryPhone,
                'name' => 'iPhone 15 Pro Max 256GB',
                'slug' => 'iphone-15-pro-max-256gb',
                'sku' => 'IP15PM256',
                'description' => 'iPhone 15 Pro Max với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch. Titan tự nhiên, bộ nhớ 256GB.',
                'short_description' => 'Flagship Apple, chip A17 Pro, camera 48MP.',
                'price' => 34990000,
                'sale_price' => 32990000,
                'stock' => 50,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=400',
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=600',
                    'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=600',
                ],
            ],
            [
                'category' => $categoryPhone,
                'name' => 'Samsung Galaxy S24 Ultra',
                'slug' => 'samsung-galaxy-s24-ultra',
                'sku' => 'SGS24U',
                'description' => 'Galaxy S24 Ultra với bút S Pen, camera 200MP, màn hình Dynamic AMOLED 2X. AI tích hợp mạnh mẽ.',
                'short_description' => 'Flagship Samsung, S Pen, camera 200MP.',
                'price' => 30990000,
                'sale_price' => 28990000,
                'stock' => 35,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1610945265064-0e4e4ef2bc2d?w=400',
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1610945265064-0e4e4ef2bc2d?w=600',
                    'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600',
                ],
            ],
            [
                'category' => $categoryPhone,
                'name' => 'Tai nghe AirPods Pro 2',
                'slug' => 'tai-nghe-airpods-pro-2',
                'sku' => 'APP2',
                'description' => 'Tai nghe không dây chống ồn chủ động, chip H2, âm thanh không gian. Sạc MagSafe.',
                'short_description' => 'Chống ồn chủ động, chip H2.',
                'price' => 5990000,
                'sale_price' => null,
                'stock' => 100,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1600294037681-c80b4cb5b434?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1600294037681-c80b4cb5b434?w=600',
                ],
            ],
            [
                'category' => $categoryPhone,
                'name' => 'Sạc dự phòng 20000mAh',
                'slug' => 'sac-du-phong-20000mah',
                'sku' => 'SDP20K',
                'description' => 'Sạc dự phòng dung lượng 20000mAh, 2 cổng USB, 1 cổng Type-C, hỗ trợ sạc nhanh 22.5W.',
                'short_description' => '20000mAh, sạc nhanh 22.5W.',
                'price' => 450000,
                'sale_price' => 399000,
                'stock' => 200,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=600',
                ],
            ],
            // Laptop
            [
                'category' => $categoryLaptop,
                'name' => 'MacBook Pro 14 inch M3 Pro',
                'slug' => 'macbook-pro-14-m3-pro',
                'sku' => 'MBP14M3',
                'description' => 'MacBook Pro 14 inch với chip M3 Pro, 18GB RAM, SSD 512GB. Màn hình Liquid Retina XDR.',
                'short_description' => 'Chip M3 Pro, 18GB RAM, 512GB SSD.',
                'price' => 52990000,
                'sale_price' => 49990000,
                'stock' => 20,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400',
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600',
                    'https://images.unsplash.com/photo-1496181133206-80ce9b88a3c8?w=600',
                ],
            ],
            [
                'category' => $categoryLaptop,
                'name' => 'Laptop Asus ROG Strix G16',
                'slug' => 'laptop-asus-rog-strix-g16',
                'sku' => 'ROGG16',
                'description' => 'Laptop gaming RTX 4060, CPU Intel Core i7-13650HX, RAM 16GB, màn hình 16 inch 165Hz.',
                'short_description' => 'Gaming RTX 4060, i7-13650HX.',
                'price' => 35990000,
                'sale_price' => null,
                'stock' => 15,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600',
                ],
            ],
            [
                'category' => $categoryLaptop,
                'name' => 'Chuột không dây Logitech MX Master 3S',
                'slug' => 'chuot-logitech-mx-master-3s',
                'sku' => 'MXM3S',
                'description' => 'Chuột không dây cao cấp cho văn phòng, 7 nút có thể lập trình, cuộn siêu mượt.',
                'short_description' => 'Chuột văn phòng cao cấp, 7 nút.',
                'price' => 2490000,
                'sale_price' => 2190000,
                'stock' => 80,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600',
                ],
            ],
            // Thời trang Nam
            [
                'category' => $categoryNam,
                'name' => 'Áo thun nam basic cotton',
                'slug' => 'ao-thun-nam-basic-cotton',
                'sku' => 'ATNBC',
                'description' => 'Áo thun nam chất liệu cotton 100%, form regular, nhiều màu. Size S, M, L, XL.',
                'short_description' => 'Cotton 100%, form regular.',
                'price' => 199000,
                'sale_price' => 149000,
                'stock' => 300,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400',
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600',
                    'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=600',
                ],
            ],
            [
                'category' => $categoryNam,
                'name' => 'Quần jean nam slim fit',
                'slug' => 'quan-jean-nam-slim-fit',
                'sku' => 'QJNSF',
                'description' => 'Quần jean nam form slim fit, vải denim co giãn. Size 28-34.',
                'short_description' => 'Slim fit, denim co giãn.',
                'price' => 449000,
                'sale_price' => 399000,
                'stock' => 120,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600',
                ],
            ],
            // Thời trang Nữ
            [
                'category' => $categoryNu,
                'name' => 'Váy midi nữ công sở',
                'slug' => 'vay-midi-nu-cong-so',
                'sku' => 'VMNCS',
                'description' => 'Váy midi dáng A, chất vải lụa mix polyester, phù hợp công sở. Size S, M, L.',
                'short_description' => 'Dáng A, vải lụa mix.',
                'price' => 389000,
                'sale_price' => 329000,
                'stock' => 90,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400',
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600',
                    'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600',
                ],
            ],
            [
                'category' => $categoryNu,
                'name' => 'Túi xách nữ da thật',
                'slug' => 'tui-xach-nu-da-that',
                'sku' => 'TXNDT',
                'description' => 'Túi xách nữ da thật, thiết kế tối giản, khóa kéo kim loại. Màu đen, nâu.',
                'short_description' => 'Da thật, thiết kế tối giản.',
                'price' => 899000,
                'sale_price' => null,
                'stock' => 45,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600',
                ],
            ],
            // Đồng hồ
            [
                'category' => $categoryDongHo,
                'name' => 'Đồng hồ nam dây da',
                'slug' => 'dong-ho-nam-day-da',
                'sku' => 'DHNDD',
                'description' => 'Đồng hồ nam mặt tròn 40mm, dây da thật, máy quartz Nhật. Chống nước 3ATM.',
                'short_description' => 'Mặt 40mm, dây da, máy quartz.',
                'price' => 1290000,
                'sale_price' => 999000,
                'stock' => 60,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400',
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600',
                    'https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?w=600',
                ],
            ],
            [
                'category' => $categoryDongHo,
                'name' => 'Apple Watch Series 9 GPS 41mm',
                'slug' => 'apple-watch-series-9-gps-41mm',
                'sku' => 'AWS941',
                'description' => 'Apple Watch S9, màn hình Retina, chip S9, đo nhịp tim, SpO2, theo dõi giấc ngủ.',
                'short_description' => 'Chip S9, đo SpO2, theo dõi giấc ngủ.',
                'price' => 9990000,
                'sale_price' => 9490000,
                'stock' => 25,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=600',
                ],
            ],
            // Điện gia dụng
            [
                'category' => $categoryGiaDung,
                'name' => 'Nồi cơm điện 1.8L',
                'slug' => 'noi-com-dien-1-8l',
                'sku' => 'NCD18',
                'description' => 'Nồi cơm điện dung tích 1.8L, nắp rời, lòng nồi chống dính. Phù hợp 4-6 người.',
                'short_description' => '1.8L, nắp rời, chống dính.',
                'price' => 590000,
                'sale_price' => 499000,
                'stock' => 150,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=600',
                ],
            ],
            [
                'category' => $categoryGiaDung,
                'name' => 'Máy xay sinh tố đa năng',
                'slug' => 'may-xay-sinh-to-da-nang',
                'sku' => 'MXSTDN',
                'description' => 'Máy xay sinh tố công suất 400W, cối thủy tinh, 2 tốc độ. Xay trái cây, rau củ, đá.',
                'short_description' => '400W, cối thủy tinh, 2 tốc độ.',
                'price' => 450000,
                'sale_price' => 399000,
                'stock' => 100,
                'unit' => 'cái',
                'thumbnail' => 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=400',
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=600',
                ],
            ],
        ];

        foreach ($products as $index => $data) {
            $category = $data['category'];
            $images = $data['images'];
            unset($data['category'], $data['images']);

            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'category_id' => $category->id,
                ])
            );

            ProductImage::where('product_id', $product->id)->delete();
            foreach ($images as $i => $path) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt' => $product->name . ' - Ảnh ' . ($i + 1),
                    'sort_order' => $i,
                    'is_primary' => $i === 0,
                ]);
            }
        }
    }
}
