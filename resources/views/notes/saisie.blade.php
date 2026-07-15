{{-- resources/views/notes/saisie.blade.php --}}
@extends('layouts.app')
@section('title', 'Saisie Notes — ' . $matiere->nom)

@section('content')

@php
    $niveauSelectionne = request('niveau_id', $matiere->niveau_id);
    
    $niveauCible = \App\Models\Niveau::find($niveauSelectionne);
    $numeroNiveau = $niveauCible ? intval($niveauCible->numero) : 0;

    $isNiveau1ou2 = in_array($numeroNiveau, [1, 2]); 
@endphp

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">
            Saisie les Notes De : {{ $matiere->nom }}
        </h5>
        <small class="text-muted">
            Code : <strong>{{ $matiere->code }}</strong> · <br>
            Crédits : {{ $matiere->credits }} ·
            {{ $matiere->niveau->specialite->filiere->nom ?? '' }} — {{ $matiere->niveau->nom ?? '' }}
        </small>
    </div>
    <a href="{{ route('matieres.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<!-- Sélecteur année -->
<div class="card mb-3 p-3 no-print">
    <form method="GET" class="d-flex gap-3 align-items-end flex-wrap">
        <div>
            <label class="form-label fw-semibold" style="font-size:.75rem;">Niveau</label>
            <select name="niveau_id" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach($niveaux as $niveau)
                <option value="{{ $niveau->id }}" {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                 {{ $niveau->numero }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="ms-auto text-muted" style="font-size:.78rem;">
            <strong>Formule :</strong>
            <!-- CC×{{ config('notes.poids.cc') * 100 }}% +
            TPE×{{ config('notes.poids.tpe') * 100 }}% +
            SN×{{ config('notes.poids.sn') * 100 }}% -->

            @if($isNiveau1ou2)
             CC×30% + SN×70%
            @else
             CC×{{ config('notes.poids.cc') * 100 }}% +
             TPE×{{ config('notes.poids.tpe') * 100 }}% +
             SN×{{ config('notes.poids.sn') * 100 }}%
            @endif
        </div>
    </form>
</div>

@if($etudiants->isEmpty())
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Aucun étudiant inscrit dans ce niveau.
</div>
@else
<form method="POST" action="{{ route('notes.storeMasse', $matiere) }}">
    @csrf
    <input type="hidden" name="annee_academique" value="{{ $annee }}">

    <div class="card">
        <div class="card-header bg-white py-2 d-flex align-items-center justify-content-between">
            <span class="fw-semibold" style="font-size:.85rem;">
                {{ $etudiants->count() }} étudiant(s) — Année {{ $annee }}
            </span>
            <button type="submit" class="btn btn-sm"
                    style="background:#1a5c38;color:#fff;font-weight:600;">
                <i class="bi bi-save me-1"></i>Enregistrer
            </button>

            <!-- <a href="{{ route('notes.pv', ['matiere' => $matiere->id, 'niveau_id' => request('niveau_id', $matiere->niveau_id), 'annee' => $annee]) }}"
             target="_blank" 
             class="btn btn-sm btn-outline-primary">
             <i class="bi bi-file-earmark-pdf me-1"></i>Aperçu PV
            </a> -->
 

                           
            <a type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalPV{{ $matiere->id }}">
              📄 Aperçu PV
            </a>

    </div>
</div>

        </div>
        <div class="table-responsive" style="border-left-width: 0px;border-left-style: solid;padding-left: 220px;padding-right: 17px;">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th rowspan="2" style="vertical-align:middle;">Matricule</th>
                        <th rowspan="2" style="vertical-align:middle;">Nom & Prénom</th>
                        <!-- <th colspan="4" class="text-center" style="background:#e8f5ee;color:#1a5c38;border-bottom:1px solid #ddd;">
                            Semestre 1
                        </th>
                        <th colspan="4" class="text-center" style="background:#e3f2fd;color:#1565c0;border-bottom:1px solid #ddd;">
                            Semestre 2
                        </th> -->
                        <th colspan =" {{ $isNiveau1ou2 ? 3 : 4 }}" class="text-center" style="background:#e3f2fd;color:#1565c0;border-bottom:1px solid #ddd;">
                            Semestre 1 
                        </th>
                        <th colspan =" {{ $isNiveau1ou2 ? 3 : 4 }}" class="text-center" style="background:#e3f2fd;color:#1565c0;border-bottom:1px solid #ddd;">
                            Semestre 2 
                        </th>

                        <th rowspan="2" class="text-center" style="vertical-align:middle;">Moy. Ann.</th>
                        <th rowspan="2" class="text-center" style="vertical-align:middle;">Décision</th>
                    </tr>
                    <tr>
                        <th class="text-center" style="background:#f0faf4;">CC</th>
                        <!-- <th class="text-center" style="background:#f0faf4;">TPE</th> -->
                        @if(!$isNiveau1ou2)
                         <th class="text-center" style="background:#f0faf4;">TPE</th>
                        @endif
                        
                        <th class="text-center" style="background:#f0faf4;">SN</th>
                        <th class="text-center" style="background:#f0faf4;">Moy S1</th>
                        <th class="text-center" style="background:#e8f4fd;">CC</th>
                        <!-- <th class="text-center" style="background:#e8f4fd;">TPE</th> -->
                        @if(!$isNiveau1ou2)
                         <th class="text-center" style="background:#e8f4fd;">TPE</th>
                        @endif
                        <th class="text-center" style="background:#e8f4fd;">SN</th>
                        <th class="text-center" style="background:#e8f4fd;">Moy S2</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etudiant)
                    @php $note = $notesExistantes[$etudiant->id] ?? null; @endphp
                    <tr>
                        <td><span class="badge-mat">{{ $etudiant->matricule }}</span></td>
                        <td class="fw-semibold">{{ $etudiant->user->name ?? 'N/A' }}</td>

                        {{-- S1 --}}
                        {{-- @foreach(['s1_cc','s1_tpe','s1_sn'] as $field) --}}
                        @php
                           $champS1 = $isNiveau1ou2 ? ['s1_cc','s1_sn'] : ['s1_cc','s1_tpe','s1_sn'];
                        @endphp

                        @foreach($champS1 as $field)
                        <td style="background:#fafff8;">
                            <input type="number" step="0.01" min="0" max="20"
                                   name="notes[{{ $etudiant->id }}][{{ $field }}]"
                                   class="form-control form-control-sm note-input text-center"
                                   data-id="{{ $etudiant->id }}" data-sem="s1" data-type="{{ str_replace('s1_','',$field) }}"
                                   value="{{ $note?->{$field} }}" placeholder="—"
                                   style="width:70px;">
                        </td>
                        @endforeach
                        <td class="text-center" style="background:#fafff8;">
                            <span class="moy-badge {{ $note ? ($note->s1_moyenne >= 10 ? 'moy-green' : ($note->s1_moyenne >= 8 ? 'moy-orange' : 'moy-red')) : '' }}"
                                  id="moy-s1-{{ $etudiant->id }}"
                                  style="{{ !$note ? 'background:#e5e7eb;color:#6b7280;' : '' }}">
                                {{ $note?->s1_moyenne ? number_format($note->s1_moyenne, 2) : '—' }}
                            </span>
                        </td>

                        {{-- S2 --}}
                        {{-- @foreach(['s2_cc','s2_tpe','s2_sn'] as $field) --}}
                        @php
                            $champS2 = $isNiveau1ou2 ? ['s2_cc','s2_sn'] : ['s2_cc','s2_tpe','s2_sn'];
                        @endphp

                        @foreach($champS2 as $field)
                        <td style="background:#f0f7ff;">
                            <input type="number" step="0.01" min="0" max="20"
                                   name="notes[{{ $etudiant->id }}][{{ $field }}]"
                                   class="form-control form-control-sm note-input text-center"
                                   data-id="{{ $etudiant->id }}" data-sem="s2" data-type="{{ str_replace('s2_','',$field) }}"
                                   value="{{ $note?->{$field} }}" placeholder="—"
                                   style="width:70px;">
                        </td>
                        @endforeach
                        <td class="text-center" style="background:#f0f7ff;">
                            <span class="moy-badge {{ $note ? ($note->s2_moyenne >= 10 ? 'moy-green' : ($note->s2_moyenne >= 8 ? 'moy-orange' : 'moy-red')) : '' }}"
                                  id="moy-s2-{{ $etudiant->id }}"
                                  style="{{ !$note ? 'background:#e5e7eb;color:#6b7280;' : '' }}">
                                {{ $note?->s2_moyenne ? number_format($note->s2_moyenne, 2) : '—' }}
                            </span>
                        </td>

                        {{-- Moyenne annuelle --}}
                        <td class="text-center fw-bold">
                            <span id="moy-ann-{{ $etudiant->id }}"
                                  class="moy-badge {{ $note ? $note->moyenne_couleur : '' }}"
                                  style="{{ !$note ? 'background:#e5e7eb;color:#6b7280;' : '' }}">
                                {{ $note?->moyenne_annuelle ? number_format($note->moyenne_annuelle, 2) : '—' }}
                            </span>
                        </td>

                        {{-- Décision --}}
                        <td class="text-center">
                            <span id="dec-{{ $etudiant->id }}"
                                  class="dec-badge {{ $note ? 'dec-'.$note->decision : '' }}"
                                  style="{{ !$note ? 'background:#f3f4f6;color:#6b7280;' : '' }}">
                                {{ $note?->decision_label ?? '—' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-2 text-end no-print" style="border-left-width: 0px;border-left-style: solid;padding-left: 220px;padding-right: 17px;">
            <a href="{{ route('matieres.index') }}" class="btn btn-sm btn-outline-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-sm"
                    style="background:#1a5c38;color:#fff;font-weight:600;">
                <i class="bi bi-save me-1"></i>Enregistrer toutes les notes
            </button>
        </div>
    </div>
</form>


 <div class="modal fade" id="modalPV{{ $matiere->id }}" tabindex="-1" aria-hidden="true">
               <div class="modal-dialog modal-sm modal-dialog-centered">
                  <div class="modal-content">
                  <div class="modal-header">
                  <h6 class="modal-title">Choisir le Semestre</h6>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('notes.pv', $matiere) }}" method="GET" target="_blank">
                    <div class="modal-body">
                      <input type="hidden" name="annee" value="{{ request('niveau_id', $matiere->niveau_id) }}">
                    <div class="d-grid gap-2">
                        <button type="submit" name="semestre" value="1" class="btn btn-primary">Semestre 1</button>
                        <button type="submit" name="semestre" value="2" class="btn btn-primary">Semestre 2</button>
                    </div>
                   </div>
                </form>
            </div>
@endif
@endsection

@push('scripts')
<script>

const is_niveau1_2 = {{ $isNiveau1ou2 ? 'true': 'false' }};

const POIDS = {
    cc:  {{ config('notes.poids.cc') }},
    tpe: {{ config('notes.poids.tpe') }},
    sn:  {{ config('notes.poids.sn') }},
};
const SEUILS = {
    validation: {{ config('notes.seuils.validation') }},
    ratrapage:  {{ config('notes.seuils.ratrapage') }},
};

// Stockage local des valeurs saisies
const vals = {};

document.querySelectorAll('.note-input').forEach(input => {
    input.addEventListener('input', function () {
        const id  = this.dataset.id;
        const sem = this.dataset.sem;
        const typ = this.dataset.type;

        if (!vals[id]) vals[id] = { s1:{}, s2:{} };
        vals[id][sem][typ] = parseFloat(this.value) || null;

        // Recalc moyS1
        const s1 = vals[id].s1;
        const moyS1 = calcMoy(s1.cc, s1.tpe, s1.sn);
        updateBadge(`moy-s1-${id}`, moyS1);

        // Recalc moyS2
        const s2 = vals[id].s2;
        const moyS2 = calcMoy(s2.cc, s2.tpe, s2.sn);
        updateBadge(`moy-s2-${id}`, moyS2);

        // Recalc annuelle
        let ann = null;
        if (moyS1 !== null && moyS2 !== null) ann = (moyS1 + moyS2) / 2;
        else if (moyS1 !== null) ann = moyS1;
        else if (moyS2 !== null) ann = moyS2;

        updateBadge(`moy-ann-${id}`, ann);

        // Décision
        const decEl = document.getElementById(`dec-${id}`);
        if (ann !== null) {
            let label, cls;
            if (ann >= SEUILS.validation) { label = 'Valider';   cls = 'dec-valider'; }
            else if (ann >= SEUILS.ratrapage) { label = 'Ratrapage'; cls = 'dec-ratrapage'; }
            else { label = 'Échoué'; cls = 'dec-echoue'; }
            decEl.textContent = label;
            decEl.className = `dec-badge ${cls}`;
        } else {
            decEl.textContent = '—';
            decEl.className = 'dec-badge';
            decEl.style.background = '#f3f4f6';
            decEl.style.color = '#6b7280';
        }
    });
});

function calcMoy(cc, tpe, sn) {
    if (sn === null) return null;

    // let total = sn * POIDS.sn;
    // let poids = POIDS.sn;
    // if (cc  !== null) { total += cc  * POIDS.cc;  poids += POIDS.cc; }
    // if (tpe !== null) { total += tpe * POIDS.tpe; poids += POIDS.tpe; }
    // return Math.round((total / poids) * 100) / 100;

    let tota=0 ;
    let poids = 0;

    if (is_niveau1_2) {
      
        if (cc !== null) {
            total = (cc * 0.3) + (sn * 0.7);
        } else {
            total = sn; 
        }
        return Math.round(total * 100) / 100;
    } else {
        
        total = sn * POIDS.sn;
        poids = POIDS.sn;
        if (cc !== null) { total += cc * POIDS.cc; poids += POIDS.cc; }
        if (tpe !== null) { total += tpe * POIDS.tpe; poids += POIDS.tpe; }
        return Math.round((total / poids) * 100) / 100;
    }
}

function updateBadge(id, val) {
    const el = document.getElementById(id);
    if (!el) return;
    if (val !== null) {
        el.textContent = val.toFixed(2);
        el.className = 'moy-badge ' + (val >= 10 ? 'moy-green' : val >= 8 ? 'moy-orange' : 'moy-red');
        el.style = '';
    } else {
        el.textContent = '—';
        el.className = 'moy-badge';
        el.style.background = '#e5e7eb';
        el.style.color = '#6b7280';
    }
}
</script>
@endpush
