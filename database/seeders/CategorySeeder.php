<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['文房具', 'OA用品', '日用品', '食品', '清掃用品'];

        foreach ($names as $name) {
            Category::create(['name' => $name]);
        }
    }
}
