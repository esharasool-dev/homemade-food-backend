<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DishController;
use App\Http\Controllers\Api\DealController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\DeliverySlotController;
use App\Http\Controllers\Api\FaqController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// ! Our First API
Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello! Welcome to Homemade Food Ordering Platform.'
    ]);
});
// ! Categories API
Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);
// ! Update Category
Route::put('/categories/{id}', [CategoryController::class, 'update']);
// ! Delete Category
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
// ! Dishes API
Route::get('/dishes', [DishController::class, 'index']);
// ! Get single dish
Route::get('/dishes/{id}', [DishController::class, 'show']);
// ! Deals API
Route::get('/deals', [DealController::class, 'index']);
// ! Promo Validation API
Route::post('/promo/validate', [DealController::class, 'validatePromo']);
// ! Reviews API
Route::get('/reviews', [ReviewController::class, 'index']);
// ! Delivery Slots API
Route::get('/delivery-slots', [DeliverySlotController::class, 'index']);
// ! FAQs API
Route::get('/faqs', [FaqController::class, 'index']);

