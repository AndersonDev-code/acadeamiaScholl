{{-- resources/views/etudiants/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Fiche Étudiant')
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Fiche Étudiant</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('bulletins.show', $etudiant) }}" class="btn btn-sm"
           style="background:#1a5c38;color:#fff;font-weight:600;">📄 Relevé de notes</a>
        <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-sm btn-outline-secondary">✏️ Modifier</a>
        <a href="{{ route('etudiants.index') }}" class="btn btn-sm btn-outline-secondary">← Retour</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-center mb-3">
                <div style="width:64px;height:64px;background:#1a5c38;border-radius:14px;
                            display:flex;align-items:center;justify-content:center;
                            color:#fff;font-weight:700;font-size:1.4rem;margin:0 auto 1rem;">
                    {{ $etudiant->user->initiales ?? '??' }}
                </div>
                <div class="fw-bold" style="font-family:'Syne',sans-serif;">{{ $etudiant->user->name }}</div>
                <div class="text-muted" style="font-size:.8rem;">{{ $etudiant->user->email }}</div>
            </div>
            <hr>
            <div class="d-flex flex-column gap-2" style="font-size:.82rem;">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Matricule</span>
                    <span class="badge-mat">{{ $etudiant->matricule }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Sexe</span>
                    <span class="fw-semibold">{{ $etudiant->sexe == 'M' ? 'Masculin' : ($etudiant->sexe == 'F' ? 'Féminin' : '—') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Date de naissance</span>
                    <span class="fw-semibold">{{ $etudiant->date_naissance?->format('d/m/Y') ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Lieu de naissance</span>
                    <span class="fw-semibold">{{ $etudiant->lieu_naissance ?? '—' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-3 mb-3">
            <h6 class="fw-bold mb-3 text-muted" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.07em;">
                Parcours académique
            </h6>
            <div class="row g-2" style="font-size:.82rem;">
                <div class="col-6">
                    <div class="text-muted">Établissement</div>
                    <div class="fw-semibold">{{ $etudiant->niveau?->specialite?->filiere?->cycle?->etablissement?->nom ?? '—' }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Cycle</div>
                    <div class="fw-semibold">{{ $etudiant->niveau?->specialite?->filiere?->cycle?->nom ?? '—' }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Filière</div>
                    <div class="fw-semibold">{{ $etudiant->niveau?->specialite?->filiere?->nom ?? '—' }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Spécialité</div>
                    <div class="fw-semibold">{{ $etudiant->niveau?->specialite?->nom ?? '—' }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Niveau</div>
                    <div class="fw-semibold">{{ $etudiant->niveau?->nom ?? '—' }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Année académique</div>
                    <div class="fw-semibold">{{ $etudiant->annee_academique }}</div>
                </div>
            </div>
        </div>

        <div class="card p-3">
            <h6 class="fw-bold mb-3 text-muted" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.07em;">
                Dernières notes
            </h6>
            @if($etudiant->notes->isEmpty())
            <p class="text-muted" style="font-size:.82rem;">Aucune note enregistrée.</p>
            @else
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr>
                        <th>Matière</th>
                        <th class="text-center">Moy. S1</th>
                        <th class="text-center">Moy. S2</th>
                        <th class="text-center">Moyenne Ann.</th>
                        <th class="text-center">Décision</th>
                    </tr></thead>
                    <tbody>
                        @foreach($etudiant->notes->take(10) as $note)
                        <tr>
                            <td style="font-size:.8rem;">{{ $note->matiere->nom ?? '—' }}</td>
                            <td class="text-center">
                                @if($note->s1_moyenne !== null)
                                <span class="moy-badge {{ $note->s1_moyenne >= 10 ? 'moy-green' : ($note->s1_moyenne >= 8 ? 'moy-orange' : 'moy-red') }}" style="font-size:.72rem;min-width:45px;">
                                    {{ number_format($note->s1_moyenne, 2) }}
                                </span>
                                @else <span class="text-muted">—</span> @endif
                            </td>
                            <td class="text-center">
                                @if($note->s2_moyenne !== null)
                                <span class="moy-badge {{ $note->s2_moyenne >= 10 ? 'moy-green' : ($note->s2_moyenne >= 8 ? 'moy-orange' : 'moy-red') }}" style="font-size:.72rem;min-width:45px;">
                                    {{ number_format($note->s2_moyenne, 2) }}
                                </span>
                                @else <span class="text-muted">—</span> @endif
                            </td>
                            <td class="text-center fw-bold">
                                @if($note->moyenne_annuelle !== null)
                                <span class="moy-badge {{ $note->moyenne_annuelle >= 10 ? 'moy-green' : ($note->moyenne_annuelle >= 8 ? 'moy-orange' : 'moy-red') }}" style="font-size:.72rem;min-width:45px;">
                                    {{ number_format($note->moyenne_annuelle, 2) }}
                                </span>
                                @else <span class="text-muted">—</span> @endif
                            </td>
                            <td class="text-center">
                                @if($note->decision)
                                <span class="dec-badge dec-{{ $note->decision }}" style="font-size:.7rem;">
                                    {{ $note->decision_label }}
                                </span>
                                @else <span class="text-muted">—</span> @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
