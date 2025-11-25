<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Rutas CRUD de Posts
Route::middleware('auth.micro')->group(function () {
    Route::get('/', [PostController::class, 'index']);
    Route::post('/',[PostController::class,'store']);
    Route::get('/show/{id}',[PostController::class,'show']);
    Route::put('/update/{id}',[PostController::class,'update']);
    Route::delete('/delete/{id}',[PostController::class,'destroy']);
});


