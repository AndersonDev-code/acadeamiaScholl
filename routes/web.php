<?php
// routes/web.php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtablissementController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\NiveauController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Authentification ──────────────────────────────────────────────
Route::get('/',        [AuthController::class, 'showLogin']);
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Routes protégées (utilisateur connecté) ──────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard — accessible à tous les rôles connectés
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notes/{matiere}/pv', [NoteController::class, 'genererPV'])->name('notes.pv');

    // ── Bulletins — tous les rôles ─────────────────────────────────
    Route::get('/bulletins/{etudiant}', [BulletinController::class, 'show'])
         ->name('bulletins.show');

    // ── API JSON pour les filtres dynamiques topbar ────────────────
    // Routes pour l'AJAX
Route::get('/api/etablissements/{id}/cycles', function($id) {
    return App\Models\Cycle::where('etablissement_id', $id)->get();
});
Route::get('/api/cycles/{id}/filieres', function($id) {
    return App\Models\Filiere::where('cycle_id', $id)->get();
});
Route::get('/api/filieres/{id}/specialites', function($id) {
    return App\Models\Specialite::where('filiere_id', $id)->get();
});
Route::get('/api/specialites/{id}/niveaux',function($id){
    return App\Models\Niveau::where('specialite_id', $id)->get();
});
    // ══════════════════════════════════════════════════════════════
    // SUPER ADMIN + ADMIN uniquement
    // ══════════════════════════════════════════════════════════════
    Route::middleware(['role:super_admin,admin'])->group(function () {

        // Structure académique
        Route::resource('etablissements', EtablissementController::class);
        Route::resource('cycles',         CycleController::class);
        Route::resource('filieres',       FiliereController::class);
        Route::resource('specialites',    SpecialiteController::class);
        Route::resource('niveaux',        NiveauController::class);

        // Étudiants
        Route::resource('etudiants', EtudiantController::class);

        // Utilisateurs + Permissions
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/permissions',
            [UserController::class, 'updatePermissions']
        )->name('users.permissions');
        Route::patch('/users/{user}/toggle-actif',
            [UserController::class, 'toggleActif']
        )->name('users.toggle-actif');
    });

    // ══════════════════════════════════════════════════════════════
    // MATIÈRES — Admin voit tout, Enseignant voit les siennes
    // ══════════════════════════════════════════════════════════════
    Route::middleware(['role:super_admin,admin,enseignant'])->group(function () {

        Route::resource('matieres', MatiereController::class);

        // ── NOTES ─────────────────────────────────────────────────
        // Liste des matières pour saisie
        Route::get('/notes', [NoteController::class, 'index'])
             ->name('notes.index');

        // Saisie des notes — vérification permission pour enseignant
        Route::get('/notes/saisie/{matiere}',
            [NoteController::class, 'saisie']
        )->name('notes.saisie');

        Route::post('/notes/saisie/{matiere}',
            [NoteController::class, 'storeMasse']
        )->name('notes.storeMasse');

        Route::delete('/notes/{note}',
            [NoteController::class, 'destroy']
        )->name('notes.destroy');
    });
});
