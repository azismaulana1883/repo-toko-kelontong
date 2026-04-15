<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        collect([
            [
                'name' => 'Gadget Pilihan',
                'slug' => 'gadget-pilihan',
                'description' => 'Perangkat harian yang bikin setup kerja dan gaming makin rapi.',
            ],
            [
                'name' => 'Rumah Cerdas',
                'slug' => 'rumah-cerdas',
                'description' => 'Aksesoris smart home biar rumah terasa modern dan efisien.',
            ],
            [
                'name' => 'Hobi & Lifestyle',
                'slug' => 'hobi-lifestyle',
                'description' => 'Item estetik dan fungsional buat gaya hidup aktif.',
            ],
        ])->each(function (array $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        });
    }
}
