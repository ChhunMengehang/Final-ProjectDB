<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

    Route::resource('categories', CategoryController::class);
    Route::resource('tasks', TaskController::class);
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])
    ->name('search');
    // Routes accessible by everyone logged in
// Routes accessible by everyone logged in
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('tasks', TaskController::class);
    Route::resource('categories', CategoryController::class); // <-- MOVE THIS HERE
});

// Leave this empty or use it for actual admin-only panels later
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin specific routes go here
});
Route::get('/force-admin', function() {
    \App\Models\User::where('email', 'your-real-email@example.com')->update(['role' => 'admin']);
    return 'Success! Your account is now an Admin. You can delete this route now.';
});


