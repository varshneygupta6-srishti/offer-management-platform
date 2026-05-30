<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PostbackController;

/* ================= AUTH ================= */
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/* ================= POSTBACK (NO AUTH) ================= */
Route::post('/postback', [PostbackController::class, 'handle']);

/* ================= AUTH MIDDLEWARE ================= */
Route::middleware('auth:sanctum')->group(function () {

    /* ================= CUSTOMER ROUTES ================= */
    Route::get('/offers', [OfferController::class, 'index']);
    Route::post('/offers/{id}/apply', [OfferController::class, 'apply']);
    Route::get('/my-applications', [OfferController::class, 'myApplications']);

    /* ================= ADMIN ONLY ROUTES ================= */
    Route::middleware('admin')->group(function () {

        Route::get('/admin/vendors', [AdminController::class, 'vendors']);
        Route::post('/admin/vendors', [AdminController::class, 'storeVendor']);

        Route::get('/admin/offers', [AdminController::class, 'offers']);
        Route::post('/admin/offers', [AdminController::class, 'storeOffer']);
        Route::put('/admin/offers/{id}', [AdminController::class, 'updateOffer']);

        Route::get('/admin/applications', [AdminController::class, 'applications']);
        Route::put('/admin/applications/{id}', [AdminController::class, 'updateApplication']);
    });

});