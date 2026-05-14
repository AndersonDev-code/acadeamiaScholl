{{-- resources/views/dashboard/etudiant.blade.php --}}
@extends('layouts.app')
@section('title', 'Mon espace étudiant')

@section('content')
<div class="mb-4">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Mon Espace</h5>
    <small class="text-muted">Bienvenue, {{ auth()->user()->name }} 👋</small>
</div>

@if($etudiant)
<!-- Info étudiant -->
<div class="card p-3 mb-4">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div style="width:48px;height:48px;background:#1a5c38;border-radius:10px;
                    display:flex;align-items:center;justify-content:center;
                    color:#fff;font-weight:700;font-size:1.1rem;">
            {{ auth()->user()->initiales }}
        </div>
        <div>
            <div class="fw-bold" style="font-family:'Syne',sans-serif;">{{ $etudiant->user->name }}</div>
            <div class="text-muted" style="font-size:.8rem;">
                Matricule : <strong>{{ $etudiant->matricule }}</strong>
            </div>
        </div>
        <div class="d-flex gap-4 ms-auto flex-wrap">
            <div class="text-center">
                <div class="text-muted" style="font-size:.65rem;font-weight:700;text-transform:uppercase;">Spécialité</div>
                <div style="font-size:.85rem;font-weight:700;">{{ $etudiant->niveau?->specialite?->nom ?? 'N/A' }}</div>
            </div>
            <div class="text-center">
                <div class="text-muted" style="font-size:.65rem;font-weight:700;text-transform:uppercase;">Niveau</div>
                <div style="font-size:.85rem;font-weight:700;">{{ $etudiant->niveau?->numero ?? 'N/A' }}</div>
            </div>
            <div class="text-center">
                <div class="text-muted" style="font-size:.65rem;font-weight:700;text-transform:uppercase;">Année</div>
                <div style="font-size:.85rem;font-weight:700;">{{ $annee }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Résumé bulletin -->
@if(!empty($bulletin) && $bulletin['notes']->isNotEmpty())
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card p-3" style="background:#e8f5ee;border-color:#a5d6a7;">
            <div class="text-muted" style="font-size:.65rem;font-weight:700;text-transform:uppercase;">Moyenne Générale</div>
            <div style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:#1a5c38;">
                {{ number_format($bulletin['moyenne_generale'], 2) }}/20
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card p-3" style="background:#e3f2fd;border-color:#90caf9;">
            <div class="text-muted" style="font-size:.65rem;font-weight:700;text-transform:uppercase;">Crédits Obtenus</div>
            <div style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:#1565c0;">
                {{ $bulletin['credits_obtenus'] }}/{{ $bulletin['total_credits'] }}
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card p-3" style="background:#f3e5f5;border-color:#ce93d8;">
            <div class="text-muted" style="font-size:.65rem;font-weight:700;text-transform:uppercase;">Mention</div>
            <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800;
                        color:{{ $bulletin['mention']['color'] ?? '#6a1b9a' }};">
                {{ $bulletin['mention']['label'] ?? 'N/A' }}
            </div>
        </div>
    </div>
</div>
@endif

<a href="{{ route('bulletins.show', $etudiant) }}"
   class="btn"
   style="background:#1a5c38;color:#fff;font-weight:600;border-radius:8px;">
    📄 Voir mon relevé de notes complet
</a>

@else
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Votre profil étudiant n'est pas encore configuré. Contactez l'administrateur.
</div>
@endif
@endsection
