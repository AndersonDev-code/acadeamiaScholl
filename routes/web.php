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

    // ── Bulletins ─────────────────────────────────────────────────
    Route::get('/bulletins/{etudiant}', [BulletinController::class, 'show'])->name('bulletins.show');

    // ── API JSON pour les filtres dynamiques topbar (AJAX) ────────
    Route::get('/api/etablissements/{id}/cycles', function($id) { return App\Models\Cycle::where('etablissement_id', $id)->get(); });
    Route::get('/api/cycles/{id}/filieres', function($id) { return App\Models\Filiere::where('cycle_id', $id)->get(); });
    Route::get('/api/filieres/{id}/specialites', function($id) { return App\Models\Specialite::where('filiere_id', $id)->get(); });
    Route::get('/api/specialites/{id}/niveaux', function($id){ return App\Models\Niveau::where('specialite_id', $id)->get(); });

    // ══════════════════════════════════════════════════════════════
    // STRUCTURE ACADÉMIQUE & UTILISATEURS (Protégés par Permissions)
    // ══════════════════════════════════════════════════════════════
    
    // Structure académique
    Route::resource('etablissements', EtablissementController::class)->middleware('permission:voir_etablissements');
    Route::resource('cycles',         CycleController::class)->middleware('permission:voir_cycles');
    Route::resource('filieres',       FiliereController::class)->middleware('permission:voir_filieres');
    Route::resource('specialites',    SpecialiteController::class)->middleware('permission:voir_specialites');
    Route::resource('niveaux',        NiveauController::class)->middleware('permission:voir_niveaux');

    // Étudiants
   // La liste et la vue d'un étudiant demandent juste le droit de voir
    Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiants.index')->middleware('permission:voir_etudiants');
    Route::get('/etudiants/{etudiant}', [EtudiantController::class, 'show'])->name('etudiants.show')->middleware('permission:voir_etudiants');

    // La création, modification et suppression demandent leurs propres droits
    Route::get('/etudiants/create', [EtudiantController::class, 'create'])->name('etudiants.create')->middleware('permission:creer_etudiants');
    Route::post('/etudiants', [EtudiantController::class, 'store'])->name('etudiants.store')->middleware('permission:creer_etudiants');
    Route::get('/etudiants/{etudiant}/edit', [EtudiantController::class, 'edit'])->name('etudiants.edit')->middleware('permission:modifier_etudiants');
    Route::put('/etudiants/{etudiant}', [EtudiantController::class, 'update'])->name('etudiants.update')->middleware('permission:modifier_etudiants');
    Route::delete('/etudiants/{etudiant}', [EtudiantController::class, 'destroy'])->name('etudiants.destroy')->middleware('permission:supprimer_etudiants');


    // Utilisateurs + Gestion des Droits (Souvent réservé exclusivement aux Admins)
    Route::middleware(['permission:gerer_utilisateurs'])->group(function() {
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/permissions', [UserController::class, 'updatePermissions'])->name('users.permissions');
        Route::patch('/users/{user}/toggle-actif', [UserController::class, 'toggleActif'])->name('users.toggle-actif');
    });

    // ══════════════════════════════════════════════════════════════
    // MATIÈRES & NOTES
    // ══════════════════════════════════════════════════════════════
    Route::resource('matieres', MatiereController::class)->middleware('permission:voir_matieres');

    // ── NOTES ─────────────────────────────────────────────────
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index')->middleware('permission:voir_notes');
    Route::get('/notes/saisie/{matiere}', [NoteController::class, 'saisie'])->name('notes.saisie')->middleware('permission:saisir_notes');
    Route::post('/notes/saisie/{matiere}', [NoteController::class, 'storeMasse'])->name('notes.storeMasse')->middleware('permission:saisir_notes');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy')->middleware('permission:supprimer_notes');
});