<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Api\{
    AdminController,
    HeroController,
    StudioController,
    ServiceController,
    TrustedController,
    ContactController,
    FooterController
};
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ContactSubmissionController;

// Language Switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        Session::put('locale', $locale);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/services', [LandingController::class, 'services'])->name('services');
Route::get('/vue', function () {
    return file_get_contents(public_path('index.html'));
})->name('vue.landing');
Route::post('/contact', [LandingController::class, 'contact'])->name('contact.submit')->withoutMiddleware(['csrf']);

// CSRF Token Refresh
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->name('csrf.token');

// Auth routes
require __DIR__ . '/auth.php';


// Admin Dashboard
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    // Hero
    Route::get('/hero/{hero}/edit', [HeroController::class, 'edit'])->name('admin.hero.edit');
    Route::put('/hero/{hero}', [HeroController::class, 'update'])->name('admin.hero.update');

    // Studio
    Route::put('/studio/{studio}', [StudioController::class, 'update'])->name('admin.studio.update');

    // Services
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');

    // Trusted (single image)
    Route::put('/trusted/{trusted}', [TrustedController::class, 'update'])->name('admin.trusted.update');

    // Contact
    Route::put('/contact/{contact}', [ContactController::class, 'update'])->name('admin.contact.update');

    // Footer
    Route::put('/footer/{footer}', [FooterController::class, 'update'])->name('admin.footer.update');

    // Contact Submissions
    Route::get('/contact-submissions', [ContactSubmissionController::class, 'index'])->name('admin.contact-submissions.index');
    Route::patch('/contact-submissions/{contactSubmission}/status', [ContactSubmissionController::class, 'updateStatus'])->name('admin.contact-submissions.update-status');
    Route::delete('/contact-submissions/{contactSubmission}', [ContactSubmissionController::class, 'destroy'])->name('admin.contact-submissions.destroy');

    // Clients
    Route::get('/clients', [ClientController::class, 'index'])->name('admin.clients.index');
    Route::post('/clients', [ClientController::class, 'store'])->name('admin.clients.store');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('admin.clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('admin.clients.destroy');

    // Settings
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

    // Translations
    Route::put('/translations', [AdminController::class, 'updateTranslations'])->name('admin.translations.update');

    // Translations
    Route::get('/translations', [App\Http\Controllers\Admin\TranslationController::class, 'index'])->name('admin.translations.index');
    Route::put('/translations', [App\Http\Controllers\Admin\TranslationController::class, 'update'])->name('admin.translations.update');
});
