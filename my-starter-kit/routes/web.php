<?php

<<<<<<< HEAD
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
=======
>>>>>>> 77a52493f24dd05eac8256c40165f452f15a6f3f
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
<<<<<<< HEAD
=======
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
>>>>>>> 77a52493f24dd05eac8256c40165f452f15a6f3f
*/

Route::get('/', function () {
    return view('welcome');
});
<<<<<<< HEAD

// Normal User Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Panel Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/', [AdminController::class, 'index'])->name('home');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    
    // User Management
    Route::resource('users', AdminUserController::class);
    Route::patch('users/{user}/change-password', [AdminUserController::class, 'changePassword'])->name('users.change-password');
    Route::patch('users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    
    // Categories & Products Management
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('products', AdminProductController::class);
});

require __DIR__.'/auth.php';
=======
>>>>>>> 77a52493f24dd05eac8256c40165f452f15a6f3f
