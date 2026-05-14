{{-- resources/views/bulletins/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Relevé de Notes — ' . $etudiant->user->name)

@section('content')
@section('content')
<div class="bulletin-container">
    <div class="no-print action-bar mb-4 p-3 d-flex justify-content-end">
        <button onclick="window.print()" class="btn-print-action">
            <i class="bi bi-printer-fill"></i> Imprimer le Relevé
        </button>
    </div>

    <div class="releve-paper">
        <div class="official-header d-flex justify-content-between align-items-start mb-4">
            <div class="text-center left-side">
                <p class="m-0 fw-bold">RÉPUBLIQUE DU CAMEROUN</p>
                <p class="m-0 small">Paix – Travail – Patrie</p>
                <div class="divider-small"></div>
                <p class="m-0 x-small">MINISTÈRE DE L'ENSEIGNEMENT SUPÉRIEUR</p>
            </div>
            
            <div class="text-center center-side">
                <img src="{{ asset('images/logo_ecole.png') }}" class="school-logo-print" alt="Logo">
            </div>

            <div class="text-center right-side">
                <p class="m-0 fw-bold">REPUBLIC OF CAMEROON</p>
                <p class="m-0 small">Peace – Work – Fatherland</p>
                <div class="divider-small"></div>
                <p class="m-0 x-small">MINISTRY OF HIGHER EDUCATION</p>
            </div>
        </div>

        <h2 class="document-title text-center my-4">RELEVÉ DE NOTES ET RÉSULTATS</h2>

        <div class="student-info-grid mb-4">
            <div class="info-block">
                <span class="label text-uppercase">Nom de l'Étudiant</span>
                <span class="value">{{ $etudiant->user->name }} {{ $etudiant->user->prenom }}</span>
            </div>
            <div class="info-block">
                <span class="label text-uppercase">Matricule</span>
                <span class="value">{{ $etudiant->matricule }}</span>
            </div>
            <div class="info-block">
                <span class="label text-uppercase">Niveau / Cycle</span>
                <span class="value">
                    {{ $etudiant->niveau?->numero ?? 'N/A' }} - 
                    {{ is_object($etudiant->niveau?->specialite?->filiere?->cycle) ? $etudiant->niveau->specialite->filiere->cycle->nom : ($etudiant->niveau?->specialite?->filiere?->cycle ?? 'N/A') }}
                </span>
            </div>
            <div class="info-block">
                <span class="label text-uppercase">Spécialité</span>
                <span class="value">{{ $etudiant->niveau?->specialite?->nom ?? 'N/A' }}</span>
            </div>
            <div class="info-block">
                <span class="label text-uppercase">Année Académique</span>
                <span class="value">{{ $annee }}</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="table-releve">
                <thead>
                    <tr class="header-group">
                        <th colspan="2"></th>
                        <th colspan="4" class="text-center border-start">SEMESTRE 1</th>
                        <th colspan="4" class="text-center border-start">SEMESTRE 2</th>
                        <th colspan="2" class="border-start"></th>
                    </tr>
                    <tr class="header-main">
                        <th>Code</th>
                        <th>Matières</th>
                        <th class="text-center border-start">CC</th>
                        <th class="text-center">TPE</th>
                        <th class="text-center">SN</th>
                        <th class="text-center fw-bold">MOY</th>
                        <th class="text-center border-start">CC</th>
                        <th class="text-center">TPE</th>
                        <th class="text-center">SN</th>
                        <th class="text-center fw-bold">MOY</th>
                        <th class="text-center border-start">Crédits</th>
                        <th class="text-center">Décision</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bulletin['notes'] as $note)
                    <tr>
                        <td class="text-code">{{ $note->matiere->code }}</td>
                        <td class="fw-medium">{{ $note->matiere->nom }}</td>
                        
                        <td class="text-center border-start">{{ $note->s1_cc ?? '—' }}</td>
                        <td class="text-center">{{ $note->s1_tpe ?? '—' }}</td>
                        <td class="text-center">{{ $note->s1_sn ?? '—' }}</td>
                        <td class="text-center fw-bold bg-light-cell">
                            {{ $note->s1_moyenne ? number_format($note->s1_moyenne, 2) : '—' }}
                        </td>

                        <td class="text-center border-start">{{ $note->s2_cc ?? '—' }}</td>
                        <td class="text-center">{{ $note->s2_tpe ?? '—' }}</td>
                        <td class="text-center">{{ $note->s2_sn ?? '—' }}</td>
                        <td class="text-center fw-bold bg-light-cell">
                            {{ $note->s2_moyenne ? number_format($note->s2_moyenne, 2) : '—' }}
                        </td>

                        <td class="text-center border-start fw-bold">{{ $note->credits_obtenus }}</td>
                        <td class="text-center">
                            <span class="decision-text {{ $note->credits_obtenus > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $note->decision_label }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-section mt-5">
            <div class="summary-card">
                <div class="summary-item">
                    <span class="s-label text-uppercase">Moyenne Générale</span>
                    <span class="s-value">{{ number_format($bulletin['moyenne_generale'], 2) }}/20</span>
                </div>
                <div class="summary-item">
                    <span class="s-label text-uppercase">Total Crédits</span>
                    <span class="s-value">{{ $bulletin['credits_obtenus'] }} / {{ $bulletin['total_credits'] }}</span>
                </div>
                <div class="summary-item">
                    <span class="s-label text-uppercase">Mention Obtenue</span>
                    <span class="s-value highlight">{{ $bulletin['mention']['label'] }}</span>
                </div>
            </div>
        </div>

        <div class="signature-section d-flex justify-content-between mt-5">
            <div class="text-center">
                <p class="small mb-5">L'Étudiant</p>
                <div class="signature-line"></div>
            </div>
            <div class="text-center">
                <p class="small mb-0">Fait à ..................., le ..../..../2026</p>
                <p class="small fw-bold mb-5">Le Directeur Académique</p>
                <div class="signature-line"></div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')


<style>
:root {
    --primary-color: #1a5c38; /* Ton vert foncé */
    --accent-color: #f3fcf6;
    --text-dark: #2c3e50;
    --border-light: #e0e6ed;
}

/* Design de la page de fond */
.bulletin-container {
    background: #f8fafc;
    padding: 30px;
    min-height: 100vh;
}

/* Le papier A4 */
.releve-paper {
    background: white;
    max-width: 900px;
    margin: 0 auto;
    padding: 60px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    border-radius: 4px;
    position: relative;
    overflow: hidden;
}

/* Filigrane discret en fond */
.releve-paper::before {
    content: "OFFICIEL";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-45deg);
    font-size: 8rem;
    font-weight: 900;
    color: rgba(0,0,0,0.02);
    z-index: 0;
    pointer-events: none;
}

