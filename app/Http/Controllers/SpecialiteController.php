<?php
// app/Http/Controllers/SpecialiteController.php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Specialite;
use App\Models\Niveau;
use Illuminate\Http\Request;

class SpecialiteController extends Controller
{
    public function index()
    {
        $specialites = Specialite::withCount('niveaux')
            ->with('filiere.cycle')
            ->latest()->paginate(15);
            $niveaux = Niveau::with('specialite')->get();
            $filieres = Filiere::orderBy('nom')->get();

        return view('specialites.index', compact('specialites','niveaux','filieres'));
    }

    public function create()
    {
        $filieres = Filiere::with('cycle')->orderBy('nom')->get();
        $niveaux = Niveau::with('specialite')->get();
        $specialites = Specialite::all();

        return view('specialites.create', compact('filieres','niveaux','specialites'));
    }

    public function store(Request $request)
    {
    
        $request->validate([
            'nom'        => 'required|string|max:100',
            'code'       => 'required|string|max:20|unique:specialites',
            'filiere_id' => 'required|exists:filieres,id',
            'description'=> 'nullable|string',
        ]);

        Specialite::create($request->all());

        return redirect()->route('specialites.index')
        ->with('success', "Spécialité « {$request->nom} » créée avec succès.");
    }

    public function show(Specialite $specialite)
    {
        $specialite->load('niveaux', 'filiere.cycle');
        return view('specialites.show', compact('specialite'));
    }

    public function edit(Specialite $specialite)
    {
        $filieres = Filiere::with('cycle')->orderBy('nom')->get();
        return view('specialites.edit', compact('specialite', 'filieres'));
    }

    public function update(Request $request, Specialite $specialite)
    {
        $request->validate([
            'nom'        => 'required|string|max:100',
            'code'       => 'required|string|max:20|unique:specialites,code,' . $specialite->id,
            'filiere_id' => 'required|exists:filieres,id',
            'description'=> 'nullable|string',
        ]);

        $specialite->update($request->all());

        return redirect()->route('specialites.index')
            ->with('success', "Spécialité « {$specialite->nom} » modifiée avec succès.");
    }

    public function destroy(Specialite $specialite)
    {
        $nom = $specialite->nom;
        $specialite->delete();
        return redirect()->route('specialites.index')
            ->with('success', "Spécialité « {$nom} » supprimée.");
    }
}

