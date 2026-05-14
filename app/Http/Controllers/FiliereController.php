<?php
// app/Http/Controllers/FiliereController.php

namespace App\Http\Controllers;

use App\Models\Cycle;
use App\Models\Filiere;
use App\Models\Specialite;
use App\Models\Niveau;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::withCount('specialites')
            ->with('cycle.etablissement')
            ->latest()->paginate(15);

            $niveaux = Niveau::with('specialite')->get();
            $specialites = Specialite::all();

        return view('filieres.index', compact('filieres','specialites','niveaux'));
    }

    public function create()
    {
        $cycles = Cycle::with('etablissement')->orderBy('nom')->get();
        return view('filieres.create', compact('cycles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'code'     => 'required|string|max:20|unique:filieres',
            'cycle'    => 'nullable|string',
        ]);

        Filiere::create([
            'code' => $request->code,
            'nom' => $request->nom,
            'cycle' => $request->cycle,
        ]);

        return redirect()->route('filieres.index')
            ->with('success', "Filière « {$request->nom} » créée avec succès.");
    }

    public function show(Filiere $filiere)
    {
        $filiere->load('specialites.niveaux', 'cycle.etablissement');
        return view('filieres.show', compact('filiere'));
    }

    public function edit(Filiere $filiere)
    {
        $cycles = Cycle::with('etablissement')->orderBy('nom')->get();
        return view('filieres.edit', compact('filiere', 'cycles'));
    }

    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'code'     => 'required|string|max:20|unique:filieres,code,' . $filiere->id,
            // 'cycle_id' => 'required|exists:cycles,id',
            'description' => 'nullable|string',
        ]);

        $filiere->update($request->all());

        return redirect()->route('filieres.index')
            ->with('success', "Filière « {$filiere->nom} » modifiée avec succès.");
    }

    public function destroy(Filiere $filiere)
    {
        $nom = $filiere->nom;
        $filiere->delete();
        return redirect()->route('filieres.index')
            ->with('success', "Filière « {$nom} » supprimée.");
    }
}
