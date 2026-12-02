<?php

use App\Http\Controllers\MateriController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Home)
Route::get('/', function () {
    return view('home');
})->name('home');

// ==========================================
// MODUL 1: MATERI (Artikel/Modul Tekstual)
// ==========================================
Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
Route::get('/materi/{id}', [MateriController::class, 'show'])->name('materi.show');

// ==========================================
// MODUL 2: VIDEO PEMBELAJARAN
// ==========================================
Route::get('/video-pembelajaran', [VideoController::class, 'index'])->name('video.index');
Route::get('/video-pembelajaran/{id}', [VideoController::class, 'show'])->name('video.show');

// ==========================================
// MODUL 3: RUANG KELAS (Dynamic dengan Controller)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/ruang-kelas', [ClassroomController::class, 'index'])->name('kelas.index');
    Route::get('/ruang-kelas/{id}', [ClassroomController::class, 'show'])->name('kelas.show'); // <--- TAMBAHKAN DISINI
    Route::post('/ruang-kelas/store', [ClassroomController::class, 'storeClassroom'])->name('kelas.store');
    Route::post('/ruang-kelas/join', [ClassroomController::class, 'joinClassroom'])->name('kelas.join');
    Route::post('/ruang-kelas/{classroomId}/post', [ClassroomController::class, 'storePost'])->name('post.store');
    Route::post('/ruang-kelas/{classroomId}/assignment', [ClassroomController::class, 'storeAssignment'])->name('assignment.store');
    Route::post('/assignment/{assignmentId}/submit', [ClassroomController::class, 'submitAssignment'])->name('assignment.submit');
    Route::put('/assignment/{assignmentId}', [ClassroomController::class, 'updateAssignment'])->name('assignment.update');
    Route::delete('/assignment/{id}', [ClassroomController::class, 'destroyAssignment'])->name('assignment.destroy');
    Route::post('/submissions/{id}/grade', [ClassroomController::class, 'gradeSubmission'])->name('submissions.grade');
    Route::post('/postingan/{postId}/comment', [ClassroomController::class, 'storeComment'])->name('comment.store');
});

// ==========================================
// MODUL 4: KARYA SISWA
// ==========================================
Route::get('/karya-siswa', function () {
    return view('karya.index');
})->name('karya.index');

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Auth Google
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');