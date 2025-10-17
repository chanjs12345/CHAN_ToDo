<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\UserController;

Route::get('/csrf-token', function() {
    return response()->json(['csrf_token' => csrf_token()]);
});

Route::get('/', function () {
    return view('try');
});

// Route::get('/todos', [TodoController::class, 'index']);

// Route::post('/todos', [TodoController::class, 'store']);

// Route::get('/todos/{id}', [TodoController::class, 'show']);

// Route::put('/todos/{id}', [TodoController::class, 'update']);

// Route::delete('/todos/{id}', [TodoController::class, 'destroy']);


// Route::get('/users', [UserController::class, 'index']);
// Route::post('/users', [UserController::class, 'store']);
// Route::get('/users/{id}', [UserController::class, 'show']);
// Route::patch('/users/{id}', [UserController::class, 'update']);
// Route::delete('/users/{id}', [UserController::class, 'destroy']);