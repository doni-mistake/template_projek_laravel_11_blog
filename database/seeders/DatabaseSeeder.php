<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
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

;

        // // Membuat 3 category
        // Category::create([
        //     'name'=> 'Teknologi',
        //     'slug'=> 'teknologi',
        // ]);

        // // Membuat 1 post
        // Post::create([
        //     'title'=> 'Post Pertama',
        //     'author_id'=> 1,
        //    'category_id'=> 1,
        //    'slug'=>'post-pertama',
        //    'body'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Autem aperiam cumque voluptate nisi tenetur doloremque saepe, amet natus tempora similique odit repellendus, numquam porro accusantium labore. Est tenetur vel laborum!',
        // ]);

        // User::factory(10)->create();



        // User::factory()->create([
            
        //     'name' => 'donimartian',
        //     'email'=> 'donny@gmail.com',
            
        // ]);


        $this->call([CategorySeeder::class, UserSeeder::class]);

       Post::factory(100)->recycle([

        Category::all(),
        User::all()
        
        ])->create();



       
    }
}
