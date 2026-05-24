<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('auth:api')->group(function () {
    Route::get('/users', function (Illuminate\Http\Request $request) {
        return $request->user();
    });
});