/* En-tête */
.x-small { font-size: 0.6rem; }
.divider-small { width: 40px; height: 1px; background: #000; margin: 3px auto; }
.school-logo-print { height: 70px; object-fit: contain; }
.document-title {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--primary-color);
    border-bottom: 2px solid var(--primary-color);
    display: inline-block;
    width: 100%;
    padding-bottom: 10px;
}

/* Grille d'infos étudiant */
.student-info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    background: var(--accent-color);
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #d1e7dd;
}
.info-block .label { display: block; font-size: 0.65rem; color: #666; font-weight: 700; }
.info-block .value { font-size: 0.9rem; font-weight: 700; color: var(--text-dark); }

/* Tableau Premium */
.table-releve { width: 100%; border-collapse: collapse; margin-top: 20px; }
.table-releve th {
    background: var(--primary-color);
    color: white;
    padding: 12px;
    font-size: 0.75rem;
    text-transform: uppercase;
}
.table-releve td { padding: 12px; border-bottom: 1px solid var(--border-light); font-size: 0.85rem; }
.text-code { font-family: 'Courier New', monospace; font-weight: bold; color: #e83e8c; }

/* Résumé final */
.summary-card {
    display: flex;
    justify-content: space-around;
    border: 2px solid var(--primary-color);
    padding: 20px;
    border-radius: 12px;
}
.summary-item { text-align: center; }
.s-label { font-size: 0.65rem; font-weight: 800; display: block; }
.s-value { font-size: 1.4rem; font-weight: 900; color: var(--primary-color); }
.s-value.highlight { color: #d9534f; }

/* Signature */
.signature-line { width: 150px; border-bottom: 1px solid #000; margin: 0 auto; height: 40px; }

/* Bouton print stylé */
.btn-print-action {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 600;
    transition: 0.3s;
}
.btn-print-action:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(26, 92, 56, 0.3); }

/* IMPRESSION */
@media print {
    .no-print { display: none !important; }
    .releve-paper { box-shadow: none; border: none; padding: 0; width: 100%; max-width: 100%; }
    .bulletin-container { background: white; padding: 0; }
    body { background: white; }
    @page { margin: 1.5cm; }
}
</style>
@endpush
