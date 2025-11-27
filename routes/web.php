<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Home page - kategorized posts
Route::get('/', [HomeController::class, 'index'])->name('home');

// Posts routes
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

// About page
Route::get('/about', [AboutController::class, 'index'])->name('about');

// TinyMCE image upload (protected by auth middleware in Filament)
Route::post('/admin/upload-image', function(\Illuminate\Http\Request $request) {
    if (!$request->hasFile('file')) {
        return response()->json(['error' => 'No file uploaded'], 400);
    }
    
    $file = $request->file('file');
    $filename = 'tinymce-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
    
    // Save to storage
    $path = $file->storeAs('post-images', $filename, 'public');
    
    return response()->json([
        'location' => asset('storage/' . $path)
    ]);
})->middleware(['web', 'auth']);
