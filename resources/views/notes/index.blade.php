{{-- resources/views/notes/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Saisie des Notes')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Saisie des Notes</h5>
        <small class="text-muted">Choisissez une matière pour saisir les notes</small>
    </div>
</div>

{{-- Filtre niveau --}}
<form method="GET" class="mb-3">
    <div class="d-flex gap-2 align-items-end flex-wrap">
        <div>
            <label class="form-label fw-semibold mb-1" style="font-size:.75rem;">Niveau</label>
            <select name="niveau_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width:200px;">
                <option value="">Tous les niveaux</option>
                @foreach($niveaux as $niveau)
                <option value="{{ $niveau->id }}" {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                    {{ $niveau->specialite->nom ?? '' }} — {{ $niveau->nom }}
                </option>
                @endforeach
            </select>
        </div>
        @if(request('niveau_id'))
        <a href="{{ route('notes.index') }}" class="btn btn-sm btn-outline-secondary">
            ✕ Effacer filtre
        </a>
        @endif
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Matière</th>
                    <th>Niveau / Spécialité</th>
                    <th class="text-center">Coeff.</th>
                    <th class="text-center">Crédits</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matieres as $matiere)
                <tr>
                    <td><span class="badge-mat">{{ $matiere->code }}</span></td>
                    <td class="fw-semibold">{{ $matiere->nom }}</td>
                    <td>
                        <div style="font-size:.82rem;">{{ $matiere->niveau->specialite->filiere->nom ?? '' }}</div>
                        <small class="text-muted">{{ $matiere->niveau->nom ?? '' }} — {{ $matiere->niveau->specialite->nom ?? '' }}</small>
                    </td>
                    <td class="text-center">{{ $matiere->coefficient }}</td>
                    <td class="text-center">{{ $matiere->credits }}</td>
                    <td class="text-center">
                        <a href="{{ route('notes.saisie', $matiere) }}"
                           class="btn btn-sm"
                           style="background:#1a5c38;color:#fff;font-weight:600;font-size:.75rem;border-radius:6px;">
                            ✏️ Saisir Notes
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <div style="font-size:2rem;">📭</div>
                        <div class="mt-2">Aucune matière trouvée</div>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('matieres.create') }}" class="btn btn-sm btn-outline-success mt-2">
                            + Créer une matière
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($matieres->hasPages())
    <div class="p-3 border-top">
        {{ $matieres->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
