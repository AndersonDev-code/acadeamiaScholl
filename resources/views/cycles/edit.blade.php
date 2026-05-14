{{-- resources/views/cycles/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier Cycle')
@section('content')
<div class="mb-3">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Modifier le Cycle</h5>
</div>
<div class="card p-4" style="max-width:500px;">
    <form method="POST" action="{{ route('cycles.update', $cycle) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Nom <span class="text-danger">*</span></label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $cycle->nom) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $cycle->code) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Établissement <span class="text-danger">*</span></label>
            <select name="etablissement_id" class="form-select" required>
                <option value="">-- Choisir --</option>
                @foreach($etablissements as $etab)
                <option value="{{ $etab->id }}" {{ old('etablissement_id', $cycle->etablissement_id) == $etab->id ? 'selected' : '' }}>
                    {{ $etab->nom }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Durée (années)</label>
            <input type="number" name="duree_annees" class="form-control" value="{{ old('duree_annees', $cycle->duree_annees) }}" min="1" max="10">
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('cycles.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn" style="background:#1a5c38;color:#fff;font-weight:600;">💾 Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
