<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Route
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth:gallery')->name('dashboard');

// Album Routes
Route::middleware('auth:gallery')->group(function () {
    Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
    Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/albums/{id}', [AlbumController::class, 'show'])->name('albums.show');
    Route::get('/albums/{id}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
    Route::put('/albums/{id}', [AlbumController::class, 'update'])->name('albums.update');
    Route::delete('/albums/{id}', [AlbumController::class, 'destroy'])->name('albums.destroy');
});

// Photo Routes
Route::middleware('auth:gallery')->group(function () {
    Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
    Route::get('/photos/all', [PhotoController::class, 'allPhotos'])->name('photos.all');
    Route::get('/photos/create', [PhotoController::class, 'create'])->name('photos.create');
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::get('/photos/{id}', [PhotoController::class, 'show'])->name('photos.show');
    Route::get('/photos/{id}/edit', [PhotoController::class, 'edit'])->name('photos.edit');
    Route::put('/photos/{id}', [PhotoController::class, 'update'])->name('photos.update');
    Route::delete('/photos/{id}', [PhotoController::class, 'destroy'])->name('photos.destroy');
    
    // Social Features
    Route::post('/photos/{id}/comment', [PhotoController::class, 'addComment'])->name('photos.comment');
    Route::post('/photos/{id}/like', [PhotoController::class, 'toggleLike'])->name('photos.like');
    
    // Comment CRUD API Routes
    Route::get('/photos/{id}/comments', [PhotoController::class, 'getComments'])->name('photos.comments');
    Route::get('/comments/{id}/edit', [PhotoController::class, 'editComment'])->name('comments.edit');
    Route::put('/comments/{id}', [PhotoController::class, 'updateComment'])->name('comments.update');
    Route::delete('/comments/{id}', [PhotoController::class, 'deleteComment'])->name('comments.delete');
});

// Root Route - Redirect to login or dashboard
Route::get('/', function () {
    if (auth('gallery')->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
