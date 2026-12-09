<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', [OrderController::class, 'index']);
Route::get('/desenli-siparis', [OrderController::class, 'storeWithPattern']);
Route::get('/desensiz-siparis', [OrderController::class, 'storeWithoutPattern']);
