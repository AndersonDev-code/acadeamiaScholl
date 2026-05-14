@extends('layouts.app')
@section('title', 'Liste des Étudiants')

@section('content')
<style>
    .custom-input .input-group-text {
        border-radius: 10px 0 0 10px;
        border-color: #e0e0e0;
        background-color: #ffffff;
        color: #9e9e9e;
    }
    .custom-input .form-control {
        border-radius: 0 10px 10px 0;
        border-color: #e0e0e0;
        font-size: 0.9rem;
    }
    .custom-select {
        border-radius: 10px;
        border-color: #e0e0e0;
        font-size: 0.85rem;
        color: #6c757d;
    }
    .btn-check:checked + .btn-outline-success {
        background-color: #e8f5e9;
        border-color: #1a5c38;
        color: #1a5c38;
    }
    .btn-check:checked + .btn-outline-danger {
        background-color: #ffebee;
        border-color: #d32f2f;
        color: #d32f2f;
    }
    .modal-content { border-radius: 20px; }
    .section-line { width: 4px; height: 16px; background: #1a5c38; border-radius: 10px; }
</style>

<!-- <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Liste des Etudiants</h5>
        <small class="text-muted">{{ $etudiants->total() }} etudiant(s) inscrit(s)</small>
    </div>
    <button class="btn text-white px-3" style="background:#1a5c38; font-weight:600; border-radius:8px;" 
            data-bs-toggle="modal" data-bs-target="#createEtudiantModal">
        <i class="bi bi-person-plus-fill me-2"></i> Créer Étudiant
    </button>
</div> -->

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:400px;">
        <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary">🔍</button>
    </div>
</form>

<!-- <div class="card shadow-sm border-0" style="border-radius:12px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-3">Matricule</th>
                    <th>Nom & Prénom</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($etudiants as $etudiant)
                <tr>
                    <td class="ps-3"><span class="badge bg-light text-dark border">{{ $etudiant->matricule }}</span></td>
                    <td class="fw-bold text-secondary">{{ $etudiant->user->name }}</td>
                    <td class="text-end pe-3">
                        <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-sm btn-primary">Modifier</a>
                        </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div> -->

<div class="modal fade" id="createEtudiantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header border-0 pb-0 justify-content-center position-relative pt-4">
                <h5 class="modal-title fw-bold" style="color: #1a5c38; font-family: 'Syne', sans-serif;">
                    <i class="bi bi-person-plus-fill me-2"></i> Nouvel Etudiant
                </h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-1" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('etudiants.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 pt-4">
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="section-line me-2"></div>
                        <h6 class="mb-0 fw-bold" style="font-size: 0.85rem;">Informations personnelles</h6>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="text" name="name" class="form-control" placeholder="Entrez le nom" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Prénom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="prenom" class="form-control" placeholder="Entrez le Prénom">
                            </div>
                        </div>
                         <div class="col-md-6">
                            <label class="form-label small fw-bold">Numero de telephone</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                <input type="tel" name="telephone" class="form-control" placeholder="676 44 33 60" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Dev@gmail.com" required>
                            </div>
                        </div>
                         <div class="col-md-6">
                            <label class="form-label small fw-bold">Date de naissance</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" name="date_naissance" class="form-control" placeholder="01 janvier 2026" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold d-block">Sexe</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="sexe" id="sexeM" value="M" checked>
                                <label class="btn btn-outline-success w-100 border text-muted py-2" for="sexeM" style="border-radius: 10px;">
                                    <i class="bi bi-gender-male me-1"></i> Male
                                </label>
                                <input type="radio" class="btn-check" name="sexe" id="sexeF" value="F">
                                <label class="btn btn-outline-danger w-100 border text-muted py-2" for="sexeF" style="border-radius: 10px;">
                                    <i class="bi bi-gender-female me-1"></i> Femelle
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="section-line me-2"></div>
                        <h6 class="mb-0 fw-bold" style="font-size: 0.85rem;">Informations Academique</h6>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Filiere</label>
                            <select name="niveau_id" class="form-select custom-select" required>
                                <option value="">Choisir le Niveau</option>
                                @foreach($niveaux as $niveau)
                                    <option value="{{ $niveau->id }}">
                                        {{ $niveau->specialite->nom ?? '' }} - {{ $niveau->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Specialite</label>
                            <select name="annee_academique" class="form-select custom-select" required>
                                @foreach(config('notes.annees') as $annee)
                                    <option value="{{ $annee }}">{{ $annee }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Diplome</label>
                            <select name="diplome" class="form-select custom-select" required>
                            <option select disable>Choisir le Diplome</option>
                             <option>Baccalaureat</option>
                             <option>BTS</option>
                             <option>Licence<option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Niveau</label>
                            <select name="diplome" class="form-select custom-select" required>
                            <option>Choisir le Niveau</option>
                             <option value="1">1</option>
                             <option value="2">2</option>
                             <option value="3">3<option>
                             <option value="4">4<option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 justify-content-center gap-3 pb-5 pt-4">
                    <button type="button" class="btn px-5 py-2 fw-bold border" 
                    data-bs-dismiss="modal" style="border-radius: 12px;">Annuler</button>
                    <button type="submit" class="btn px-5 py-2 fw-bold text-white shadow-sm" style="border-radius: 12px; background: #1a5c38;">
                        <i class="bi bi-check2-circle me-2"></i> Enregistre
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection