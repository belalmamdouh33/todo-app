<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية: لو داخل يروح على المهام، لو لأ يروح على اللوجين
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'tasks.index' : 'login');
});

/*
|--------------------------------------------------------------------------
| راوتس الزوار (اللي مش مسجلين دخول)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // تسجيل حساب جديد
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    // تسجيل دخول
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| راوتس المستخدمين المسجلين دخول
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // تسجيل خروج
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // المهام (CRUD)
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::patch('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});
