<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['en' => 'Clothing',    'ar' => 'ملابس'],
            ['en' => 'Shoes',       'ar' => 'أحذية'],
            ['en' => 'Electronics', 'ar' => 'إلكترونيات'],
            ['en' => 'Accessories', 'ar' => 'إكسسوارات'],
            ['en' => 'Stationery',  'ar' => 'أدوات مكتبية'],
        ];


        DB::transaction(function () use ($categories) {
            foreach ($categories as $c) {
                $categoryId = DB::table('categories')->insertGetId([
                    // add any other required columns here (image, is_active, parent_id...)
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach (['en', 'ar'] as $locale) {
                    DB::table('category_translations')->insert([
                        'category_id' => $categoryId,
                        'locale'      => $locale,
                        'title'        => $c[$locale],   // change to 'title' if that's your column
                    ]);
                }
            }
        });
    }
}
