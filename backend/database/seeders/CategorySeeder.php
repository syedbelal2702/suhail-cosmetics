<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Brands', 'slug' => 'brands', 'order' => 1, 'status' => true],
            ['name' => 'New', 'slug' => 'new', 'order' => 2, 'status' => true],
            ['name' => 'Hair Care', 'slug' => 'hair-care', 'order' => 3, 'status' => true],
            ['name' => 'Skin Care', 'slug' => 'skin-care', 'order' => 4, 'status' => true],
            ['name' => 'Hair Pieces', 'slug' => 'hair-pieces', 'order' => 5, 'status' => true],
            ['name' => 'Wigs', 'slug' => 'wigs', 'order' => 6, 'status' => true],
            ['name' => 'Accessories', 'slug' => 'accessories', 'order' => 7, 'status' => true],
            ['name' => 'Men', 'slug' => 'men', 'order' => 8, 'status' => true],
            ['name' => 'Kids', 'slug' => 'kids', 'order' => 9, 'status' => true],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert($category);
        }
        
        $this->command->info('Categories seeded successfully!');
    }
}