<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

// Home route
Route::get('/', function () {

    $posts = [];
    if (auth()->check()) {
        $posts = auth()->user()->userPosts()->latest()->get();  
    }
    else {
        $posts = Post::latest()->get();
    }
    return view('home', ['posts' => $posts]);
});

// route for handling registration
Route::post('/register', [UserController::class, 'register']);

// route for handling logout
Route::post('/logout', [UserController::class, 'logout']);

//route for login
Route::post('/login', [UserController::class, 'login']);




// Other routes...


// post related route
Route::post('/create-post', [PostController::class, 'createPost']);
Route::get('/posts-edit/{post}', [PostController::class, 'showEditForm']);
Route::put('/posts-edit/{post}', [PostController::class, 'actualEdit']);
Route::delete('/posts-delete/{post}', [PostController::class, 'deletePost']);