<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemImageController;
use App\Http\Controllers\ItemHistoryController;
use App\Http\Controllers\ImagePageController;

/*
|--------------------------------------------------------------------------
| ROUTE UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/items');
});

/*
|--------------------------------------------------------------------------
| ROUTE ITEMS (Lost & Found)
|--------------------------------------------------------------------------
*/
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
Route::post('/items', [ItemController::class, 'store'])->name('items.store');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

/*
|--------------------------------------------------------------------------
| ROUTE CATEGORIES
|--------------------------------------------------------------------------
*/
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');


Route::post('/items/{item}/histories', [ItemHistoryController::class, 'store'])->name('items.histories.store');
Route::delete('/items/{item}/histories/{history}', [ItemHistoryController::class, 'destroy'])->name('items.histories.destroy');

Route::post('/items/{item}/images', [ItemImageController::class, 'store'])
    ->name('items.images.store');

Route::delete('/items/{item}/images/{image}', [ItemImageController::class, 'destroy'])
    ->name('items.images.destroy');

Route::get('/images', [ImagePageController::class, 'index'])->name('images.index');
