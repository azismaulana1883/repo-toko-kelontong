<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $seller1 = User::create(['name' => 'Admin Gadget', 'email' => 'admin@admin.com', 'password' => Hash::make('password123'), 'role' => 'seller']);
        $store1 = Store::create(['user_id' => $seller1->id, 'name' => 'Toko Gadget Pusat', 'slug' => 'toko-gadget-pusat', 'description' => 'Pusat gadget terbaik dan terlengkap']);

        $seller2 = User::create(['name' => 'Admin Home', 'email' => 'seller2@admin.com', 'password' => Hash::make('password123'), 'role' => 'seller']);
        $store2 = Store::create(['user_id' => $seller2->id, 'name' => 'Home Smart Official', 'slug' => 'home-smart-official', 'description' => 'Peralatan rumah pintar terpercaya']);

        $products = [
            [
                'store_id' => $store1->id,
                'category' => 'gadget-pilihan',
                'name' => 'Orbit Pro Wireless Earbuds',
                'slug' => 'orbit-pro-wireless-earbuds',
                'description' => 'Earbuds dengan ANC, baterai 32 jam, mode transparansi, dan charging case super ringkas.',
                'price' => 899000,
                'compare_price' => 1099000,
                'stock' => 32,
                'is_featured' => true,
                'badge' => 'Best Seller',
                'image_url' => 'https://images.unsplash.com/photo-1588423771073-b8903fbb85b5?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.9,
                'sold_count' => 1540,
            ],
            [
                'store_id' => $store1->id,
                'category' => 'gadget-pilihan',
                'name' => 'Nebula Mechanical Keyboard',
                'slug' => 'nebula-mechanical-keyboard',
                'description' => 'Keyboard 75% hot-swappable dengan koneksi tri-mode dan keycap premium PBT.',
                'price' => 1299000,
                'compare_price' => 1499000,
                'stock' => 16,
                'is_featured' => true,
                'badge' => 'Flash Sale',
                'image_url' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.8,
                'sold_count' => 870,
            ],
            [
                'store_id' => $store1->id,
                'category' => 'gadget-pilihan',
                'name' => 'Volt 65W GaN Charger',
                'slug' => 'volt-65w-gan-charger',
                'description' => 'Charger mungil 3 port dengan output cepat untuk laptop, tablet, dan ponsel.',
                'price' => 349000,
                'compare_price' => 429000,
                'stock' => 45,
                'is_featured' => false,
                'badge' => 'Baru',
                'image_url' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.7,
                'sold_count' => 680,
            ],
            [
                'store_id' => $store2->id,
                'category' => 'rumah-cerdas',
                'name' => 'Halo Smart LED Strip',
                'slug' => 'halo-smart-led-strip',
                'description' => 'Lampu strip RGBIC dengan sinkronisasi musik dan kontrol penuh dari aplikasi.',
                'price' => 459000,
                'compare_price' => 569000,
                'stock' => 25,
                'is_featured' => true,
                'badge' => 'Rumah Pintar',
                'image_url' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.8,
                'sold_count' => 421,
            ],
            [
                'store_id' => $store2->id,
                'category' => 'rumah-cerdas',
                'name' => 'Aero Purifier Mini',
                'slug' => 'aero-purifier-mini',
                'description' => 'Air purifier compact dengan filter HEPA H13 dan mode tidur senyap.',
                'price' => 1499000,
                'compare_price' => 1699000,
                'stock' => 12,
                'is_featured' => false,
                'badge' => 'Pilihan Rumah',
                'image_url' => 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.9,
                'sold_count' => 312,
            ],
            [
                'store_id' => $store1->id,
                'category' => 'hobi-lifestyle',
                'name' => 'Stride Smart Bottle',
                'slug' => 'stride-smart-bottle',
                'description' => 'Botol minum stainless dengan pengingat hidrasi dan display temperatur.',
                'price' => 279000,
                'compare_price' => 359000,
                'stock' => 52,
                'is_featured' => false,
                'badge' => 'Favorit',
                'image_url' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.6,
                'sold_count' => 902,
            ],
            [
                'store_id' => $store2->id,
                'category' => 'hobi-lifestyle',
                'name' => 'Canvas Daily Sling Bag',
                'slug' => 'canvas-daily-sling-bag',
                'description' => 'Tas selempang harian anti-air dengan ruang terpisah untuk gadget dan aksesoris.',
                'price' => 389000,
                'compare_price' => 479000,
                'stock' => 28,
                'is_featured' => true,
                'badge' => 'Tokonya Lagi Ngebut',
                'image_url' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.8,
                'sold_count' => 1304,
            ],
            [
                'store_id' => $store2->id,
                'category' => 'hobi-lifestyle',
                'name' => 'Polaroid Pocket Printer',
                'slug' => 'polaroid-pocket-printer',
                'description' => 'Printer foto mini untuk journaling, travel, dan hadiah personal yang cepat dicetak.',
                'price' => 1199000,
                'compare_price' => 1399000,
                'stock' => 9,
                'is_featured' => false,
                'badge' => 'Giftable',
                'image_url' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80',
                'rating' => 4.7,
                'sold_count' => 286,
            ],
        ];

        foreach ($products as $product) {
            $category = Category::query()->where('slug', $product['category'])->firstOrFail();

            unset($product['category']);

            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [...$product, 'category_id' => $category->id],
            );
        }
    }
}
