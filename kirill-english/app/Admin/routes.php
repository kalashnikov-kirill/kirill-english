<?php
use Illuminate\Support\Facades\Route;
use App\Admin\Controllers\{HomeController,AuthController,LessonController,ReviewController,ApplicationController};
// Only the routes required for the local educational portal. Generic package
// handlers and upload-capable account management are intentionally not exposed.
Route::prefix(config('admin.route.prefix'))->middleware(config('admin.route.middleware'))->name('admin.')->group(function () {
    Route::get('auth/login',[AuthController::class,'getLogin'])->name('login');
    Route::post('auth/login',[AuthController::class,'postLogin'])->middleware('throttle:10,1');
    Route::get('auth/logout',[AuthController::class,'getLogout'])->name('logout');
    Route::get('auth/setting',[AuthController::class,'getSetting'])->name('setting');
    Route::put('auth/setting',[AuthController::class,'putSetting']);
    Route::get('/',[HomeController::class,'index'])->name('home');
    Route::get('database',[\App\Admin\Controllers\DatabaseController::class,'index'])->name('database');
    Route::resource('lessons',LessonController::class);
    Route::resource('reviews',ReviewController::class)->except(['create','store']);
    Route::resource('applications',ApplicationController::class)->except(['create','store']);
});
