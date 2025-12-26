<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\MenuCategoryController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\PublicMenuController;

Route::prefix('v1')->group(function () {
   
   
   Route::middleware(['tenant', 'throttle:public-menus', 'log.throttle'])->group(function () {
       Route::get('/public/menu', [PublicMenuController::class, 'show']);
   });

   Route::middleware(['tenant', 'auth:sanctum'])->group(function () {
       // Menus
       Route::get('/menus', [MenuController::class, 'index']);
       Route::post('/menus', [MenuController::class, 'store']);
       Route::put('/menus/{id}', [MenuController::class, 'update']);
       Route::delete('/menus/{id}', [MenuController::class, 'destroy']);
   
       // Categories
       Route::post('/menus/{menuId}/categories', [MenuCategoryController::class, 'store']);
   
       // Items
       Route::post('/categories/{categoryId}/items', [MenuItemController::class, 'store']);
   
   });
   
   Route::middleware(['api.key:menu:write'])->group(function () {
       Route::post('/menus', [MenuController::class, 'store']);
       Route::put('/menus/{id}', [MenuController::class, 'update']);
   });


});