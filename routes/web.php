<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
Route::get('/history', [ExamController::class, 'history'])->name('history');
    // Ganti Dashboard bawaan jadi pakai Controller kita
    Route::get('/dashboard', [ExamController::class, 'index'])->name('dashboard');
Route::post('/exam/log-violation/{session}', [ExamController::class, 'logViolation'])->name('exam.violation');
    // Route Ujian
    Route::get('/exam/start/{package}', [ExamController::class, 'start'])->name('exam.start');
    Route::get('/exam/session/{session}', [ExamController::class, 'show'])->name('exam.show');
    Route::post('/exam/session/{session}', [ExamController::class, 'submit'])->name('exam.submit');

    // Profile bawaan Breeze (Biarkan saja)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/history', [AdminController::class, 'history'])->name('history');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Paket Soal
    Route::get('/package/create', [AdminController::class, 'createPackage'])->name('package.create');
    Route::post('/package/store', [AdminController::class, 'storePackage'])->name('package.store');

    // Buat Soal (Harus membawa ID Paket)
    Route::get('/package/{package}/question/create', [AdminController::class, 'createQuestion'])->name('question.create');
    Route::post('/package/{package}/question/store', [AdminController::class, 'storeQuestion'])->name('question.store');

    Route::get('/package/{package}', [AdminController::class, 'showPackage'])->name('package.show');

// 2. EDIT & UPDATE SOAL
Route::get('/question/{question}/edit', [AdminController::class, 'editQuestion'])->name('question.edit');
Route::put('/question/{question}', [AdminController::class, 'updateQuestion'])->name('question.update');

// 3. HAPUS SOAL
Route::delete('/question/{question}', [AdminController::class, 'destroyQuestion'])->name('question.destroy');
});

require __DIR__.'/auth.php';
