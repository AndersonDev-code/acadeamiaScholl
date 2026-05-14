<?php
// app/Http/Controllers/EtudiantController.php
namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Niveau;
use App\Models\Etablissement;
use App\Models\Filiere;
use App\Models\User;
use App\Models\Specialite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EtudiantController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = Etudiant::with('user', 'niveau.specialite.filiere.cycle.etablissement');

    //     // Filtres topbar
    //     if ($request->filled('etablissement_id')) {
    //         $query->whereHas('niveau.specialite.filiere.cycle', fn($q) =>
    //             $q->where('etablissement_id', $request->etablissement_id));
    //     }
    //     if ($request->filled('cycle_id')) {
    //         $query->whereHas('niveau.specialite.filiere', fn($q) =>
    //             $q->where('cycle_id', $request->cycle_id));
    //     }
    //     if ($request->filled('filiere_id')) {
    //         $query->whereHas('niveau.specialite', fn($q) =>
    //             $q->where('filiere_id', $request->filiere_id));
    //     }
    //     if ($request->filled('specialite_id')) {
    //         $query->whereHas('niveau', fn($q) =>
    //             $q->where('specialite_id', $request->specialite_id));
    //     }
    //     if ($request->filled('search')) {
    //         $s = $request->search;
    //         $query->where(function ($q) use ($s) {
    //             $q->where('matricule', 'like', "%$s%")
    //               ->orWhereHas('user', fn($u) =>
    //                     $u->where('name', 'like', "%$s%")
    //                       ->orWhere('email', 'like', "%$s%"));
    //         });
    //     }

    //     $etudiants     = $query->latest()->paginate(15)->withQueryString();
    //     $etablissements = Etablissement::all();
    //     $niveaux       = Niveau::with('specialite.filiere')->get();
    //     $filieres = Filiere::orderBy('nom')->get();

    //     return view('etudiants.index', compact('etudiants', 'etablissements', 'niveaux','filieres'));
    // }


    public function create()
{
    $niveaux = Niveau::with('specialite.filiere.cycle.etablissement')->get();
    $etablissements = Etablissement::all();
    $specialites = Specialite::orderBy('nom')->get();
    $filieres = Filiere::all();

    // NE PAS passer $permissions ici — ce n'est pas un utilisateur
    return view('etudiants.create', compact('niveaux', 'etablissements','specialites','filieres'));
}


    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:150',
            'prenom'           => 'required|string|',
            'email'            => 'required|email|unique:users',
            'niveau_id'        => 'required|exists:niveaux,id',
            'date_naissance'   => 'nullable|date',
            'sexe'             => 'required|string',
            'matricule'        => 'nullable|string|unique:etudiants',
            'diplome'          => 'required|string',
            'nom_specialite'   => 'nullable|string',
            'telephone'        => 'required|string',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'prenom'   => $request->prenom,
            'email'    => $request->email,
            'password' => Hash::make('password123'),
            'role'     => 'etudiant',
        ]);

        $matricule = $request->matricule ?? strtoupper(Str::random(2)) . rand(1000, 9999) . strtoupper(Str::random(2));

        Etudiant::create([
            'user_id'          => $user->id,
            'niveau_id'        => $request->niveau_id,
            'matricule'        => $matricule,
            'date_naissance'   => $request->date_naissance,
            'sexe'             => $request->sexe,
            'telephone'        => $request->telephone,
            'diplome'          => $request->diplome,
            'nom_specialite'   => $request->nom_specialite,
        ]);

        return redirect()->route('dashboard')
            ->with('success', "Étudiant {$user->name} créé. Matricule : {$matricule}. Mot de passe par défaut : password123");
    }

    public function show(Etudiant $etudiant)
    {
        $etudiant->load('user', 'niveau.specialite.filiere.cycle.etablissement', 'notes.matiere');
        return view('etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiant $etudiant)
    {
        $niveaux = Niveau::with('specialite.filiere')->get();
        $filiere = Filiere::with('filiere')->get();
        $etudiant->load('user');
        return view('etudiants.edit', compact('etudiant', 'niveaux','filiere'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'prenom'           => 'required|string|max:100',
            'email'            => 'required|email|unique:users,email,' . $etudiant->user_id,
            'niveau_id'        => 'required|exists:niveaux,id',
            'date_naissance'   => 'nullable|date',
            'sexe'             => 'nullable|in:M,F',
            'nom_specialite'   => 'nullable|string',
            'telephone'        => 'required|string',
            'diplome'          => 'required|string',
        ]);

        $etudiant->user->update([
            'name' => $request->name, 
            'prenom' => $request->prenom, 
            'email' => $request->email
            ]);

        $etudiant->update([
            'niveau_id' => $request->niveau_id,
            'date_naissance' => $request->date_naissance,
            'nom_specialite' => $request->nom_specialite,
            'telephone' =>$request->telephone,
            'diplome' =>$request->diplome,
            'sexe' => $request->sexe,
        ]);

        return redirect()->back()
            ->with('success', 'Étudiant modifié avec succès.');
    }

    public function destroy(Etudiant $etudiant)
    {
        $etudiant->user->delete();
        return redirect()->route('dashboard')->with('success', 'Étudiant supprimé.');
    }
}

