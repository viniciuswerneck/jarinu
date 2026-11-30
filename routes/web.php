<?php

use App\Http\Controllers\Admin\BusinessClaimController as AdminBusinessClaimController;
use App\Http\Controllers\Admin\BusinessController as AdminBusinessController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BusinessClaimController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\Dashboard\BusinessPostController;
use App\Http\Controllers\Dashboard\BusinessProfileController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/guia', [GuideController::class, 'index'])->name('guide.index');
Route::middleware('auth')->group(function () {
    Route::get('/guia/cadastrar-empresa', [BusinessClaimController::class, 'createRegistration'])->name('businesses.register.create');
    Route::post('/guia/cadastrar-empresa', [BusinessClaimController::class, 'storeRegistration'])
        ->middleware('throttle:business-submissions')
        ->name('businesses.register.store');
    Route::get('/guia/{business:slug}/reivindicar', [BusinessClaimController::class, 'create'])->name('guide.claim.create');
    Route::post('/guia/{business:slug}/reivindicar', [BusinessClaimController::class, 'store'])
        ->middleware('throttle:business-submissions')
        ->name('businesses.claims.store');
});
Route::get('/guia/{business:slug}', [BusinessController::class, 'show'])->name('guide.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard/businesses', [BusinessProfileController::class, 'index'])->name('dashboard.businesses.index');
    Route::get('/dashboard/businesses/{business:slug}/edit', [BusinessProfileController::class, 'edit'])->name('dashboard.businesses.edit');
    Route::put('/dashboard/businesses/{business:slug}', [BusinessProfileController::class, 'update'])->name('dashboard.businesses.update');

    Route::get('/dashboard/businesses/{business:slug}/posts', [BusinessPostController::class, 'index'])->name('dashboard.businesses.posts.index');
    Route::get('/dashboard/businesses/{business:slug}/posts/create', [BusinessPostController::class, 'create'])->name('dashboard.businesses.posts.create');
    Route::post('/dashboard/businesses/{business:slug}/posts', [BusinessPostController::class, 'store'])->name('dashboard.businesses.posts.store');
    Route::get('/dashboard/businesses/{business:slug}/posts/{post}/edit', [BusinessPostController::class, 'edit'])->name('dashboard.businesses.posts.edit');
    Route::put('/dashboard/businesses/{business:slug}/posts/{post}', [BusinessPostController::class, 'update'])->name('dashboard.businesses.posts.update');
    Route::delete('/dashboard/businesses/{business:slug}/posts/{post}', [BusinessPostController::class, 'destroy'])->name('dashboard.businesses.posts.destroy');
});

Route::get('/admin', DashboardController::class)
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('businesses', AdminBusinessController::class)->only(['index', 'edit', 'update']);
    Route::get('claims', [AdminBusinessClaimController::class, 'index'])->name('claims.index');
    Route::patch('claims/{claim}/approve', [AdminBusinessClaimController::class, 'approve'])->name('claims.approve');
    Route::patch('claims/{claim}/reject', [AdminBusinessClaimController::class, 'reject'])->name('claims.reject');
});

require __DIR__.'/auth.php';
