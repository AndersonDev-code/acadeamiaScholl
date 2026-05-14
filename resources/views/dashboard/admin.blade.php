{{-- resources/views/dashboard/admin.blade.php --}}
@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')



<!-- <div class="d-flex justify-content-between align-items-center mb-4 p-2" style="background-color: #f8f9fa; border-radius: 8px;">
    
    <h2 class="h5 mb-0 fw-bold text-dark" style="letter-spacing: -0.5px;">
        Liste des Etudiants de Genie Logiciel
    </h2>

    <div class="d-flex align-items-center gap-4">
    
    <form action="{{ route('dashboard') }}" method="GET" class="input-group shadow-sm " style="width: 350px;border-radius: 10px; margin-bottom:-2px;">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}" 
               class="form-control border-1 border-end-0 bg-white " 
               placeholder="Rechercher nom ou matricule..." 
               style="border-color: #ced4da;"> 
        
        <button type="submit" class="input-group-text bg-white border-1 border-start-0" style="border-color: #ced4da;">
            <i class="bi bi-search text-secondary"></i>
        </button>
    </form> 


    <button class="btn btn-outline-dark d-flex align-items-center gap-2 px-3 py-1 bg-white shadow-sm" style="border-radius: 10px; border: 1px solid #ced4da;">
        <span class="fw-bold small" style="font-size: 0.8rem;">SUPER ADMIN</span>
        <div class="rounded-circle d-flex align-items-center justify-content-center border border-success" style="width: 28px; height: 28px;">
            <i class="bi bi-person-circle text-success fs-5"></i>
        </div>
    </button>

</div>
</div>

    <div class="table-head-custom">
        <div class="col-number">Matricule</div>
        <div class="col-nom">Nom de l'etudiant</div>
        <div class="col-actions text-end" style="width: 30%;">Actions</div>
    </div>

    @foreach($users as $fi)
        <div class="student-row">
            <div class="student-col col-number fw-bold text-muted" style="color: #333;">
                {{ $fi->etudiant?->matricule }}
            </div>

            <div class="student-col col-nom fw-bold text-uppercase" style="color: #333;">
                {{ $fi->name }} {{ $fi->prenom }}
            </div>

            <div class="student-col col-actions justify-content-end">
                <div class="d-flex gap-2">
                    <button class="btn btn-light btn-sm border shadow-sm">
                        <i class="bi bi-printer"></i>
                    </button>

                    <form action="#" class="">
                        @if($fi->etudiant)
                        <button class="btn  btn-sm px-3 text-white shadow-sm" 
                            style="background-color: #5f39a5;"
                            data-bs-toggle="modal"
                            data-bs-target="#editEtudiantModal{{ $fi->etudiant->id }}">
                            Modifier
                        </button>
                       
                        @else
                        <span class="badge bg-warning text-dark">Pas de profil étudiant</span>
                        @endif
                    </form>
                    

                    @if($fi->etudiant)
                    <form action="{{ route('etudiants.destroy', $fi->etudiant->id) }}" method="POST" onsubmit="return confirm('Supprimer ?');">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-sm px-3 text-white shadow-sm" style="background-color: #ff4d4d;">
                            Supprimer
                        </button>
                    </form>
                     @else
                     <span class="text-muted small">Non étudiant</span>
                     @endif
                </div>
            </div>
        </div>
         @include('etudiants.modal_edit', ['etudiant' => $fi->etudiant])
    @endforeach
</div> -->


