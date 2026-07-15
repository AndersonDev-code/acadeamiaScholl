{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Gestion des utilisateurs</h5>
        <small class="text-muted">{{ $users->total() }} utilisateur(s)</small>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-sm"
       style="background:#1a5c38;color:#fff;font-weight:600;border-radius:7px;">
        ➕ Ajouter un utilisateur
    </a>
</div>

<div class="d-flex gap-3 align-items-start flex-wrap flex-xl-nowrap">

    <!-- ── Tableau utilisateurs ─────────────────────────────── -->
    <div class="flex-grow-1">

        <!-- Tableau statuts -->
        <div class="card mb-3">
            <div class="card-header bg-white py-2">
                <span class="fw-semibold" style="font-size:.85rem;">Statut des comptes</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td class="text-muted" style="font-size:.82rem;">{{ $user->email }}</td>
                            <td>
                                <span class="badge-mat"
                                      style="{{ $user->role === 'enseignant' ? 'background:#e3f2fd;color:#1565c0;' : '' }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td>
                                <span style="{{ $user->actif
                                    ? 'background:#e8f5e9;color:#2e7d32;border:1px solid #a5d6a7;'
                                    : 'background:#fafafa;color:#6b7280;border:1px solid #ddd;' }}
                                    font-size:.75rem;font-weight:700;padding:.2rem .6rem;border-radius:5px;display:inline-block;">
                                    {{ $user->actif ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Aucun utilisateur trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tableau actions -->
        <div class="card">
            <div class="card-header bg-white py-2">
                <span class="fw-semibold" style="font-size:.85rem;">Actions & Permissions</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr id="row-{{ $user->id }}">
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td class="text-muted" style="font-size:.82rem;">{{ $user->email }}</td>
                            <td>
                                <span class="badge-mat"
                                      style="{{ $user->role === 'enseignant' ? 'background:#e3f2fd;color:#1565c0;' : '' }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button class="btn btn-sm"
                                            style="background:#1e7a47;color:#fff;font-weight:600;font-size:.75rem;"
                                            onclick="loadPermissions(
                                                {{ $user->id }},
                                                '{{ addslashes($user->name) }}',
                                                '{{ $user->email }}',
                                                [{{ $user->permissions->pluck('id')->join(',') }}],
                                                 '{{ route('users.permissions', $user->id) }}'
                                            )">
                                        ✏️ Modifier
                                    </button>
                                    <form method="POST" action="{{ route('users.toggle-actif', $user) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-light border" title="{{ $user->actif ? 'Désactiver' : 'Activer' }}">
                                            {{ $user->actif ? '🔒' : '🔓' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                          onsubmit="return confirm('Supprimer {{ addslashes($user->name) }} ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light border" title="Supprimer">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($users->hasPages())
        <div class="mt-3">{{ $users->withQueryString()->links() }}</div>
        @endif
    </div>

    <!-- ── Panneau permissions (fidèle Figma) ──────────────── -->
    <div style="width:290px;flex-shrink:0;">
        <div class="card p-3">
            <!-- En-tête utilisateur sélectionné -->
            <div class="d-flex align-items-center gap-2 pb-2 mb-2"
                 style="border-bottom:1px solid #e5e7eb;">
                <div style="width:36px;height:36px;border-radius:50%;
                            background:#e8f5ee;border:2px solid #1a5c38;
                            display:flex;align-items:center;justify-content:center;
                            font-size:.9rem;">👤</div>
                <div>
                    <div class="fw-bold" style="font-size:.88rem;" id="perm-name">
                        Sélectionnez un utilisateur
                    </div>
                    <div class="text-muted" style="font-size:.72rem;" id="perm-email">—</div>
                </div>
            </div>

            <form id="perm-form" method="POST" action="">
                @csrf
                @method('POST')

                <!-- Tout cocher / décocher -->
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span style="font-size:.8rem;font-weight:700;">Assignation des Autorisations</span>
                    <input type="checkbox" id="select-all"
                           style="width:16px;height:16px;accent-color:#1a5c38;"
                           onchange="toggleAll(this.checked)">
                </div>

                <!-- Groupes de permissions -->
                @foreach($permissions as $groupe => $permsGroupe)
                <div style="border-left:3px solid #1a5c38;padding-left:.5rem;
                            font-size:.68rem;font-weight:700;text-transform:uppercase;
                            letter-spacing:.05em;color:#1a1a2e;margin:.7rem 0 .3rem;">
                    {{ $groupe }}
                </div>
                @foreach($permsGroupe as $perm)
                <div class="d-flex align-items-center gap-2 py-1"
                     style="font-size:.78rem;color:#4b5563;">
                    <input type="checkbox"
                           name="permissions[]"
                           value="{{ $perm->id }}"
                           id="perm-{{ $perm->id }}"
                           class="perm-check"
                           style="accent-color:#1a5c38;width:14px;height:14px;">
                    <label for="perm-{{ $perm->id }}" style="cursor:pointer;">
                        {{ $perm->label }}
                    </label>
                </div>
                @endforeach
                @endforeach

                <!-- Boutons -->
                <div class="d-flex gap-2 mt-3 pt-2" style="border-top:1px solid #e5e7eb;">
                    <button type="button" class="btn btn-sm"
                            style="flex:1;background:#f0f0f0;color:#1a1a2e;font-weight:600;"
                            onclick="resetPanel()">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-sm"
                            style="flex:2;background:#1e7a47;color:#fff;font-weight:600;">
                        💾 Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function loadPermissions(userId, name, email, permIds, routeUrl) {
    // 1. Mettre à jour l'en-tête du panneau latéral (Figma)
    document.getElementById('perm-name').textContent  = name;
    document.getElementById('perm-email').textContent = email;

    // 2. Assigner l'URL exacte reçue de Laravel à l'action du formulaire
    document.getElementById('perm-form').action = routeUrl;

    // 3. Cocher les cases des permissions possédées par l'utilisateur
    document.querySelectorAll('.perm-check').forEach(cb => {
        cb.checked = permIds.includes(parseInt(cb.value));
    });

    // 4. Scroll fluide vers le panneau sur les écrans mobiles
    document.querySelector('[style*="width:290px"]').scrollIntoView({ behavior: 'smooth' });
}

function toggleAll(checked) {
    document.querySelectorAll('.perm-check').forEach(cb => cb.checked = checked);
}

function resetPanel() {
    document.getElementById('perm-name').textContent  = 'Sélectionnez un utilisateur';
    document.getElementById('perm-email').textContent = '—';
    document.querySelectorAll('.perm-check').forEach(cb => cb.checked = false);
    document.getElementById('perm-form').action = '';
    document.getElementById('select-all').checked = false;
}
</script>
@endpush
