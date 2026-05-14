{{-- resources/views/specialites/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Spécialités')
@section('content')
<style>
    /* Global & Typography */
    .card-custom { 
        border: none; 
        border-radius: 15px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.05); 
        overflow: hidden;
        background: white;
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
    .badge-spec {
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
        text-decoration: none;
        color: #334155;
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
        color: white;
        font-weight: bold;
    }
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        background: #14462b;
        color: white;
    }
</style>

<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h4 class="fw-bold mb-1" style="font-family:'Syne',sans-serif; color: #1e293b;">Liste des Spécialités</h4>
        <span class="badge bg-light text-dark border fw-medium" style="border-radius: 6px;">
            <i class="bi bi-layers me-1"></i> {{ $specialites->total() }} total
        </span>
    </div>
    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createSpecialiteModal">
        <i class="bi bi-plus-lg me-2"></i> Nouvelle spécialité
    </button>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 15%;">Code</th>
                    <th style="width: 30%;">Nom de la Spécialité</th>
                    <th style="width: 30%;">Filières </th>
                    <th class="text-end px-4" style="width: 15%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specialites as $specialite)
                <tr>
                    <td><span class="badge-spec">{{ $specialite->code }}</span></td>
                    <td>
                        <div class="fw-bold" style="color: #1e293b;">{{ $specialite->nom }}</div>
                    </td>
                    <td>
                        <div class="text-dark fw-medium" style="font-size: 0.9rem;">{{ $specialite->filiere->nom ?? 'N/A' }}</div>
                    </td>
                    <td class="px-4">
                        <div class="d-flex gap-2 justify-content-end">
                            
                            <a href="#" class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#ModifierSpecialiteModal" title="Modifier">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form method="POST" action="{{ route('specialites.destroy', $specialite) }}" onsubmit="return confirm('Supprimer cette spécialité ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="50" class="opacity-25 mb-3" alt="">
                        <p class="text-muted">Aucune spécialité enregistrée pour le moment.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($specialites->hasPages())
    <div class="p-4 bg-light border-top">
        {{ $specialites->withQueryString()->links() }}
    </div>
    @endif
</div>

@include('specialites.create')
@include('specialites.edit')
@endsection