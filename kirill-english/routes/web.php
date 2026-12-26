<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ApplicationController;

Route::get('/',[LessonController::class,'home'])->name('home');
Route::get('/lessons',[LessonController::class,'index'])->name('lessons.index');
Route::get('/lessons/{lesson}',[LessonController::class,'show'])->name('lessons.show');
Auth::routes(['reset'=>false,'verify'=>false,'confirm'=>false]);
Route::middleware('auth')->group(function () {
    Route::get('/account',[ReviewController::class,'account'])->name('account');
    Route::post('/lessons/{lesson}/reviews',[ReviewController::class,'store'])->name('reviews.store');
});
Route::post('/api/applications.php',[ApplicationController::class,'store'])->name('applications.store')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
