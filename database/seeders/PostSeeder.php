<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();          // ambil user id paling awal
        $cat  = Category::first();      // ambil category id paling awal

        Post::create([
            'user_id' => $user->id,
            'category_id' => $cat->id,
            'title' => 'Learn Laravel Basic',
            'body' => 'Ini adalah tutorial dasar Laravel.'
        ]);
    }
}
