{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Academia Gestion')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-med:   #2d8653;
            --green-light: #e8f5ee;
            --sidebar-w:   200px;
            --green-dark:  #1a5c38;
            --green-main:  #206b42;
            --topbar-h:    75px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #f0f2f5; color: #1a1a2e; margin: 0; }

        /* ── Topbar ── */
#topbar {
    height: var(--topbar-h);
    background: #e0e0e0; /* Couleur grise comme sur l'image */
    border-bottom: 1px solid #ccc;
    display: flex;
    align-items: center;
    padding: 0 0.9rem;
    gap: 2rem;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-family: 'Syne', sans-serif;
    font-size: .7rem;
    font-weight: 800;
    min-width: 200px;
}

.topbar-filters {
    display: flex;
    gap: 1.5rem;
    flex: 1;
    align-items: center;
}

/* Conteneur Label + Select */
.tf-group {
    display: flex;
    flex-direction: column; /* Met le label au dessus du select */
    gap: 4px;
    flex: 1; /* Pour que les 4 prennent la même largeur */
}

.tf-label {
    font-size: 0.75rem;
    font-weight: 700;
    color: #333;
    margin-left: 2px;
}

.tf-select {
    width: 100%;
    padding: 6px 12px;
    font-size: 0.85rem;
    border-radius: 8px;
    border: 1px solid #aaa;
    background-color: #f8f9fa;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
    cursor: pointer;
    outline: none;
}

.tf-select:focus {
    border-color: var(--green-main);
}
        .topbar-right { display: flex; align-items: center; gap: .6rem; margin-left: auto; }
        .search-wrap {
            display: flex; align-items: center;
            border: 1.5px solid #dde3e7; border-radius: 7px;
            background: #fff; overflow: hidden;
        }
        .search-wrap input {
            border: none; outline: none; padding: .35rem .7rem;
            font-family: 'DM Sans', sans-serif; font-size: .8rem;
            width: 170px; background: transparent;
        }
        .search-btn { background: none; border: none; padding: .35rem .55rem; color: #6b7280; cursor: pointer; }
        .user-pill {
            display: flex; align-items: center; gap: .45rem;
            border: 1.5px solid #dde3e7; border-radius: 7px;
            padding: .28rem .7rem .28rem .45rem;
            font-size: .78rem; font-weight: 600; cursor: pointer;
            background: #fff; white-space: nowrap;
        }
        .user-avatar-sm {
            width: 26px; height: 26px; border-radius: 50%;
            background: var(--green-main); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: .65rem; font-weight: 700;
        }

        /* ── Sidebar ── */
       #sidebar {
    width: var(--sidebar-w); 
    background: #006837; /* Le vert foncé exact de l'image */
    position: fixed; 
    top: var(--topbar-h); 
    left: 0;
    height: calc(100vh - var(--topbar-h));
    overflow-y: auto; 
    z-index: 999;
    /* On aligne les éléments vers la droite pour l'effet de découpe */
    display: flex;
    flex-direction: column;
    align-items: flex-end; 
    padding-top: 1rem;
}

.nav-item {
    display: flex; 
    flex-direction: column;
    align-items: center; 
    justify-content: center;
    gap: .35rem; 
    padding: 85rem .5rem;
    margin: 0 10px 10px 10px;
    cursor: pointer; 
    color: rgba(255,255,255,.8);/* Texte blanc sur l'image */
    font-size: .90rem; 
    font-weight: 500;
    text-align: center; 
    text-decoration: none;
    transition: all .2s;
    
    /* CRITIQUE : L'effet "deux gouttes d'eau" */
    width: 92%; /* Ne prend pas toute la largeur pour laisser du vert à gauche */
    border-radius: 12px; /* Arrondi à gauche, droit à droite */
    border: none; /* On enlève la bordure gauche */
}

/* État normal (non actif) */
.nav-item {
    background: transparent;
    padding: 1.2rem 0.5rem; 
    border-radius: 20px 0 0 20px;
}

/* État au survol */
.nav-item:hover { 
    background: rgba(255,255,255,0.1); 
    color: #fff; 
}

