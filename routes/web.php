<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\HomeController;

// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/programmes', [PageController::class, 'programmes'])->name('programmes');
Route::get('/inscription', [PageController::class, 'inscription'])->name('inscription');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/inscription/form', [InscriptionController::class, 'create'])->name('inscription.form');
Route::post('/inscription', [InscriptionController::class, 'store'])->name('inscription.store');

// Routes d'administration
Route::prefix('admin')->group(function () {
    // Routes accessibles sans authentification
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);

    // Routes protégées
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/home/edit', [AdminController::class, 'editHome'])->name('admin.home.edit');
        Route::get('/about/edit', [AdminController::class, 'editAbout'])->name('admin.about.edit');
        Route::get('/contact/edit', [AdminController::class, 'editContact'])->name('admin.contact.edit');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::put('/admin/home/update', [AdminController::class, 'updateHome'])->name('admin.home.update');

        // Routes pour la modification des sections
        Route::prefix('admin/sections')->name('admin.sections.')->group(function () {
            Route::get('/hero/edit', [AdminController::class, 'editHeroSection'])->name('hero.edit');
            Route::get('/presentation/edit', [AdminController::class, 'editPresentationSection'])->name('presentation.edit');
            Route::get('/programmes/edit', [AdminController::class, 'editProgrammesSection'])->name('programmes.edit');
            Route::get('/certification/edit', [AdminController::class, 'editCertificationSection'])->name('certification.edit');
            Route::get('/inscription/edit', [AdminController::class, 'editInscriptionSection'])->name('inscription.edit');
            Route::get('/gallery/edit', [AdminController::class, 'editGallerySection'])->name('gallery.edit');

            Route::put('/hero/update', [AdminController::class, 'updateHeroSection'])->name('hero.update');
            Route::put('/presentation/update', [AdminController::class, 'updatePresentationSection'])->name('presentation.update');
            Route::put('/programmes/update', [AdminController::class, 'updateProgrammesSection'])->name('programmes.update');
            Route::put('/certification/update', [AdminController::class, 'updateCertificationSection'])->name('certification.update');
            Route::put('/inscription/update', [AdminController::class, 'updateInscriptionSection'])->name('inscription.update');
            Route::put('/gallery/update', [AdminController::class, 'updateGallerySection'])->name('gallery.update');
        });
    });
});

// Il faut ajouter les routes pour l'administration
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Routes de listing
    Route::get('/presentations', [AdminController::class, 'presentations'])->name('presentations');
    Route::get('/certifications', [AdminController::class, 'certifications'])->name('certifications');
    Route::get('/programmes', [AdminController::class, 'programmes'])->name('programmes');

    // Routes CRUD pour chaque section avec le bon préfixe de nom
    Route::resource('presentation', PresentationController::class)->names([
        'index' => 'presentation.index',
        'create' => 'presentation.create',
        'store' => 'presentation.store',
        'edit' => 'presentation.edit',
        'update' => 'presentation.update',
        'destroy' => 'presentation.destroy',
    ]);

    Route::resource('certification', CertificationController::class)->names([
        'index' => 'certification.index',
        'create' => 'certification.create',
        'store' => 'certification.store',
        'edit' => 'certification.edit',
        'update' => 'certification.update',
        'destroy' => 'certification.destroy',
    ]);

    Route::resource('programme', ProgrammeController::class)->names([
        'index' => 'programme.index',
        'create' => 'programme.create',
        'store' => 'programme.store',
        'edit' => 'programme.edit',
        'update' => 'programme.update',
        'destroy' => 'programme.destroy',
    ]);

    // Pages d'édition principales
    Route::get('/home/edit', [AdminController::class, 'editHome'])->name('home.edit');
    Route::get('/programmes/edit', [AdminController::class, 'editProgrammes'])->name('programmes.edit');
    Route::get('/contact/edit', [AdminController::class, 'editContact'])->name('contact.edit');

    Route::get('/inscription/edit', [AdminController::class, 'editInscription'])->name('inscription.edit');
    Route::put('/sections/inscription/documents', [AdminController::class, 'updateInscriptionDocuments'])
        ->name('sections.inscription.documents.update');

    // Routes pour la gestion des formations
    Route::prefix('sections')->name('sections.')->group(function () {
        // Routes existantes pour les sections
        Route::put('/hero/update', [AdminController::class, 'updateHeroSection'])->name('hero.update');
        Route::put('/gallery/update', [AdminController::class, 'updateGallerySection'])->name('gallery.update');

        // Nouvelles routes pour les formations
        Route::get('/formations', [AdminController::class, 'getFormations'])->name('formations.index');
        Route::post('/formations', [AdminController::class, 'storeFormation'])->name('formations.store');
        Route::put('/formations/{index}', [AdminController::class, 'updateFormation'])->name('formations.update');
        Route::delete('/formations/{index}', [AdminController::class, 'deleteFormation'])->name('formations.destroy');
        Route::put('/formations', [AdminController::class, 'updateFormations'])->name('formations.update');
    });
});
