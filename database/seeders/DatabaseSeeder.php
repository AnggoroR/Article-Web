<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Post::create([
        //     'title' => 'Judul 1',
        //     'author_id' => 1,
        //     'category_id' => 1,
        //     'slug' => 'judul-1',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Eaque laudantium voluptas officia labore praesentium quia molestias eligendi, facilis minus, odit temporibus! Eos accusamus ipsum laborum animi qui. Consequuntur, expedita minus.'
        // ]);

        $this->call([CategorySeeder::class, UserSeeder::class]);
        Post::factory(100)->recycle([
            Category::all(),
            User::all()
        ])->create();
    }
}
