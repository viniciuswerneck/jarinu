<?php

use App\Http\Controllers\Admin\BusinessClaimController as AdminBusinessClaimController;
use App\Http\Controllers\Admin\BusinessController as AdminBusinessController;
use App\Http\Controllers\Admin\BusinessCorrectionController as AdminBusinessCorrectionController;
use App\Http\Controllers\Admin\BusinessReviewController as AdminBusinessReviewController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClassifiedController as AdminClassifiedController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BusinessClaimController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\BusinessCorrectionController;
use App\Http\Controllers\BusinessReviewController;
use App\Http\Controllers\ClassifiedController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Dashboard\BusinessPostController;
use App\Http\Controllers\Dashboard\BusinessProfileController;
use App\Http\Controllers\Dashboard\ClassifiedController as DashboardClassifiedController;
use App\Http\Controllers\Dashboard\OverviewController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RssFeedController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/feed.xml', RssFeedController::class)->name('feed');
Route::view('/offline', 'offline')->name('offline');

Route::get('/guia', [GuideController::class, 'index'])->name('guide.index');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/guia/cadastrar-empresa', [BusinessClaimController::class, 'createRegistration'])->name('businesses.register.create');
    Route::get('/guia/cadastrar-empresa/sugestoes', [BusinessClaimController::class, 'suggestions'])->name('businesses.register.suggestions');
    Route::post('/guia/cadastrar-empresa', [BusinessClaimController::class, 'storeRegistration'])
        ->middleware('throttle:business-submissions')
        ->name('businesses.register.store');
    Route::get('/guia/{business:slug}/reivindicar', [BusinessClaimController::class, 'create'])->name('guide.claim.create');
    Route::post('/guia/{business:slug}/reivindicar', [BusinessClaimController::class, 'store'])
        ->middleware('throttle:business-submissions')
        ->name('businesses.claims.store');
    Route::post('/guia/{business:slug}/avaliar', [BusinessReviewController::class, 'store'])
        ->middleware('throttle:business-reviews')
        ->name('guide.reviews.store');
});
Route::get('/guia/{business:slug}', [BusinessController::class, 'show'])->name('guide.show');
Route::post('/guia/{business:slug}/correcao', [BusinessCorrectionController::class, 'store'])
    ->middleware('throttle:business-corrections')
    ->name('guide.corrections.store');

Route::get('/historia', [PageController::class, 'historyIndex'])->name('history.index');
Route::get('/historia/{slug}', [PageController::class, 'history'])->name('history.show');
Route::get('/turismo', [PageController::class, 'tourismIndex'])->name('tourism.index');
Route::get('/turismo/{slug}', [PageController::class, 'tourism'])->name('tourism.show');
Route::get('/pagina/{slug}', [PageController::class, 'show'])->name('pages.show');

Route::get('/contato', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contato', [ContactController::class, 'store'])
    ->middleware('throttle:contact-messages')
    ->name('contact.store');

Route::get('/agenda', [EventController::class, 'index'])->name('events.index');
Route::get('/agenda/{event:slug}/calendario.ics', [EventController::class, 'ics'])->name('events.ics');
Route::get('/agenda/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/classificados', [ClassifiedController::class, 'index'])->name('classifieds.index');
Route::get('/classificados/{classified:slug}', [ClassifiedController::class, 'show'])->name('classifieds.show');

Route::middleware(['auth', 'verified'])->prefix('dashboard/classifieds')->name('dashboard.classifieds.')->group(function () {
    Route::get('/', [DashboardClassifiedController::class, 'index'])->name('index');
    Route::get('/create', [DashboardClassifiedController::class, 'create'])->name('create');
    Route::post('/', [DashboardClassifiedController::class, 'store'])->middleware('throttle:classified-submissions')->name('store');
    Route::get('/{classified:slug}/edit', [DashboardClassifiedController::class, 'edit'])->name('edit');
    Route::put('/{classified:slug}', [DashboardClassifiedController::class, 'update'])->middleware('throttle:classified-submissions')->name('update');
    Route::patch('/{classified:slug}/renew', [DashboardClassifiedController::class, 'renew'])->name('renew');
    Route::patch('/{classified:slug}/close', [DashboardClassifiedController::class, 'close'])->name('close');
    Route::patch('/{classified:slug}/pause', [DashboardClassifiedController::class, 'pause'])->name('pause');
    Route::patch('/{classified:slug}/unpause', [DashboardClassifiedController::class, 'unpause'])->name('unpause');
    Route::delete('/{classified:slug}', [DashboardClassifiedController::class, 'destroy'])->name('destroy');
});

Route::get('/dashboard', OverviewController::class)->middleware(['auth', 'verified'])->name('dashboard');

// Perfil fica livre de verificação: quem digitou o e-mail errado precisa conseguir corrigi-lo.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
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
    Route::resource('holidays', HolidayController::class)->except('show');
    Route::post('businesses/lote', [AdminBusinessController::class, 'bulk'])->name('businesses.bulk');
    Route::patch('businesses/{business}/publicar', [AdminBusinessController::class, 'publish'])->name('businesses.publish');
    Route::resource('businesses', AdminBusinessController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::resource('events', AdminEventController::class)->except('show');
    Route::resource('pages', AdminPageController::class)->except('show');
    Route::get('classifieds', [AdminClassifiedController::class, 'index'])->name('classifieds.index');
    Route::patch('classifieds/{classified:slug}/approve', [AdminClassifiedController::class, 'approve'])->name('classifieds.approve');
    Route::patch('classifieds/{classified:slug}/reject', [AdminClassifiedController::class, 'reject'])->name('classifieds.reject');
    Route::delete('classifieds/{classified:slug}', [AdminClassifiedController::class, 'destroy'])->name('classifieds.destroy');
    Route::get('reviews', [AdminBusinessReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/approve', [AdminBusinessReviewController::class, 'approve'])->name('reviews.approve');
    Route::patch('reviews/{review}/reject', [AdminBusinessReviewController::class, 'reject'])->name('reviews.reject');
    Route::get('corrections', [AdminBusinessCorrectionController::class, 'index'])->name('corrections.index');
    Route::patch('corrections/{correction}/resolve', [AdminBusinessCorrectionController::class, 'resolve'])->name('corrections.resolve');
    Route::get('configuracoes', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('configuracoes', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::resource('usuarios', AdminUserController::class)->except('show')->parameters(['usuarios' => 'user'])->names('users');
    Route::get('contatos', [AdminContactMessageController::class, 'index'])->name('contacts.index');
    Route::patch('contatos/{message}/respondida', [AdminContactMessageController::class, 'answer'])->name('contacts.answer');
    Route::delete('contatos/{message}', [AdminContactMessageController::class, 'destroy'])->name('contacts.destroy');
    Route::get('claims', [AdminBusinessClaimController::class, 'index'])->name('claims.index');
    Route::patch('claims/{claim}/approve', [AdminBusinessClaimController::class, 'approve'])->name('claims.approve');
    Route::patch('claims/{claim}/reject', [AdminBusinessClaimController::class, 'reject'])->name('claims.reject');
});

require __DIR__.'/auth.php';
