<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Programming']);
        Category::create(['name' => 'Design']);
        Category::create(['name' => 'Business']);
    }
}
