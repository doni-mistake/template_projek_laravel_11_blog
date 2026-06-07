<?php

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Models\User;


Route::get('/', function () {
    return view('home', ['title' => 'Halaman Home Page']);
});

Route::get('about', function () {
    return view('about', ['title' => 'Halaman About Page', 'nama' => 'Doni']);
});

Route::get('contact', function () {
    return view('contact', ['title' => 'Halaman Contact Page']);
});

Route::get('posts', function () {
    // $posts = Post::with(['author', 'category'])->latest()->get();

    return view('posts', ['title' => 'Halaman Blog Page', 'posts' => Post::filter(request
    (['search' , 'category' , 'author']))->latest()->Paginate(6)->withQueryString()]);
});

Route::get('/posts/{post:slug}', function (Post $post) {
    return view('post', ['title' => 'Single Post', 'post' => $post]); 
});

Route::get('/authors/{user:username}', function (User $user) {
    // $posts = $user->posts->load('author', 'category');
    return view('posts', ['title' => count($user->posts) . ' Article by ' . $user->name, 'posts' => $user->posts]);
});

Route::get('/categories/{category:slug}', function (Category $category) {
    // $posts = $category->posts->load('author', 'category');
    return view('posts', ['title' => 'Article in Category : ' . $category->name, 'posts' => $category->posts]);
});
