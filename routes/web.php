<?php
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/auth.php';

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    // ── Student ────────────────────────────────────────────────────────
    Route::middleware(['role:siswa'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard',              [SubmissionController::class,'dashboard'])->name('dashboard');
        Route::get('/task/{task}/submit',     [SubmissionController::class,'create']  )->name('submit');
        Route::post('/task/{task}/submit',    [SubmissionController::class,'store']   )->name('submit.store');
        Route::get('/task/{task}/history',    [SubmissionController::class,'history'] )->name('history');
    });

    // ── Teacher ────────────────────────────────────────────────────────
    Route::middleware(['role:guru'])->prefix('teacher')->name('teacher.')->group(function () {
        // Dashboard / review
        Route::get('/dashboard',                       [ReviewController::class,'dashboard'])->name('dashboard');
        Route::get('/submission/{submission}',         [ReviewController::class,'show']     )->name('submission.show');
        Route::post('/submission/{submission}/approve',[ReviewController::class,'approve']  )->name('submission.approve');
        Route::post('/submission/{submission}/reject', [ReviewController::class,'reject']   )->name('submission.reject');
        Route::get('/rekap',                           [ReviewController::class,'rekap']    )->name('rekap');

        // Task management
        Route::get('/tasks',           [TaskController::class,'index']  )->name('tasks.index');
        Route::get('/tasks/create',    [TaskController::class,'create'] )->name('tasks.create');
        Route::post('/tasks',          [TaskController::class,'store']  )->name('tasks.store');
        Route::get('/tasks/{task}/edit',  [TaskController::class,'edit'])->name('tasks.edit');
        Route::put('/tasks/{task}',    [TaskController::class,'update'] )->name('tasks.update');
        Route::delete('/tasks/{task}', [TaskController::class,'destroy'])->name('tasks.destroy');
    });

    // ── Admin ──────────────────────────────────────────────────────────
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard',           [AdminUserController::class,'dashboard']  )->name('dashboard');
        Route::get('/users',               [AdminUserController::class,'index']      )->name('users.index');
        Route::get('/users/create',        [AdminUserController::class,'create']     )->name('users.create');
        Route::post('/users',              [AdminUserController::class,'store']      )->name('users.store');
        Route::get('/users/{user}/edit',   [AdminUserController::class,'edit']       )->name('users.edit');
        Route::put('/users/{user}',        [AdminUserController::class,'update']     )->name('users.update');
        Route::delete('/users/{user}',     [AdminUserController::class,'destroy']    )->name('users.destroy');
        Route::get('/tasks',               [AdminUserController::class,'tasks']      )->name('tasks.index');
        Route::delete('/tasks/{task}',     [AdminUserController::class,'taskDestroy'])->name('tasks.destroy');
    });
});
