{{-- resources/views/matieres/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Nouvelle Matière')
@section('content')
<div class="mb-3">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Nouvelle Matière</h5>
</div>
<div class="card p-4" style="max-width:600px;">
    <form method="POST" action="{{ route('matieres.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required placeholder="ex: Programmation">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="ex: PROG101">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Niveau <span class="text-danger">*</span></label>
                <select name="niveau_id" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}" {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->specialite->nom ?? '' }} — {{ $niveau->nom }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Enseignant</label>
                <select name="enseignant_id" class="form-select">
                    <option value="">-- Non assigné --</option>
                    @foreach($enseignants as $ens)
                    <option value="{{ $ens->id }}" {{ old('enseignant_id') == $ens->id ? 'selected' : '' }}>
                        {{ $ens->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Coefficient</label>
                <input type="number" name="coefficient" class="form-control" value="{{ old('coefficient', 1) }}" min="1" max="10">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Crédits</label>
                <input type="number" name="credits" class="form-control" value="{{ old('credits', 1) }}" min="1" max="30">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Semestre</label>
                <select name="semestre" class="form-select">
                    <option value="S1" {{ old('semestre') == 'S1' ? 'selected' : '' }}>Semestre 1</option>
                    <option value="S2" {{ old('semestre') == 'S2' ? 'selected' : '' }}>Semestre 2</option>
                </select>
            </div>

            {{-- Pondération personnalisée --}}
            <div class="col-12">
                <div class="alert alert-info py-2 mb-0" style="font-size:.8rem;">
                    ℹ️ Laissez les poids vides pour utiliser la formule globale :
                    CC×{{ config('notes.poids.cc') * 100 }}% +
                    TPE×{{ config('notes.poids.tpe') * 100 }}% +
                    SN×{{ config('notes.poids.sn') * 100 }}%
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Poids CC (0-1)</label>
                <input type="number" name="poids_cc" class="form-control" value="{{ old('poids_cc') }}" step="0.01" min="0" max="1" placeholder="ex: 0.30">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Poids TPE (0-1)</label>
                <input type="number" name="poids_tpe" class="form-control" value="{{ old('poids_tpe') }}" step="0.01" min="0" max="1" placeholder="ex: 0.20">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Poids SN (0-1)</label>
                <input type="number" name="poids_sn" class="form-control" value="{{ old('poids_sn') }}" step="0.01" min="0" max="1" placeholder="ex: 0.50">
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('matieres.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn" style="background:#1a5c38;color:#fff;font-weight:600;">💾 Enregistrer</button>
        </div>
    </form>
</div>
@endsection