/* État ACTIF (comme "Etudiants" sur l'image) */
.nav-item.active { 
    background: #008148; /* Vert plus clair */
    box-shadow: inset 0px 4px 6px rgba(0,0,0,0.2); /* Ombre interne pour le relief */
    color: #fff;
}

.nav-icon {
    width: auto; 
    height: auto; 
    background: transparent;
    font-size: 1.5rem; /* Icônes plus grandes comme sur l'image */
    margin-bottom: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Suppression du fond carré derrière l'icône pour coller à l'image */
.nav-item .nav-icon {
    background: none; 
    width: auto;
    height: auto;
}

        /* ── Main ── */
        #main { 
            margin-left: var(--sidebar-w); 
            padding:20px;
             min-height: calc(100% - var(--topbar-h)); 
            }

        /* ── Cards & Tables ── */
        .card { border: 1px solid #dde3e7; border-radius: 10px; box-shadow: none; background: #fff; }
        .stat-icon { width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; }
        .table thead th { background: #f8f9fa; font-size: .7rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: .06em; border-bottom: 1.5px solid #e5e7eb; }
        .table td { font-size: .82rem; vertical-align: middle; border-bottom: 1px solid #f0f0f0; }
        .table tr:last-child td { border-bottom: none; }
        .table-hover tbody tr:hover td { background: #fafff9; }
        .badge-mat { font-family: 'Syne', sans-serif; font-size: .72rem; font-weight: 700; color: var(--green-dark); background: var(--green-light); padding: .18rem .5rem; border-radius: 5px; }
        .moy-badge { display: inline-flex; align-items: center; justify-content: center; min-width: 56px; padding: .2rem .45rem; border-radius: 6px; font-weight: 700; font-size: .82rem; color: #fff; }
        .moy-green  { background: #2e7d32; }
        .moy-orange { background: #e65100; }
        .moy-red    { background: #c62828; }
        .dec-badge  { padding: .2rem .65rem; border-radius: 5px; font-weight: 700; font-size: .75rem; }
        .dec-valider   { background: #e8f5e9; color: #2e7d32; border: 1.5px solid #a5d6a7; }
        .dec-ratrapage { background: #fff8e1; color: #e65100; border: 1.5px solid #ffcc80; }
        .dec-echoue    { background: #ffebee; color: #c62828; border: 1.5px solid #ef9a9a; }

        /* ══════════════════════════════════════════════════════════
           MODAL ACCÈS REFUSÉ 403
        ══════════════════════════════════════════════════════════ */
        #modal-403-overlay {
            display: none;
            position: fixed; inset: 0; z-index: 9999;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(3px);
            align-items: center; justify-content: center;
        }
        #modal-403-overlay.show { display: flex; animation: fadeIn .2s ease; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        #modal-403-box {
            background: #fff;
            border-radius: 16px;
            width: 100%; max-width: 460px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            animation: slideUp .25s ease;
        }
        #modal-403-header {
            background: linear-gradient(135deg, #c62828, #b71c1c);
            padding: 1.5rem 2rem;
            display: flex; align-items: center; gap: 1rem;
        }
        #modal-403-icon {
            width: 52px; height: 52px;
            background: rgba(255,255,255,.2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; flex-shrink: 0;
        }
        #modal-403-body { padding: 1.75rem 2rem; }
        #modal-403-message {
            color: #374151; font-size: .9rem; line-height: 1.6;
            background: #fff5f5; border: 1px solid #fecaca;
            border-radius: 8px; padding: .85rem 1rem;
            border-left: 4px solid #c62828;
        }
        #modal-403-footer {
            padding: 0 2rem 1.75rem;
            display: flex; gap: .75rem; justify-content: flex-end;
        }
        .btn-403-close {
            background: #c62828; color: #fff;
            border: none; border-radius: 8px;
            padding: .55rem 1.5rem; font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem; cursor: pointer;
            transition: background .15s;
        }
        .btn-403-close:hover { background: #b71c1c; }
        .btn-403-back {
            background: #f3f4f6; color: #374151;
            border: 1.5px solid #e5e7eb; border-radius: 8px;
            padding: .55rem 1.25rem; font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem; cursor: pointer;
            transition: background .15s;
        }
        .btn-403-back:hover { background: #e5e7eb; }

        /* ── Print ── */
        @media print {
            #sidebar, #topbar, .no-print { display: none !important; }
            #main { margin-left: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ══ MODAL ACCÈS REFUSÉ 403 ══════════════════════════════════ --}}
<div id="modal-403-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-403-title">
    <div id="modal-403-box">
        <div id="modal-403-header">
            <div id="modal-403-icon">🔒</div>
            <div>
                <div id="modal-403-title"
                     style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800;color:#fff;">
                    Accès non autorisé
                </div>
                <div style="font-size:.8rem;color:rgba(255,255,255,.75);margin-top:.2rem;">
                    Erreur 403 — Permission refusée
                </div>
            </div>
        </div>
        <div id="modal-403-body">
            <div id="modal-403-message">
                {{-- Le message est injecté par JS --}}
            </div>
            <div style="margin-top:1rem;font-size:.8rem;color:#6b7280;">
                💡 Contactez votre administrateur si vous pensez que c'est une erreur.
            </div>
        </div>
        <div id="modal-403-footer">
            <button class="btn-403-back" onclick="closeModal403()">
                ← Rester sur la page
            </button>
            <button class="btn-403-close" onclick="closeModal403()">
                Fermer
            </button>
        </div>
    </div>
</div>

{{-- ══ TOPBAR ══════════════════════════════════════════════════ --}}
<div id="topbar">
    <div class="logo">
        <img src="{{ asset('image/Logo aCADEMIA.png') }}" alt="" srcset="" width="230px" height="130px" >
    </div>

 <div class="topbar-filters">
    <div class="tf-group">
        <label class="tf-label">Cycle</label>
        <select class="tf-select" id="tf-cycle" onchange="updateFilters()">
    <option value="">Tous les Cycles</option>
    @if(isset($listCycles))
        @foreach($listCycles as $cycleNom)
            <option value="{{ $cycleNom }}" {{ request('cycle') == $cycleNom ? 'selected' : '' }}>
                {{ $cycleNom }}
            </option>
        @endforeach
    @endif
   </select>
    </div>

    <div class="tf-group">
        <label class="tf-label">Filière</label>
        <select class="tf-select" id="tf-filiere" onchange="updateFilters()">
            <option value="">Toutes les Filières</option>
            @foreach($filieres as $f)
                <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
                    {{ $f->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="tf-group">
        <label class="tf-label">Spécialité</label>
        <select class="tf-select" id="tf-specialite" onchange="updateFilters()">
            <option value="">Toutes les Spécialités</option>
            @foreach($specialites as $s)
                <option value="{{ $s->id }}" {{ request('specialite_id') == $s->id ? 'selected' : '' }}>
                    {{ $s->nom }}
                </option>
            @endforeach
        </select>
    </div>
</div>
</div>


<!-- <div id="topbar" class="mb-4 bg-white p-3 rounded shadow-sm">
    <div class="d-flex flex-wrap gap-3 align-items-end">
        <div class="tf-group">
            <label class="small fw-bold text-muted mb-1 d-block">Établissement</label>
            <select class="form-select form-select-sm" id="tf-etablissement" onchange="loadCycles(this.value)" style="min-width: 180px;">
                <option value="">Choisir...</option>
                @foreach(\App\Models\Etablissement::where('actif', true)->get() as $etab)
                    <option value="{{ $etab->id }}">{{ $etab->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="tf-group">
            <label class="small fw-bold text-muted mb-1 d-block">Cycle</label>
            <select class="form-select form-select-sm" id="tf-cycle" onchange="loadFilieres(this.value)" disabled style="min-width: 150px;">
                <option value="">En attente...</option>
            </select>
        </div>

        <div class="tf-group">
            <label class="small fw-bold text-muted mb-1 d-block">Filière</label>
            <select class="form-select form-select-sm" id="tf-filiere" onchange="loadSpecialites(this.value)" disabled style="min-width: 150px;">
                <option value="">En attente...</option>
            </select>
        </div>

        <div class="tf-group">
            <label class="small fw-bold text-muted mb-1 d-block">Spécialité</label>
            <select class="form-select form-select-sm" id="tf-specialite" onchange="filterBySpecialite(this.value)" disabled style="min-width: 150px;">
                <option value="">En attente...</option>
            </select>
        </div>
    </div>
</div> -->

{{-- ══ SIDEBAR ══════════════════════════════════════════════════ --}}
<!-- <nav id="sidebar">
    <a href="{{ route('dashboard') }}"
       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <div class="nav-icon"><i class="bi bi-people-fill"></i></div><span style="font-size: 18px;">Etudiants</span>
    </a>
    <a href="{{ route('etudiants.index') }}"
       class="nav-item {{ request()->routeIs('etudiants.index') ? 'active' : '' }}">
        <div class="nav-icon">🎓</div><span>Etudiants</span>
    </a> 
    <a href="#" class="nav-item" data-bs-toggle="modal" data-bs-target="#createEtudiantModal">
        <div class="nav-icon">➕</div><span style="font-size: 18px;">Créer Etudiants</span>
    </a>
    <a href="{{ route('matieres.index') }}"
       class="nav-item {{ request()->routeIs('matieres.*') ? 'active' : '' }}">
        <div class="nav-icon"><i class="bi bi-journal-text"></i></div><span style="font-size: 18px;">Liste des Matiere</span>
    </a>
    <a href="{{ route('filieres.index') }}"
       class="nav-item {{ request()->routeIs('filieres.*') ? 'active' : '' }}">
        <div class="nav-icon">📁</div><span style="font-size: 18px;">Liste des Filieres</span>
    </a>
    <a href="{{ route('specialites.index') }}"
       class="nav-item {{ request()->routeIs('specialites.*') ? 'active' : '' }}">
        <div class="nav-icon">🏷️</div><span style="font-size: 18px;">Liste des Specialite</span>
    </a>

    @if(auth()->user()->isAdmin())
    <a href="{{ route('notes.index') }}"
       class="nav-item {{ request()->routeIs('notes.*') ? 'active' : '' }}">
        <div class="nav-icon">✏️</div><span>Notes</span>
    </a>
    <a href="{{ route('etablissements.index') }}"
       class="nav-item {{ request()->routeIs('etablissements.*') ? 'active' : '' }}">
        <div class="nav-icon">🏛️</div><span>Etablissements</span>
    </a> 
    <a href="{{ route('cycles.index') }}"
       class="nav-item {{ request()->routeIs('cycles.*') ? 'active' : '' }}">
        <div class="nav-icon">🔄</div><span>Cycles</span>
    </a>
    <a href="{{ route('niveaux.index') }}"
       class="nav-item {{ request()->routeIs('niveaux.*') ? 'active' : '' }}">
        <div class="nav-icon">📊</div><span>Niveaux</span>
    </a> 
    <a href="{{ route('users.index') }}"
       class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <div class="nav-icon">👥</div><span>Utilisateurs</span>
    </a>
    @endif

    @if(auth()->user()->isEnseignant())
    <a href="{{ route('notes.index') }}"
       class="nav-item {{ request()->routeIs('notes.*') ? 'active' : '' }}">
        <div class="nav-icon">✏️</div><span>Mes Notes</span>
    </a>
    @endif

    @if(auth()->user()->isEtudiant())
    @php $monEtudiant = auth()->user()->etudiant; @endphp
    @if($monEtudiant)
    <a href="{{ route('bulletins.show', $monEtudiant) }}"
       class="nav-item {{ request()->routeIs('bulletins.*') ? 'active' : '' }}">
        <div class="nav-icon">📄</div><span>Mon Bulletin</span>
    </a>
    @endif
    @endif
</nav> -->


<nav id="sidebar">
    <a href="{{ route('dashboard') }}"
       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <div class="nav-icon"><i class="bi bi-mortarboard"></i></div>
        <span>Etudiants</span>
    </a>

    <a href="#" class="nav-item" data-bs-toggle="modal" data-bs-target="#createEtudiantModal">
        <div class="nav-icon"><i class="bi bi-person-video3"></i></div>
        <span>Créer Etudiants</span>
    </a>

    <a href="{{ route('matieres.index') }}"
       class="nav-item {{ request()->routeIs('matieres.*') ? 'active' : '' }}">
        <div class="nav-icon"><i class="bi bi-journal-text"></i></div>
        <span>Liste des Matiere</span>
    </a>

    <a href="{{ route('filieres.index') }}"
       class="nav-item {{ request()->routeIs('filieres.*') ? 'active' : '' }}">
        <div class="nav-icon"><i class="bi bi-journal-text"></i></div>
        <span>Liste des Filieres</span>
    </a>

    <a href="{{ route('specialites.index') }}"
       class="nav-item {{ request()->routeIs('specialites.*') ? 'active' : '' }}">
        <div class="nav-icon"><i class="bi bi-journal-text"></i></div>
        <span>Liste des Specialites</span>
    </a>

    <!-- <a href="{{ route('notes.index') }}"
       class="nav-item {{ request()->routeIs('notes.*') ? 'active' : '' }}">
        <div class="nav-icon"><i class="bi bi-journal-text"></i></div>
        <span>Liste des notes</span>
    </a> -->

    <!-- <a href="{{ route('users.index') }}"
       class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <div class="nav-icon">👥</div><span>Utilisateurs</span>
    </a> -->
  
</nav>

{{-- ══ MAIN ════════════════════════════════════════════════════ --}}
<div id="main">

    {{-- Alertes flash normales --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" style="border-radius:8px;font-size:.85rem;">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-3" style="border-radius:8px;font-size:.85rem;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

{{-- ══ SCRIPTS ══════════════════════════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Modal 403 ─────────────────────────────────────────────────────
function showModal403(message) {
    document.getElementById('modal-403-message').textContent = message;
    document.getElementById('modal-403-overlay').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal403() {
    document.getElementById('modal-403-overlay').classList.remove('show');
    document.body.style.overflow = '';
}

// Fermer en cliquant sur l'overlay
document.getElementById('modal-403-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal403();
});

// Fermer avec Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal403();
});

// ── Déclencher le modal si session 'access_denied' existe ─────────
@if(session('access_denied'))
document.addEventListener('DOMContentLoaded', function() {
    showModal403("{{ session('access_denied') }}");
});
@endif

// ── Intercepter les clics sur liens protégés (403 AJAX) ───────────
document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href]');
    if (!link) return;

    // Intercepter uniquement les liens internes
    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('http') || href.startsWith('mailto')) return;

    // Laisser passer normalement — le flash session gérera le 403
});


function loadCycles(etablissementId) {
    const cycleSelect = document.getElementById('tf-cycle');
    cycleSelect.innerHTML = '<option value="">Chargement...</option>';
    
    fetch(`/api/etablissements/${etablissementId}/cycles`)
        .then(response => response.json())
        .then(data => {
            cycleSelect.innerHTML = '<option value="">Choisir le Cycle</option>';
            data.forEach(cycle => {
                cycleSelect.innerHTML += `<option value="${cycle.id}">${cycle.nom}</option>`;
            });
        });
}

function loadFilieres(cycleId) {
    const filiereSelect = document.getElementById('tf-filiere');
    fetch(`/api/cycles/${cycleId}/filieres`)
        .then(response => response.json())
        .then(data => {
            filiereSelect.innerHTML = '<option value="">Choisir la Filière</option>';
            data.forEach(f => {
                filiereSelect.innerHTML += `<option value="${f.id}">${f.nom}</option>`;
            });
        });
}

function loadSpecialites(filiereId) {
    // 1. On lance la recherche pour la FILIÈRE entière immédiatement
    if(filiereId) {
        window.location.href = `?filiere_id=${filiereId}`;
    }

    // 2. (Optionnel) On charge quand même les spécialités dans le select 
    // pour permettre d'affiner si l'utilisateur le souhaite.
    const specSelect = document.getElementById('tf-specialite');
    fetch(`/api/filieres/${filiereId}/specialites`)
        .then(response => response.json())
        .then(data => {
            specSelect.innerHTML = '<option value="">Toutes les spécialités</option>';
            data.forEach(s => {
                specSelect.innerHTML += `<option value="${s.id}">${s.nom}</option>`;
            });
        });
}

// Fonction finale pour déclencher la recherche
function filterBySpecialite(specialiteId) {
    if(specialiteId) {
        window.location.href = `?specialite_id=${specialiteId}`;
    }
}
</script>
@stack('scripts')
@include('etudiants.modal_create')
</body>
</html>
