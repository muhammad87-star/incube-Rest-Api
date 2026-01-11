<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CompanyProfileController;

// Protected route with API Key authentication
Route::middleware('api.key')->group(function () {
    Route::get('/company-profile', [CompanyProfileController::class, 'index']);
});