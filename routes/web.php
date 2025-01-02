<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProgrammesController as AdminProgrammesController;
use App\Http\Controllers\Admin\InscriptionController as AdminInscriptionController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\Admin\ProgrammesController;
use Illuminate\Support\Facades\Mail;

// Routes publiques
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/programmes', [PageController::class, 'programmes'])->name('programmes');
Route::get('/inscription', [PageController::class, 'inscription'])->name('inscription');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Routes pour l'inscription
Route::get('/inscription/form', [InscriptionController::class, 'showForm'])->name('inscription.form');
Route::post('/inscription/store', [InscriptionController::class, 'store'])->name('inscription.store');
Route::get('/inscription/success', [InscriptionController::class, 'success'])->name('inscription.success');

// Routes d'administration
Route::prefix('admin')->group(function () {
    // Routes accessibles sans authentification
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);

    // Routes protégées
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

        // Routes pour la page d'accueil
        Route::get('/pages/home/edit', [AdminHomeController::class, 'edit'])
            ->name('admin.pages.home.edit');
        Route::put('/pages/home', [AdminHomeController::class, 'update'])
            ->name('admin.pages.home.update');

        // Routes pour les autres pages
        Route::get('/pages/programmes/edit', [AdminProgrammesController::class, 'edit'])
            ->name('admin.programmes.edit');
        Route::put('/pages/programmes', [AdminProgrammesController::class, 'update'])
            ->name('admin.pages.programmes.update');

        Route::get('/pages/inscription/edit', [AdminInscriptionController::class, 'edit'])
            ->name('admin.inscription.edit');
        Route::put('/pages/inscription', [AdminInscriptionController::class, 'update'])
            ->name('admin.inscription.update');

        Route::get('/pages/contact/edit', [AdminContactController::class, 'edit'])
            ->name('admin.contact.edit');
        Route::put('/pages/contact', [AdminContactController::class, 'update'])
            ->name('admin.contact.update');

        // Routes pour la galerie
        Route::put('/gallery', [GalleryController::class, 'update'])
            ->name('admin.gallery.update');
        Route::delete('/gallery/images/{id}', [GalleryController::class, 'destroy'])
            ->name('admin.gallery.destroy');

        // Routes pour la gestion des inscriptions
        Route::get('/inscriptions', [AdminInscriptionController::class, 'index'])
            ->name('admin.inscriptions.index');
        Route::get('/inscriptions/{inscription}', [AdminInscriptionController::class, 'show'])
            ->name('admin.inscriptions.show');
        Route::put('/inscriptions/{inscription}/status', [AdminInscriptionController::class, 'updateStatus'])
            ->name('admin.inscriptions.updateStatus');
        Route::get('/inscriptions/{inscription}/download', [AdminInscriptionController::class, 'download'])
            ->name('admin.inscriptions.download');

        // Routes pour les programmes
        Route::get('/programmes/edit', [ProgrammesController::class, 'edit'])
            ->name('admin.programmes.edit');

        // Route pour la mise à jour du hero
        Route::put('/pages/programmes', [ProgrammesController::class, 'updateHero'])
            ->name('admin.pages.programmes.update');

        // Routes pour la gestion des formations
        Route::post('/formations', [ProgrammesController::class, 'store'])
            ->name('admin.formations.store');
        Route::put('/formations/{id}', [ProgrammesController::class, 'update'])
            ->name('admin.formations.update');
        Route::delete('/formations/{id}', [ProgrammesController::class, 'deleteFormation'])
            ->name('admin.formations.delete');
    });
});

// Redirection de la route 'login' vers 'admin.login'
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::get('/test-mail', function () {
    Mail::raw('Test email', function($message) {
        $message->to('info@univmarysaintclaire.com')
                ->subject('Test Email');
    });

    return 'Email envoyé !';
});
