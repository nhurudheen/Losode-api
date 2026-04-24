<?php
use App\Http\Controllers\api\v1\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(UserController::class)->group(function () {
    Route::get('list-product', 'listProduct');
    Route::get('fetch-product', 'fetchProduct');
    Route::get('search-product', 'searchProduct');
    Route::post('order-product', 'orderProduct');
});
