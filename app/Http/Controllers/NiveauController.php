<?php
// app/Http/Controllers/NiveauController.php

namespace App\Http\Controllers;

use App\Models\Niveau;
use App\Models\Specialite;
use Illuminate\Http\Request;

class NiveauController extends Controller
{
    public function index()
    {
        $niveaux = Niveau::withCount('etudiants')
            ->with('specialite.filiere')
            ->latest()->paginate(15);

        return view('niveaux.index', compact('niveaux'));
    }

    public function create()
    {
        $specialites = Specialite::with('filiere')->orderBy('nom')->get();
        return view('niveaux.create', compact('specialites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|string|max:100',
            'numero'       => 'required|integer|min:1|max:10',
            'specialite_id'=> 'required|exists:specialites,id',
        ]);

        Niveau::create($request->all());

        return redirect()->route('niveaux.index')
            ->with('success', "Niveau « {$request->nom} » créé avec succès.");
    }

    public function show(Niveau $niveau)
    {
        $niveau->load('etudiants.user', 'matieres', 'specialite.filiere');
        return view('niveaux.show', compact('niveau'));
    }

    public function edit(Niveau $niveau)
    {
        $specialites = Specialite::with('filiere')->orderBy('nom')->get();
        return view('niveaux.edit', compact('niveau', 'specialites'));
    }

    public function update(Request $request, Niveau $niveau)
    {
        $request->validate([
            'nom'          => 'required|string|max:100',
            'numero'       => 'required|integer|min:1|max:10',
            'specialite_id'=> 'required|exists:specialites,id',
        ]);

        $niveau->update($request->all());

        return redirect()->route('niveaux.index')
            ->with('success', "Niveau « {$niveau->nom} » modifié avec succès.");
    }

    public function destroy(Niveau $niveau)
    {
        $nom = $niveau->nom;
        $niveau->delete();
        return redirect()->route('niveaux.index')
            ->with('success', "Niveau « {$nom} » supprimé.");
    }
}
