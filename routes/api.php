<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\AboutController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Api\Admin\ContactMessageController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas del Portfolio
|--------------------------------------------------------------------------
*/

Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{slug}', [ProjectController::class, 'show']);
Route::get('/categories', [ProjectController::class, 'categories']);
Route::get('/about', [AboutController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Autenticación Admin
|--------------------------------------------------------------------------
*/

Route::post('/admin/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Rutas Protegidas del Admin
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Proyectos
    Route::apiResource('/projects', AdminProjectController::class);
    Route::post('/projects/{id}/images', [AdminProjectController::class, 'uploadImages']);
    Route::delete('/projects/{projectId}/images/{imageId}', [AdminProjectController::class, 'deleteImage']);
    Route::post('/projects/{projectId}/images/{imageId}/cover', [AdminProjectController::class, 'setCoverImage']);
    Route::put('/projects/{projectId}/images/reorder', [AdminProjectController::class, 'reorderImages']);

    // Categorías
    Route::apiResource('/categories', AdminCategoryController::class);

    // About
    Route::get('/about', [AdminAboutController::class, 'index']);
    Route::put('/about', [AdminAboutController::class, 'update']);
    Route::post('/about/photo', [AdminAboutController::class, 'uploadPhoto']);

    // Mensajes
    Route::get('/messages', [ContactMessageController::class, 'index']);
    Route::get('/messages/unread-count', [ContactMessageController::class, 'unreadCount']);
    Route::get('/messages/{id}', [ContactMessageController::class, 'show']);
    Route::delete('/messages/{id}', [ContactMessageController::class, 'destroy']);
});