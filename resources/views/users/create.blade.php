@extends('layouts.app')

@section('title', 'Nouvel Utilisateur')

@section('content')
<style>
    /* Intégration de tes styles personnalisés */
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
    .section-line { 
        width: 4px; 
        height: 16px; 
        background: #1a5c38; 
        border-radius: 10px; 
    }
    .card-custom {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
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
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom p-4">
                
                <div class="text-center mb-4">
                    <h4 class="fw-bold" style="color: #1a5c38; font-family: 'Syne', sans-serif;">
                        <i class="bi bi-person-plus-fill me-2"></i> Nouvel Utilisateur
                    </h4>
                    <p class="text-muted small">Créez un accès au système pour un collaborateur</p>
                </div>

                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="d-flex align-items-center mb-3">
                        <div class="section-line me-2"></div>
                        <h6 class="mb-0 fw-bold" style="font-size: 0.85rem;">Informations personnelles</h6>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person-fill text-success"></i></span>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="ex: Penda" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Prénom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person-fill text-success"></i></span>
                                <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" placeholder="ex: Anderson" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email professionnel</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-envelope-fill text-success"></i></span>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="dev@gmail.com" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Numéro de téléphone</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-phone-fill text-success"></i></span>
                                <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Ex: 676 44 33 60">
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <label class="form-label small fw-bold d-block">Rôle du compte</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="role" id="roleAdmin" value="admin" {{ old('role') == 'admin' ? 'checked' : '' }}>
                                <label class="btn btn-outline-success w-100 border text-muted py-2" for="roleAdmin" style="border-radius: 10px;">
                                    <i class="bi bi-shield-lock-fill text-success me-1"></i> Administrateur
                                </label>

                                <input type="radio" class="btn-check" name="role" id="roleEns" value="enseignant" {{ old('role') == 'enseignant' ? 'checked' : 'checked' }}>
                                <label class="btn btn-outline-danger w-100 border text-muted py-2" for="roleEns" style="border-radius: 10px;">
                                    <i class="bi bi-briefcase-fill text-warning me-1"></i> Enseignant
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="section-line me-2"></div>
                        <h6 class="mb-0 fw-bold" style="font-size: 0.85rem;">Assignation des Autorisations</h6>
                    </div>

                    <div class="bg-light p-3 border mb-4" style="border-radius: 15px;">
                        @foreach($permissions as $groupe => $permsGroupe)
                            <div class="fw-bold mb-2 mt-2 text-dark" style="font-size: 0.75rem; text-transform: uppercase;">
                                <i class="bi bi-caret-right-fill text-success"></i> {{ $groupe }}
                            </div>
                            <div class="row px-2">
                                @foreach($permsGroupe as $perm)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                   value="{{ $perm->id }}" id="perm-{{ $perm->id }}"
                                                   style="accent-color:#1a5c38;"
                                                   {{ in_array($perm->id, old('permissions', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="perm-{{ $perm->id }}">
                                                {{ $perm->label }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <div class="p-3 mb-4 text-center shadow-sm" style="border-radius: 12px; background: #e8f5e9; border: 1px dashed #1a5c38;">
                        <span class="small text-dark">
                            <i class="bi bi-key-fill me-1"></i> Mot de passe par défaut : <strong>password123</strong>
                        </span>
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('users.index') }}" class="btn px-5 py-2 fw-bold border" style="border-radius: 12px;">Annuler</a>
                        <button type="submit" class="btn px-5 py-2 fw-bold text-white shadow-sm" style="border-radius: 12px; background: #1a5c38;">
                            <i class="bi bi-check2-circle me-2"></i> Enregistrer
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection