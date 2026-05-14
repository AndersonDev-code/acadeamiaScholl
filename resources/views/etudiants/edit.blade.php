{{-- resources/views/etudiants/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier Étudiant')
@section('content')
<div class="mb-3">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Modifier l'Étudiant</h5>
    <small class="text-muted">Matricule : {{ $etudiant->matricule }}</small>
</div>
<div class="card p-4" style="max-width:600px;">
    <form method="POST" action="{{ route('etudiants.update', $etudiant) }}">
        @csrf @method('PUT')
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Nom complet <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $etudiant->user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $etudiant->user->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Matricule</label>
                <input type="text" name="matricule" class="form-control" value="{{ old('matricule', $etudiant->matricule) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Niveau <span class="text-danger">*</span></label>
                <select name="niveau_id" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}" {{ old('niveau_id', $etudiant->niveau_id) == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->specialite->nom ?? '' }} — {{ $niveau->nom }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Année académique <span class="text-danger">*</span></label>
                <select name="annee_academique" class="form-select" required>
                    @foreach(config('notes.annees') as $annee)
                    <option value="{{ $annee }}" {{ old('annee_academique', $etudiant->annee_academique) == $annee ? 'selected' : '' }}>
                        {{ $annee }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Sexe</label>
                <select name="sexe" class="form-select">
                    <option value="">-- Choisir --</option>
                    <option value="M" {{ old('sexe', $etudiant->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                    <option value="F" {{ old('sexe', $etudiant->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Date de naissance</label>
                <input type="date" name="date_naissance" class="form-control"
                       value="{{ old('date_naissance', $etudiant->date_naissance?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Lieu de naissance</label>
                <input type="text" name="lieu_naissance" class="form-control"
                       value="{{ old('lieu_naissance', $etudiant->lieu_naissance) }}">
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn" style="background:#1a5c38;color:#fff;font-weight:600;">💾 Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
