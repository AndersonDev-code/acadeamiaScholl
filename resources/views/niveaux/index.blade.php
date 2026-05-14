{{-- resources/views/cycles/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Cycles')
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Liste des Cycles</h5>
        <small class="text-muted">{{ $cycles->total() }} cycle(s)</small>
    </div>
    <a href="{{ route('cycles.create') }}" class="btn btn-sm"
       style="background:#1a5c38;color:#fff;font-weight:600;border-radius:7px;">➕ Nouveau cycle</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>Code</th><th>Nom</th><th>Établissement</th>
                <th class="text-center">Durée</th><th class="text-center">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($cycles as $cycle)
                <tr>
                    <td><span class="badge-mat">{{ $cycle->code }}</span></td>
                    <td class="fw-semibold">{{ $cycle->nom }}</td>
                    <td>{{ $cycle->etablissement->nom ?? '—' }}</td>
                    <td class="text-center">{{ $cycle->duree_annees }} an(s)</td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('cycles.edit', $cycle) }}" class="btn btn-sm btn-light border">✏️</a>
                            <form method="POST" action="{{ route('cycles.destroy', $cycle) }}"
                                  onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-muted">Aucun cycle trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($cycles->hasPages())
    <div class="p-3 border-top">{{ $cycles->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
