<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\AuthPageController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\AdminUserController;

Route::get('/', fn() => view('welcome'))->name('home');

// auth pages
Route::get('/login', [AuthPageController::class, 'login'])->name('login');
Route::get('/register', [AuthPageController::class, 'register'])->name('register');

// dashboard (protected visually; backend still enforces permissions)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// admin user management pages
Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
