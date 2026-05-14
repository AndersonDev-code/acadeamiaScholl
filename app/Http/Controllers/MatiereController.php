<?php
// app/Http/Controllers/MatiereController.php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\User;
use App\Models\Specialite;
use App\Models\Filiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index(Request $request)
    {
        $query = Matiere::with('niveau.specialite.filiere', 'enseignant');

        // Filtre par niveau
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }

        // Filtre par enseignant (pour les enseignants connectés)
        if (auth()->user()->isEnseignant()) {
            $query->where('enseignant_id', auth()->id());
        }

        // Recherche
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nom', 'like', "%$s%")
                  ->orWhere('code', 'like', "%$s%");
            });
        }

        $matieres = $query->paginate(15)->withQueryString();
        // $niveaux  = Niveau::with('specialite.filiere')->get();
        $niveaux = Niveau::with('specialite')->get();
        $filieres = Filiere::all();
        $specialites = Specialite::orderBy('nom')->get();

        return view('matieres.index', compact('matieres', 'specialites','niveaux','filieres'));
    }

    public function create()
    {
        $niveaux     = Niveau::with('specialite.filiere')->get();
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();

        return view('matieres.create', compact('niveaux', 'enseignants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|string|max:100',
            'code'         => 'required|string|max:20|unique:matieres',
            'niveau_id'    => 'required|exists:niveaux,id',
            'credits'      => 'required|integer|min:1|max:30',
            'semestre'     => 'required|in:S1,S2',
            'enseignant_id'=> 'nullable|exists:users,id',
            'poids_cc'     => 'nullable|numeric|min:0|max:1',
            'poids_tpe'    => 'nullable|numeric|min:0|max:1',
            'poids_sn'     => 'nullable|numeric|min:0|max:1',
        ]);

        Matiere::create($request->all());

        return redirect()->route('matieres.index')
            ->with('success', "Matière « {$request->nom} » créée avec succès.");
    }

    public function show(Matiere $matiere)
    {
        $matiere->load('niveau.specialite.filiere', 'enseignant', 'notes.etudiant.user');
        return view('matieres.show', compact('matiere'));
    }

    public function edit(Matiere $matiere)
    {
        $niveaux     = Niveau::with('specialite.filiere')->get();
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();
        $filieres = Filiere::all();

        return view('matieres.edit', compact('matiere', 'niveaux', 'enseignants','filieres'));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $request->validate([
            'nom'          => 'required|string|max:100',
            'code'         => 'required|string|max:20|unique:matieres,code,' . $matiere->id,
            'niveau_id'    => 'required|exists:niveaux,id',
            'coefficient'  => 'required|integer|min:1|max:10',
            'credits'      => 'required|integer|min:1|max:30',
            'semestre'     => 'required|in:S1,S2',
            'enseignant_id'=> 'nullable|exists:users,id',
            'poids_cc'     => 'nullable|numeric|min:0|max:1',
            'poids_tpe'    => 'nullable|numeric|min:0|max:1',
            'poids_sn'     => 'nullable|numeric|min:0|max:1',
        ]);

        $matiere->update($request->all());

        return redirect()->route('matieres.index')
            ->with('success', "Matière « {$matiere->nom} » modifiée avec succès.");
    }

    public function destroy(Matiere $matiere)
    {
        $nom = $matiere->nom;
        $matiere->delete();

        return redirect()->route('matieres.index')
            ->with('success', "Matière « {$nom} » supprimée.");
    }
}
