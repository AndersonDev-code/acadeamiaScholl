{{-- resources/views/dashboard/enseignant.blade.php --}}
@extends('layouts.app')
@section('title', 'Tableau de bord — Enseignant')

@section('content')
<div class="mb-4">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Tableau de bord</h5>
    <small class="text-muted">Bienvenue, {{ auth()->user()->name }} 👋</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e8f5ee;font-size:1.3rem;">📚</div>
                <div>
                    <div class="fw-bold fs-4">{{ $matieres->count() }}</div>
                    <div class="text-muted" style="font-size:.78rem;">Mes matières</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e3f2fd;font-size:1.3rem;">✏️</div>
                <div>
                    <div class="fw-bold fs-4">{{ $notes_count }}</div>
                    <div class="text-muted" style="font-size:.78rem;">Notes saisies</div>
                </div>
            </div>
        </div>
    </div>
</div>

<h6 class="fw-bold mb-3 text-muted" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.07em;">
    Mes matières
</h6>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Matière</th>
                    <th>Niveau / Spécialité</th>
                    <th>Coeff.</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matieres as $matiere)
                <tr>
                    <td><span class="badge-mat">{{ $matiere->code }}</span></td>
                    <td class="fw-semibold">{{ $matiere->nom }}</td>
                    <td class="text-muted" style="font-size:.8rem;">
                        {{ $matiere->niveau->nom ?? '' }} —
                        {{ $matiere->niveau->specialite->nom ?? '' }}
                    </td>
                    <td>{{ $matiere->coefficient }}</td>
                    <td class="text-center">
                        <a href="{{ route('notes.saisie', $matiere) }}"
                           class="btn btn-sm"
                           style="background:#1a5c38;color:#fff;font-weight:600;font-size:.75rem;">
                            ✏️ Saisir Notes
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Aucune matière assignée</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
