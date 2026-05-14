{{-- resources/views/filieres/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier Filière')
@section('content')
<div class="mb-3">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Modifier la Filière</h5>
</div>
<div class="card p-4" style="max-width:550px;">
    <form method="POST" action="{{ route('filieres.update', $filiere) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Nom <span class="text-danger">*</span></label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $filiere->nom) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $filiere->code) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Cycle <span class="text-danger">*</span></label>
            <select name="cycle_id" class="form-select" required>
                <option value="">-- Choisir --</option>
                @foreach($cycles as $cycle)
                <option value="{{ $cycle->id }}" {{ old('cycle_id', $filiere->cycle_id) == $cycle->id ? 'selected' : '' }}>
                    {{ $cycle->etablissement->nom ?? '' }} — {{ $cycle->nom }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('filieres.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn" style="background:#1a5c38;color:#fff;font-weight:600;">💾 Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
