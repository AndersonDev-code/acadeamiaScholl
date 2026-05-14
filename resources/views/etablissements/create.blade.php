{{-- resources/views/etablissements/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Nouvel Établissement')
@section('content')
<div class="mb-3">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Nouvel Établissement</h5>
</div>
<div class="card p-4" style="max-width:550px;">
    <form method="POST" action="{{ route('etablissements.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required placeholder="ex: ISPCB">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="ex: ISPCB">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Adresse</label>
                <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}" placeholder="ex: Kinshasa, Congo">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:.82rem;">Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="actif" value="1"
                           id="actif" {{ old('actif', true) ? 'checked' : '' }}
                           style="accent-color:#1a5c38;">
                    <label class="form-check-label fw-semibold" for="actif" style="font-size:.82rem;">
                        Établissement actif
                    </label>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('etablissements.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn" style="background:#1a5c38;color:#fff;font-weight:600;">💾 Enregistrer</button>
        </div>
    </form>
</div>
@endsection
