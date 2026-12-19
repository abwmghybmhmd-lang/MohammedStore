<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::get('/admin/products', [AdminProductController::class, 'index'])
    ->name('admin.products');

Route::get('/admin/products/create', [AdminProductController::class, 'create'])
    ->name('admin.products.create');

Route::post('/admin/products', [AdminProductController::class, 'store'])
    ->name('admin.products.store');

Route::get('/admin/products/{product}/edit', [AdminProductController::class, 'edit'])
    ->name('admin.products.edit');

Route::put('/admin/products/{product}', [AdminProductController::class, 'update'])
    ->name('admin.products.update');

Route::delete('/admin/products/{product}', [AdminProductController::class, 'destroy'])
    ->name('admin.products.destroy');