<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\productcontroller;

route::get('/viewproduct', [productcontroller::class, 'index'])->name('product.view');
route::get('/productview', [productcontroller::class, 'product_manage'])->name('product.list');
route::get('/products/add',[productcontroller::class, 'product_create'])->name('product.create');
route::post('/product/add', [productcontroller::class, 'product_save'])->name('product.save');
Route::get('/product/{product_id}/edit', [ProductController::class, 'product_edit'])->name('product.edit');
route::put('/product/update/{product_id}', [ProductController::class, 'product_update'])->name('product.update');
route::delete('/product/{product_id}/delete', [ProductController::class, 'product_delete'])->name('product.delete');
Route::get('/products/pdf', [ProductController::class, 'downloadPDF'])->name('products.pdf');