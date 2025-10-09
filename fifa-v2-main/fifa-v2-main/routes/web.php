<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CompanySectionController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

// API endpoint for dynamic content
Route::get('/api/content', [App\Http\Controllers\HomeController::class, 'getContentApi']);

Route::get('/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Content Management Routes
    Route::prefix('admin/content')->name('content.')->group(function () {
        Route::get('/', [ContentController::class, 'index'])->name('index');
        Route::get('/create', [ContentController::class, 'create'])->name('create');
        Route::post('/', [ContentController::class, 'store'])->name('store');
        Route::get('/{id}', [ContentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ContentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ContentController::class, 'update'])->name('update');
        Route::delete('/{id}', [ContentController::class, 'destroy'])->name('destroy');
        Route::post('/cleanup-images', [ContentController::class, 'cleanupImages'])->name('cleanup-images');
    });

    // Social Media Management Routes
    Route::prefix('admin/social-media')->name('social-media.')->group(function () {
        Route::get('/', [SocialMediaController::class, 'index'])->name('index');
        Route::get('/create', [SocialMediaController::class, 'create'])->name('create');
        Route::post('/', [SocialMediaController::class, 'store'])->name('store');
        Route::get('/preview', function () {
            return view('admin.pages.social-media.preview');
        })->name('preview');
        Route::get('/{socialMedia}', [SocialMediaController::class, 'show'])->name('show');
        Route::get('/{socialMedia}/edit', [SocialMediaController::class, 'edit'])->name('edit');
        Route::put('/{socialMedia}', [SocialMediaController::class, 'update'])->name('update');
        Route::delete('/{socialMedia}', [SocialMediaController::class, 'destroy'])->name('destroy');
        Route::patch('/{socialMedia}/toggle-status', [SocialMediaController::class, 'toggleStatus'])->name('toggle-status');
    });

// Branches Management Routes
Route::prefix('admin/branches')->name('branches.')->group(function () {
    Route::get('/', [BranchController::class, 'index'])->name('index');
    Route::get('/create', [BranchController::class, 'create'])->name('create');
    Route::post('/', [BranchController::class, 'store'])->name('store');
    Route::get('/{branch}', [BranchController::class, 'show'])->name('show');
    Route::get('/{branch}/edit', [BranchController::class, 'edit'])->name('edit');
    Route::put('/{branch}', [BranchController::class, 'update'])->name('update');
    Route::delete('/{branch}', [BranchController::class, 'destroy'])->name('destroy');
    Route::patch('/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])->name('toggle-status');
});

// Company Sections Management Routes
Route::prefix('admin/company-sections')->name('company-sections.')->group(function () {
    Route::get('/', [CompanySectionController::class, 'index'])->name('index');
    Route::get('/create', [CompanySectionController::class, 'create'])->name('create');
    Route::post('/', [CompanySectionController::class, 'store'])->name('store');
    Route::get('/{companySection}', [CompanySectionController::class, 'show'])->name('show');
    Route::get('/{companySection}/edit', [CompanySectionController::class, 'edit'])->name('edit');
    Route::put('/{companySection}', [CompanySectionController::class, 'update'])->name('update');
    Route::delete('/{companySection}', [CompanySectionController::class, 'destroy'])->name('destroy');
    Route::patch('/{companySection}/toggle-status', [CompanySectionController::class, 'toggleStatus'])->name('toggle-status');
});

// User Management Routes
Route::prefix('admin/users')->name('admin.users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}', [UserController::class, 'show'])->name('show');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
});

// Analytics Routes
Route::prefix('admin/analytics')->name('admin.analytics.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('index');
    Route::get('/api/overview', [\App\Http\Controllers\Admin\AnalyticsController::class, 'overview'])->name('api.overview');
    Route::get('/api/devices', [\App\Http\Controllers\Admin\AnalyticsController::class, 'devices'])->name('api.devices');
    Route::get('/api/os', [\App\Http\Controllers\Admin\AnalyticsController::class, 'operatingSystems'])->name('api.os');
    Route::get('/api/browsers', [\App\Http\Controllers\Admin\AnalyticsController::class, 'browsers'])->name('api.browsers');
    Route::get('/api/pages', [\App\Http\Controllers\Admin\AnalyticsController::class, 'topPages'])->name('api.pages');
    Route::get('/api/timeline', [\App\Http\Controllers\Admin\AnalyticsController::class, 'timeline'])->name('api.timeline');
    Route::get('/export', [\App\Http\Controllers\Admin\AnalyticsController::class, 'export'])->name('export');
});

    
});

require __DIR__.'/auth.php';