<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h4 class="fw-bold mb-1" style="font-family:'Syne',sans-serif; color: #1e293b;">Liste des Étudiants</h4>
        <!-- <small class="text-muted">Génie Logiciel — {{ $users->count() }} inscrit(s)</small> -->
        <span class="badge bg-light text-dark border fw-medium" style="border-radius: 6px;">
            <i class="bi bi-collection me-1"></i> {{ $users->count() }} inscrits
        </span>
    </div>

    <div class="d-flex align-items-center gap-3">
        <form action="{{ route('dashboard') }}" method="GET" class="input-group" style="width: 280px;">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control border-end-0 border-light-subtle shadow-sm" 
                   placeholder="Rechercher..." 
                   style="border-radius: 10px 0 0 10px; font-size: 0.85rem; height: 42px;">
            <button class="btn btn-white border border-start-0 border-light-subtle shadow-sm px-3" type="submit" style="border-radius: 0 10px 10px 0;">
                <i class="bi bi-search text-muted"></i>
            </button>
        </form>

        <div class="dropdown user-profile-dropdown">
            <button class="btn btn-profile d-flex align-items-center gap-2 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-none d-md-block text-end me-1">
                    <div class="fw-bold text-dark small" style="line-height: 1;">{{ auth()->user()->name }}</div>
                    <span class="text-muted" style="font-size: 0.7rem; font-weight: 600;">SUPER ADMIN</span>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center border border-success bg-success-subtle" style="width: 32px; height: 32px;">
                    <i class="bi bi-person-circle text-success fs-5"></i>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li>
                    <h6 class="dropdown-header small text-muted">Gestion du compte</h6>
                </li>
                <li>
                    <hr class="dropdown-divider opacity-50">
                </li>
                <li>
                    <form action="{{ route('users.index') }}">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-success">
                            <i class="bi bi-person-fill text-success"></i> Gestion des Utilisateurs
                        </button>
                    </form>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr style="color: #0c0d11;">
                    <th>Matricule</th>
                    <th>Nom & Prénom</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $fi)
                <tr>
                    <td>
                        <span class="badge-mat">{{ $fi->etudiant?->matricule ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <div class="fw-bold text-uppercase" style="color: #1e293b; font-size: 0.9rem;">
                            {{ $fi->name }} {{ $fi->prenom }}
                        </div>
                    </td>
                    <td class="px-4">
                        <div class="d-flex gap-2 justify-content-end">
                            @if($fi->etudiant)
                                <a href = "{{ route('bulletins.show', $fi->etudiant->id) }}" class="btn-action btn-print" title="Imprimer" target="_blank">
                                  <i class="bi bi-printer"></i>
                                </a>

                                <button class="btn-action btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editEtudiantModal{{ $fi->etudiant->id }}" 
                                        title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('etudiants.destroy', $fi->etudiant->id) }}" method="POST" onsubmit="return confirm('Supprimer cet étudiant ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small italic">Profil incomplet</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @include('etudiants.modal_edit', ['etudiant' => $fi->etudiant])
                @empty
                <tr>
                    <td colspan="3" class="text-center py-5 text-muted">Aucun étudiant trouvé</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
@include('etudiants.modal_create')
@push('scripts')

<script>
function updateFilters() {
    const cycle = document.getElementById('tf-cycle').value;
    const filiere = document.getElementById('tf-filiere').value;
    const specialite = document.getElementById('tf-specialite').value;

    let url = new URL(window.location.href);
    
    // Gestion du Cycle
    if (cycle) {
        // Si le cycle change par rapport à l'URL actuelle, on peut choisir de reset le reste
        if(url.searchParams.get('cycle') !== cycle) {
            url.searchParams.delete('filiere_id');
            url.searchParams.delete('specialite_id');
        }
        url.searchParams.set('cycle', cycle); 
    } else {
        url.searchParams.delete('cycle');
    }

    // Gestion de la Filière
    if (filiere) {
        if(url.searchParams.get('filiere_id') !== filiere) {
            url.searchParams.delete('specialite_id'); // Reset spécialité si on change de filière
        }
        url.searchParams.set('filiere_id', filiere);
    } else {
        url.searchParams.delete('filiere_id');
    }

    // Gestion de la Spécialité
    if (specialite) url.searchParams.set('specialite_id', specialite); 
    else url.searchParams.delete('specialite_id');

    window.location.href = url.toString();
}
</script>

@endpush
@push('styles')

<style>
    /* Card et Ombre */
    .card { 
        border: none; 
        border-radius: 15px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.05); 
        overflow: hidden;
    }

    /* Table Design (Identique aux Matières) */
    .table thead th {
        background-color: #fdfdfd;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        color: #0c0d11;
        border-bottom-width: 1px;
        padding: 1.2rem;
    }
    .table tbody td {
        padding: 1.2rem;
        vertical-align: middle;
        color: #334155;
    }
    .table-hover tbody tr:hover {
        background-color: #f1f5f9;
        transition: background 0.2s ease;
    }

    /* Badge Matricule */
    .badge-mat {
        background: #eef2ff;
        color: #4f46e5;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    /* Boutons d'action minimalistes */
    .btn-action {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
        border: 1px solid #edf2f7;
        background: white;
        text-decoration: none;
    }
    .btn-edit:hover { background: #5f39a5; color: white; border-color: #5f39a5; }
    .btn-delete:hover { background: #dc2626; color: #fee2e2; border-color: #dc2626; }
    .btn-print:hover { background: #f8f9fa; color: #333; }


    /* Style du menu profil / déconnexion */
    .user-profile-dropdown .btn-profile {
        background-color: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 6px 12px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .user-profile-dropdown .btn-profile:hover {
        background-color: #f8f9fa;
        border-color: #d1d5db;
        transform: translateY(-1px);
    }

    .user-profile-dropdown .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 8px;
        margin-top: 10px;
    }

    .dropdown-item {
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #4b5563;
    }

    .dropdown-item:hover {
        background-color: #f3f4f6;
        color: #dc2626; /* Rouge pour la déconnexion */
    }
</style>