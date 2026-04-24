<?php

use App\Http\Controllers\api\v1\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('create-account', 'createVendorAccount');
    Route::post('login', 'vendorLogin');
});
