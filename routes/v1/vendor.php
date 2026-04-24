<?php

use App\Http\Controllers\api\v1\VendorController;
use Illuminate\Support\Facades\Route;

Route::controller(VendorController::class)->group(function () {
    Route::post('create-product', 'createProduct');
    Route::get('list-product', 'listProducts');
    Route::get('change-product-status', 'changeProductStatus');
    Route::put('update-product', 'updateProduct');
    Route::delete('delete-product', 'deleteProduct');
});
