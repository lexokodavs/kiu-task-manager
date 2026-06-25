<?php

use Illuminate\Support\Str; // 💡 Make sure this import is here
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController; // 1. Don't forget to import your TaskController!
use Illuminate\Support\Facades\Route;
use App\Models\Tag;
use Illuminate\Http\Request;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// All protected routes go inside this group
Route::middleware('auth')->group(function () {
    // 2. Registers all necessary routes (index, create, store, edit, update, destroy) with 'tasks.*' names
    Route::resource('tasks', TaskController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::post('/tags', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:50|unique:tags,name',
        'color' => 'required|string|max:7',
    ]);

    // 💡 Auto-generate the slug inline from the tag name
    Tag::create([
        'name'  => $validated['name'],
        'color' => $validated['color'],
        'slug'  => Str::slug($validated['name']),
    ]);

    return redirect()->back()->with('success', 'Custom Tag created successfully!');
})->name('tags.store')->middleware('auth');
require __DIR__.'/auth.php';
