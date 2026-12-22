<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = DB::table('categories')->pluck('id');

        if ($categoryIds->isEmpty()) {
            $this->command->error('No categories found. Seed or create categories first.');
            return;
        }

        $products = [
            ['price' => 25.50,   'stock' => 100, 'is_active' => true,  'en' => ['Cotton T-Shirt', 'Soft everyday cotton t-shirt.'],       'ar' => ['تيشيرت قطن', 'تيشيرت قطن ناعم للاستخدام اليومي.']],
            ['price' => 79.99,   'stock' => 50,  'is_active' => true,  'en' => ['Running Shoes', 'Lightweight shoes for running.'],       'ar' => ['حذاء جري', 'حذاء خفيف الوزن للجري.']],
            ['price' => 12.00,   'stock' => 200, 'is_active' => true,  'en' => ['Water Bottle', 'Stainless steel, 750ml.'],              'ar' => ['زجاجة مياه', 'ستانلس ستيل سعة 750 مل.']],
            ['price' => 149.00,  'stock' => 20,  'is_active' => true,  'en' => ['Wireless Headphones', 'Bluetooth over-ear headphones.'], 'ar' => ['سماعات لاسلكية', 'سماعات بلوتوث فوق الأذن.']],
            ['price' => 35.75,   'stock' => 75,  'is_active' => true,  'en' => ['Backpack', 'Water-resistant 20L backpack.'],             'ar' => ['حقيبة ظهر', 'حقيبة مقاومة للماء سعة 20 لتر.']],
            ['price' => 9.99,    'stock' => 300, 'is_active' => true,  'en' => ['Notebook', 'A5 ruled notebook, 120 pages.'],             'ar' => ['دفتر ملاحظات', 'دفتر A5 مسطر 120 صفحة.']],
            ['price' => 199.99,  'stock' => 5,   'is_active' => true,  'en' => ['Smart Watch', 'Fitness tracking smart watch.'],          'ar' => ['ساعة ذكية', 'ساعة ذكية لتتبع اللياقة.']],
            ['price' => 45.00,   'stock' => 0,   'is_active' => true,  'en' => ['Desk Lamp', 'LED desk lamp with dimmer.'],               'ar' => ['مصباح مكتب', 'مصباح LED مع التحكم في الإضاءة.']],
            ['price' => 59.90,   'stock' => 40,  'is_active' => false, 'en' => ['Sunglasses', 'UV400 protection sunglasses.'],            'ar' => ['نظارة شمس', 'نظارة شمس بحماية UV400.']],
            ['price' => 18.25,   'stock' => 150, 'is_active' => true,  'en' => ['Phone Case', 'Shockproof silicone phone case.'],         'ar' => ['جراب موبايل', 'جراب سيليكون مقاوم للصدمات.']],
        ];


        DB::transaction(function () use ($products, $categoryIds) {
            foreach ($products as $i => $p) {
                $productId = DB::table('products')->insertGetId([
                    'category_id' => $categoryIds->random(),
                    'image'       => 'products/sample-' . ($i + 1) . '.jpg',
                    'price'       => $p['price'],
                    'stock'       => $p['stock'],
                    'is_active'   => $p['is_active'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                foreach (['en', 'ar'] as $locale) {
                    DB::table('product_translations')->insert([
                        'product_id'  => $productId,
                        'locale'      => $locale,
                        'title'       => $p[$locale][0],
                        'description' => $p[$locale][1],
                    ]);
                }
            }
        });
    }
}

