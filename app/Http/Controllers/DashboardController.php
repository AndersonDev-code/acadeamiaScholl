<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\User;
use App\Models\Niveau;
use App\Models\Specialite;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Initialisation de la requête avec les relations nécessaires
        $query = User::has('etudiant')->with(['etudiant.specialite.filiere']);

        // 2. RECHERCHE TEXTUELLE
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('prenom', 'LIKE', "%{$search}%")
                  ->orWhereHas('etudiant', function($sq) use ($search) {
                      $sq->where('matricule', 'LIKE', "%{$search}%");
                  });
            });
        }

        // 3. FILTRE PAR CYCLE (Champ direct dans la table etudiants)
        if ($request->filled('cycle')) {
            $query->whereHas('etudiant', function($q) use ($request) {
                $q->where('cycle', $request->cycle);
            });
        }

        // 4. FILTRE PAR FILIÈRE
        if ($request->filled('filiere_id')) {
            $query->whereHas('etudiant.specialite', function($q) use ($request) {
                $q->where('filiere_id', $request->filiere_id);
            });
        }

        // 5. FILTRE PAR SPÉCIALITÉ
        if ($request->filled('specialite_id')) {
            $query->whereHas('etudiant', function($q) use ($request) {
                $q->where('specialite_id', $request->specialite_id);
            });
        }

        // Exécution de la requête
        $users = $query->get();

        // --- PRÉPARATION DES DONNÉES POUR LES SELECTS ---
        // $listCycles = \DB::table('etudiants')
        // ->selectRaw('DISTINCT cycle')
        // ->whereNotNull('cycle')
        // ->get()
        // ->pluck('cycle');


        $listCycles = \App\Models\Filiere::whereNotNull('cycle')
        ->distinct()
        ->pluck('cycle');
        // Filières : si un cycle est choisi, on pourrait filtrer (optionnel selon ta structure)
        $filieres = Filiere::orderBy('nom')->get();

        // Spécialités : si une filière est choisie, on ne montre que ses spécialités
        $specialites = Specialite::query();
        if ($request->filled('filiere_id')) {
            $specialites->where('filiere_id', $request->filiere_id);
        }
        $specialites = $specialites->orderBy('nom')->get();

        $niveaux = Niveau::all();

        return view('dashboard.admin', compact('users', 'niveaux', 'specialites', 'filieres', 'listCycles'));
    }
}