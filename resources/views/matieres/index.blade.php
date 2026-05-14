{{-- resources/views/matieres/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Matières')
@section('content')

<!-- <style>
    .custom-input .input-group-text {
        border-radius: 10px 0 0 10px;
        border-color: #e0e0e0;
        background-color: #ffffff;
        color: #9e9e9e;
    }
    .custom-input .form-control {
        border-radius: 0 10px 10px 0 ;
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
    .modal-content { border-radius: 20p; }
    .section-line { width: 4px; height: 16px; background: #1a5c38; border-radius: 10px; }
</style>


<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Liste des Matières</h5>
        <small class="text-muted">{{ $matieres->total() }} matière(s)</small>
    </div>
       <button class="btn text-white px-3" style="background:#1a5c38; font-weight:600; border-radius:8px;" 
            data-bs-toggle="modal" data-bs-target="#createMatiereModal">
            <i class="bi bi-add me-2"></i> ➕Nouvelle matière
        </button>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>Code</th>
                <th>Nom</th>
                <th class="text-center">Crédits</th>
                <th class="text-center">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($matieres as $matiere)
                <tr>
                    <td><span class="badge-mat">{{ $matiere->code }}</span></td>
                    <td class="fw-semibold">{{ $matiere->nom }}</td>
                    <td class="text-center">{{ $matiere->credits }}</td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('notes.saisie', $matiere) }}" class="btn btn-sm btn-light border" title="Saisir notes">✏️</a>
                            <a href="{{ route('matieres.edit', $matiere) }}" class="btn btn-sm btn-light border">✏️</a>
                            <form method="POST" action="{{ route('matieres.destroy', $matiere) }}"
                                  onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucune matière trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($matieres->hasPages())
    <div class="p-3 border-top">{{ $matieres->withQueryString()->links() }}</div>
    @endif
</div> -->



<style>
    /* Global & Typography */
    body { background-color: #f8f9fa; }
    .card { 
        border: none; 
        border-radius: 15px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.05); 
        overflow: hidden;
    }

    /* Table Design */
    .table thead th {
        background-color: #fdfdfd;
        text-transform: uppercase;
        font-size: 0.85rem;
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

    /* Custom Elements */
    .badge-mat {
        background: #eef2ff;
        color: #1a5c38;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
    }
    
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
    }
    .btn-edit:hover { background: #5f39a5; color: white; border-color: #5f39a5; }
    .btn-delete:hover { background: #dc2626; color: #fee2e2; border-color: #dc2626; }

    .btn-primary-custom {
        background: #1a5c38;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        box-shadow: 0 4px 12px rgba(26, 92, 56, 0.2);
        transition: transform 0.2s;
    }
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        background: #14462b;
        color: white;
    }
</style>


<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h4 class="fw-bold mb-1" style="font-family:'Syne',sans-serif; color: #1e293b;">Liste des Matières</h4>
        <span class="badge bg-light text-dark border fw-medium" style="border-radius: 6px;">
            <i class="bi bi-collection me-1"></i> {{ $matieres->total() }} total
        </span>
    </div>
    <button class="btn btn-primary-custom text-white fw-bold" data-bs-toggle="modal" data-bs-target="#createMatiereModal">
        <i class="bi bi-plus-lg me-2"></i> Nouvelle matière
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Intitulé de la Matière</th>
                    <th class="text-center">Crédits</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matieres as $matiere)
                <tr>
                    <td><span class="badge-mat">{{ $matiere->code }}</span></td>
                    <td>
                        <div class="fw-bold" style="color: #1e293b;">{{ $matiere->nom }}</div>
                    </td>
                    <td class="text-center">
                        <span class="fw-bold text-dark">{{ $matiere->credits }}</span>
                    </td>
                    <td class="px-4">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('notes.saisie', $matiere) }}"
                              class="btn btn-sm" 
                              style="background:#1a5c38;color:#fff;font-weight:600;font-size:.75rem;border-radius:6px;">
                              ✏️ Saisir Notes
                            </a>
                            <a href="#" class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#ModifierModal" title="Modifier">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form method="POST" action="{{ route('matieres.destroy', $matiere) }}" onsubmit="return confirm('Supprimer cette matière ?')">
                                @csrf @method('DELETE')
                                <button class="btn-action btn-delete" title="Supprimer">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="50" class="opacity-25 mb-3" alt="">
                        <p class="text-muted">Aucune matière enregistrée pour le moment.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($matieres->hasPages())
    <div class="p-4 bg-light border-top">
        {{ $matieres->withQueryString()->links() }}
    </div>
    @endif
</div>


<div class="modal fade" id="createMatiereModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header border-0 pb-0 justify-content-center position-relative pt-4">
                <h5 class="modal-title fw-bold" style="color: #1a5c38; font-family: 'Syne', sans-serif;">
                    <i class="bi bi-person-plus-fill me-2"></i> Nouvelle Matiere
                </h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-1" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('matieres.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 pt-4">

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="text" name="nom" class="form-control" placeholder="Entrez le nom" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Code de la matiere</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="code" class="form-control" placeholder="Entrez le code" required>
                            </div>
                        </div>
                         <div class="col-md-6">
                            <label class="form-label small fw-bold">Credit</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="number" name="credits" class="form-control" placeholder="Entrez le credit" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Specialite</label>
                            <select name="niveau_id" class="form-select custom-select" required>
                                <option value="">Choisir la specialite</option>
                                @foreach($specialites as $specialite)
                                    <option value="{{ $specialite->id }}">
                                        {{ $specialite->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Semestre</label>
                            <div class="input-group custom-input">
                             <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                <select name="semestre" class="form-select" required>
                                 <option value="">Choisir le semestre</option>
                                 <option value="S1">Semestre 1 (S1)</option>
                                 <option value="S2">Semestre 2 (S2)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer border-0 justify-content-center gap-3 pb-5 pt-4">
                    <button type="button" class="btn px-5 py-2 fw-bold border" data-bs-dismiss="modal" style="border-radius: 12px;">Annuler</button>
                    <button type="submit" class="btn px-5 py-2 fw-bold text-white shadow-sm" style="border-radius: 12px; background: #1a5c38;">
                        <i class="bi bi-check2-circle me-2"></i> Enregistre
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('matieres.edit')
@endsection
