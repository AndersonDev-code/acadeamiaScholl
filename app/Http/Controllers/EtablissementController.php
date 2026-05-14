<?php
// app/Http/Controllers/EtablissementController.php

namespace App\Http\Controllers;

use App\Models\Etablissement;
use Illuminate\Http\Request;

class EtablissementController extends Controller
{
    public function index()
    {
        $etablissements = Etablissement::withCount('cycles')
            ->latest()->paginate(15);

        return view('etablissements.index', compact('etablissements'));
    }

    public function create()
    {
        return view('etablissements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'       => 'required|string|max:100',
            'code'      => 'required|string|max:20|unique:etablissements',
            'adresse'   => 'nullable|string|max:255',
            'email'     => 'nullable|email',
            'telephone' => 'nullable|string|max:30',
        ]);

        Etablissement::create([
            'nom'       => $request->nom,
            'code'      => strtoupper($request->code),
            'adresse'   => $request->adresse,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'actif'     => $request->boolean('actif', true),
        ]);

        return redirect()->route('etablissements.index')
            ->with('success', "Établissement « {$request->nom} » créé avec succès.");
    }

    public function show(Etablissement $etablissement)
    {
        $etablissement->load('cycles.filieres.specialites');
        return view('etablissements.show', compact('etablissement'));
    }

    public function edit(Etablissement $etablissement)
    {
        return view('etablissements.edit', compact('etablissement'));
    }

    public function update(Request $request, Etablissement $etablissement)
    {
        $request->validate([
            'nom'       => 'required|string|max:100',
            'code'      => 'required|string|max:20|unique:etablissements,code,' . $etablissement->id,
            'adresse'   => 'nullable|string|max:255',
            'email'     => 'nullable|email',
            'telephone' => 'nullable|string|max:30',
        ]);

        $etablissement->update([
            'nom'       => $request->nom,
            'code'      => strtoupper($request->code),
            'adresse'   => $request->adresse,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'actif'     => $request->boolean('actif', true),
        ]);

        return redirect()->route('etablissements.index')
            ->with('success', "Établissement « {$etablissement->nom} » modifié.");
    }

    public function destroy(Etablissement $etablissement)
    {
        $nom = $etablissement->nom;
        $etablissement->delete();
        return redirect()->route('etablissements.index')
            ->with('success', "Établissement « {$nom} » supprimé.");
    }
}
