<?php

use App\Http\Controllers\AmendeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RetourController;
use App\Models\Etudiant;
use App\Models\Livre;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $stats = [
        'livres' => Livre::count(),
        'disponibles' => Livre::where('stock', '>', 0)->count(),
        'etudiants' => Etudiant::count(),
    ];

    $featuredLivres = Livre::latest()->take(3)->get();

    return view('accueil', compact('stats', 'featuredLivres'));
})->name('accueil');

Route::get('/catalogue', [LivreController::class, 'index'])->name('catalogue');
Route::get('/livres/{livre}', [LivreController::class, 'show'])
    ->whereNumber('livre')
    ->name('livres.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/emprunts', [EmpruntController::class, 'index'])->name('emprunts.index');
    Route::get('/emprunts/creer', [EmpruntController::class, 'create'])->name('emprunts.create');
    Route::post('/emprunts', [EmpruntController::class, 'store'])->name('emprunts.store');

    Route::get('/retours', [RetourController::class, 'index'])->name('retours.index');
    Route::get('/retours/creer', [RetourController::class, 'create'])->name('retours.create');
    Route::post('/retours', [RetourController::class, 'store'])->name('retours.store');

    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/creer', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

    Route::get('/amendes', [AmendeController::class, 'index'])->name('amendes.index');
    Route::patch('/amendes/{amende}/payer', [AmendeController::class, 'payer'])->name('amendes.payer');

    Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiants.index');
    Route::get('/etudiants/creer', [EtudiantController::class, 'create'])->name('etudiants.create');
    Route::post('/etudiants', [EtudiantController::class, 'store'])->name('etudiants.store');
    Route::get('/etudiants/{etudiant}', [EtudiantController::class, 'show'])
        ->whereNumber('etudiant')
        ->name('etudiants.show');
    Route::get('/etudiants/{etudiant}/modifier', [EtudiantController::class, 'edit'])
        ->whereNumber('etudiant')
        ->name('etudiants.edit');
    Route::put('/etudiants/{etudiant}', [EtudiantController::class, 'update'])
        ->whereNumber('etudiant')
        ->name('etudiants.update');
    Route::delete('/etudiants/{etudiant}', [EtudiantController::class, 'destroy'])
        ->whereNumber('etudiant')
        ->name('etudiants.destroy');

    Route::get('/livres', [LivreController::class, 'manage'])->name('livres.index');
    Route::get('/livres/creer', [LivreController::class, 'create'])->name('livres.create');
    Route::post('/livres', [LivreController::class, 'store'])->name('livres.store');
    Route::get('/livres/{livre}/modifier', [LivreController::class, 'edit'])
        ->whereNumber('livre')
        ->name('livres.edit');
    Route::put('/livres/{livre}', [LivreController::class, 'update'])
        ->whereNumber('livre')
        ->name('livres.update');
    Route::delete('/livres/{livre}', [LivreController::class, 'destroy'])
        ->whereNumber('livre')
        ->name('livres.destroy');

    Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategorieController::class, 'update'])
        ->whereNumber('category')
        ->name('categories.update');
    Route::delete('/categories/{category}', [CategorieController::class, 'destroy'])
        ->whereNumber('category')
        ->name('categories.destroy');
});

// Redirect /home → /dashboard
Route::redirect('/home', '/dashboard');
