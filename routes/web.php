<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DecorationImageController;
use App\Models\DecorationImage;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $carouselImages = DecorationImage::where('is_carousel', true)->get();
    $topImage = DecorationImage::where('position', 'top')->latest()->first();
    $leftImage = DecorationImage::where('position', 'left')->latest()->first();
    $rightImage = DecorationImage::where('position', 'right')->latest()->first();
    $bgImage = DecorationImage::where('is_background', true)->latest()->first();
    return view('welcome', compact('carouselImages', 'topImage', 'leftImage', 'rightImage', 'bgImage'));
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas públicas (sin autenticación)
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/catalog', [ProductController::class, 'search'])->name('catalog'); // Alias para el catálogo

// Rutas para usuarios autenticados (User y Admin)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rutas para usuarios normales (User)
    Route::middleware('role:User')->group(function () {
        // Aquí irán las rutas para crear órdenes, ver productos, etc.
        // Por ahora están vacías, se implementarán después
    });
});

// Rutas solo para administradores (Admin)
Route::middleware(['auth', 'role:Admin'])->group(function () {
    // DecorationImage routes - Solo Admin
    Route::get('/decoration-images', [DecorationImageController::class, 'index'])->name('decoration.index');
    Route::get('/decoration-images/create', [DecorationImageController::class, 'create'])->name('decoration.create');
    Route::post('/decoration-images', [DecorationImageController::class, 'store'])->name('decoration.store');
    Route::patch('/decoration-images/{image}/setbg', [DecorationImageController::class, 'setBackground'])->name('decoration.setbg');
    Route::delete('/decoration-images/{image}', [DecorationImageController::class, 'destroy'])->name('decoration.destroy');
    Route::patch('/decoration/{image}/toggle-carousel', [DecorationImageController::class, 'toggleCarousel'])->name('decoration.toggleCarousel');
    Route::patch('/decoration/{image}/set-position', [DecorationImageController::class, 'setPosition'])->name('decoration.setPosition');

    // Product CRUD routes - Solo Admin
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

require __DIR__.'/auth.php';
