<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tasks', [TaskController::class, 'index'])
    ->name('tasks.index');

Route::get('/tasks/create', [TaskController::class, 'create'])
    ->name('tasks.create');

Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');

Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
    ->name('tasks.edit');

Route::put('/tasks/{task}', [TaskController::class, 'update'])
    ->name('tasks.update');

Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('tasks.destroy');

Route::get("/categories", [CategoryController::class, "index"])
    ->name("categories.index");

Route::post("/categories", [CategoryController::class, "store"])
    ->name("categories.store");

Route::put("/categories/{category}", [CategoryController::class, "update"])
    ->name("categories.update");

Route::delete("/categories/{category}", [CategoryController::class, "destroy"])
    ->name("categories.destroy");
