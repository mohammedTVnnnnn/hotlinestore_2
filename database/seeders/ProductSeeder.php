<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->command->info('No categories found. Please run CategorySeeder first.');
            return;
        }

        $products = [
            [
                'name' => 'لابتوب ديل Inspiron 15',
                'description' => 'لابتوب عالي الأداء مع معالج Intel Core i7 وذاكرة 16GB',
                'price' => 8999.99,
                'stock' => 25,
                'category_id' => $categories->where('name', 'أجهزة الكمبيوتر')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'آيفون 15 برو',
                'description' => 'أحدث إصدار من آيفون مع كاميرا محسنة وبطارية طويلة الأمد',
                'price' => 12999.99,
                'stock' => 15,
                'category_id' => $categories->where('name', 'الهواتف الذكية')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'سامسونج جالاكسي S24',
                'description' => 'هاتف ذكي متطور مع شاشة 6.2 بوصة وكاميرا 200 ميجابكسل',
                'price' => 10999.99,
                'stock' => 20,
                'category_id' => $categories->where('name', 'الهواتف الذكية')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'ماك بوك إير M2',
                'description' => 'لابتوب Apple مع شريحة M2 وأداء استثنائي',
                'price' => 15999.99,
                'stock' => 10,
                'category_id' => $categories->where('name', 'أجهزة الكمبيوتر')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'سماعات AirPods Pro',
                'description' => 'سماعات لاسلكية مع إلغاء ضوضاء نشط',
                'price' => 2999.99,
                'stock' => 50,
                'category_id' => $categories->where('name', 'الإلكترونيات')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'تابلت iPad Air',
                'description' => 'تابلت متطور مع شاشة 10.9 بوصة وأداء عالي',
                'price' => 7999.99,
                'stock' => 18,
                'category_id' => $categories->where('name', 'الأجهزة اللوحية')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'كاميرا كانون EOS R6',
                'description' => 'كاميرا احترافية مع عدسة 24-70mm',
                'price' => 18999.99,
                'stock' => 8,
                'category_id' => $categories->where('name', 'الكاميرات')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'سماعات سوني WH-1000XM5',
                'description' => 'سماعات رأس لاسلكية مع إلغاء ضوضاء متقدم',
                'price' => 3999.99,
                'stock' => 30,
                'category_id' => $categories->where('name', 'الإلكترونيات')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'ساعة آبل Apple Watch Series 9',
                'description' => 'ساعة ذكية مع تتبع اللياقة والصحة',
                'price' => 4999.99,
                'stock' => 40,
                'category_id' => $categories->where('name', 'الإلكترونيات')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'جهاز ألعاب PlayStation 5',
                'description' => 'جهاز ألعاب الجيل الجديد مع 4K وRay Tracing',
                'price' => 11999.99,
                'stock' => 12,
                'category_id' => $categories->where('name', 'أجهزة الألعاب')->first()->id ?? $categories->first()->id,
                'status' => true,
            ],
            [
                'name' => 'لوحة مفاتيح ميكانيكية',
                'description' => 'لوحة مفاتيح RGB مع مفاتيح ميكانيكية',
                'price' => 1299.99,
                'stock' => 0,
                'category_id' => $categories->where('name', 'أجهزة الكمبيوتر')->first()->id ?? $categories->first()->id,
                'status' => false,
            ],
            [
                'name' => 'ماوس لاسلكي',
                'description' => 'ماوس لاسلكي عالي الدقة مع بطارية طويلة الأمد',
                'price' => 899.99,
                'stock' => 0,
                'category_id' => $categories->where('name', 'أجهزة الكمبيوتر')->first()->id ?? $categories->first()->id,
                'status' => false,
            ]
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        $this->command->info('Products seeded successfully!');
    }
}