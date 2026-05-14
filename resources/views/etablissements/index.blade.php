{{-- resources/views/etablissements/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Établissements')
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Établissements</h5>
        <small class="text-muted">{{ $etablissements->total() }} établissement(s)</small>
    </div>
    <a href="{{ route('etablissements.create') }}" class="btn btn-sm"
       style="background:#1a5c38;color:#fff;font-weight:600;border-radius:7px;">➕ Nouvel établissement</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>Code</th><th>Nom</th><th>Contact</th>
                <th class="text-center">Statut</th><th class="text-center">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($etablissements as $etab)
                <tr>
                    <td><span class="badge-mat">{{ $etab->code }}</span></td>
                    <td class="fw-semibold">{{ $etab->nom }}</td>
                    <td>
                        <div style="font-size:.82rem;">{{ $etab->email ?? '—' }}</div>
                        <small class="text-muted">{{ $etab->telephone ?? '' }}</small>
                    </td>
                    <td class="text-center">
                        <span class="badge" style="{{ $etab->actif ? 'background:#e8f5e9;color:#2e7d32;' : 'background:#fafafa;color:#6b7280;' }} font-size:.72rem;border-radius:5px;padding:.2rem .6rem;font-weight:700;">
                            {{ $etab->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('etablissements.edit', $etab) }}" class="btn btn-sm btn-light border">✏️</a>
                            <form method="POST" action="{{ route('etablissements.destroy', $etab) }}"
                                  onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-muted">Aucun établissement trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($etablissements->hasPages())
    <div class="p-3 border-top">{{ $etablissements->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
