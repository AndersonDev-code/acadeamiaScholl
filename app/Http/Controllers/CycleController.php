<?php
// app/Http/Controllers/CycleController.php

namespace App\Http\Controllers;

use App\Models\Cycle;
use App\Models\Etablissement;
use Illuminate\Http\Request;

class CycleController extends Controller
{
    public function index()
    {
        $cycles = Cycle::withCount('filieres')
            ->with('etablissement')
            ->latest()->paginate(15);

        return view('cycles.index', compact('cycles'));
    }

    public function create()
    {
        $etablissements = Etablissement::where('actif', true)->orderBy('nom')->get();
        return view('cycles.create', compact('etablissements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'               => 'required|string|max:100',
            'code'              => 'required|string|max:20|unique:cycles',
            'etablissement_id'  => 'required|exists:etablissements,id',
            'duree_annees'      => 'required|integer|min:1|max:10',
        ]);

        Cycle::create($request->all());

        return redirect()->route('cycles.index')
            ->with('success', "Cycle « {$request->nom} » créé avec succès.");
    }

    public function show(Cycle $cycle)
    {
        $cycle->load('filieres.specialites', 'etablissement');
        return view('cycles.show', compact('cycle'));
    }

    public function edit(Cycle $cycle)
    {
        $etablissements = Etablissement::where('actif', true)->orderBy('nom')->get();
        return view('cycles.edit', compact('cycle', 'etablissements'));
    }

    public function update(Request $request, Cycle $cycle)
    {
        $request->validate([
            'nom'              => 'required|string|max:100',
            'code'             => 'required|string|max:20|unique:cycles,code,' . $cycle->id,
            'etablissement_id' => 'required|exists:etablissements,id',
            'duree_annees'     => 'required|integer|min:1|max:10',
        ]);

        $cycle->update($request->all());

        return redirect()->route('cycles.index')
            ->with('success', "Cycle « {$cycle->nom} » modifié avec succès.");
    }

    public function destroy(Cycle $cycle)
    {
        $nom = $cycle->nom;
        $cycle->delete();
        return redirect()->route('cycles.index')
            ->with('success', "Cycle « {$nom} » supprimé.");
    }
}


