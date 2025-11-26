<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\Upload;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $uploads = Upload::all();
    return view('dashboard', compact('uploads'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('users.destroy');

Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
Route::delete('/upload/{upload}', [UploadController::class, 'destroy'])->name('upload.destroy');

require __DIR__.'/auth.php';
