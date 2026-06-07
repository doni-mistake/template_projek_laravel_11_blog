<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Category::factory(3)->create(),
        // membuat 5 kategori secara acak untuk nama dan slug

        Category::create([
        'name'=> 'Teknologi',
        'slug'=> 'teknologi',
        'color'=> 'red',
        ]);

        Category::create([
        'name'=> 'Pemrograman',
    'slug'=> 'pemrograman',
    'color'=> 'blue',
]);

Category::create([
    'name'=> 'Game',
    'slug'=> 'game',
    'color'=> 'yellow',
]);

Category::create([
    'name'=> 'Olahraga',
    'slug'=> 'olahraga',
    'color'=> 'green',
]);

Category::create([
    'name'=> 'Musik',
    'slug'=> 'musik',
    'color'=> 'purple',
]);

    }
}
