<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC ROUTES ───────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('blog')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('blog.show');
});

// AI open routes (rate limited by AIUsageMiddleware)
Route::prefix('ai')->group(function () {
    Route::get('/chat', [AIController::class, 'chatPage'])->name('ai.chat');
    Route::get('/story', [AIController::class, 'storyPage'])->name('ai.story');
    Route::post('/chat', [AIController::class, 'chat'])->middleware('ai.limit:chat')->name('ai.chat.send');
    Route::post('/story', [AIController::class, 'story'])->middleware('ai.limit:story')->name('ai.story.generate');
});

// ─── USER AUTH ───────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── USER DASHBOARD ──────────────────────────────────────
Route::prefix('dashboard')->middleware('auth')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/subscription', [UserDashboardController::class, 'subscription'])->name('user.subscription');
    Route::get('/transactions', [UserDashboardController::class, 'transactions'])->name('user.transactions');
    Route::patch('/profile', [UserDashboardController::class, 'updateProfile'])->name('user.profile.update');
    Route::patch('/password', [UserDashboardController::class, 'updatePassword'])->name('user.password.update');

    // Subscription actions
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscription.subscribe');
    Route::post('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
});

// ─── ADMIN AUTH ───────────────────────────────────────────
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'loginPage'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout')->middleware('admin');

    // Admin protected routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Posts
        Route::get('/posts', [AdminPostController::class, 'index'])->name('admin.posts.index');
        Route::post('/posts', [AdminPostController::class, 'store'])->name('admin.posts.store');
        Route::patch('/posts/{post}', [AdminPostController::class, 'update'])->name('admin.posts.update');
        Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('admin.posts.destroy');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleBlock'])->name('admin.users.toggle');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

        // Plans
        Route::get('/plans', [PlanController::class, 'index'])->name('admin.plans.index');
        Route::post('/plans', [PlanController::class, 'store'])->name('admin.plans.store');
        Route::patch('/plans/{plan}', [PlanController::class, 'update'])->name('admin.plans.update');
        Route::delete('/plans/{plan}', [PlanController::class, 'destroy'])->name('admin.plans.destroy');
    });
});
