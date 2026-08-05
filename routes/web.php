<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;

// Guest routes (only accessible when NOT logged in)
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});


// Authenticated users only
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


});


// Admin only routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users');
        Route::get('/', fn () => redirect()->route('user.create'));
  Route::get('/user/create', [ProfileController::class, 'create'])->name('user.create');
       Route::get('/users', [ProfileController::class, 'index']);
        Route::get('/users/{id}', [ProfileController::class, 'show']);
        Route::post('/users', [ProfileController::class, 'store']);
        Route::put('/users/{id}', [ProfileController::class, 'update']);
        Route::delete('/users/{id}', [ProfileController::class, 'destroy']);

        // Image Upload
        Route::post('/upload-image', [ProfileController::class, 'uploadImage']);

});



// Redirect home to login

