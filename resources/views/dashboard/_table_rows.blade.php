{{-- resources/views/dashboard/_table_rows.blade.php --}}
@forelse($users as $fi)
<tr>
    <td><span class="badge-mat">{{ $fi->etudiant?->matricule ?? 'N/A' }}</span></td>
    <td>
        <div class="fw-bold text-uppercase" style="color: #1e293b; font-size: 0.9rem;">
            {{ $fi->name }} {{ $fi->prenom }}
        </div>
    </td>
    <td class="px-4">
        <div class="d-flex gap-2 justify-content-end">
            <button class="btn-action btn-print" title="Imprimer"><i class="bi bi-printer"></i></button>
            @if($fi->etudiant)
                <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editEtudiantModal{{ $fi->etudiant->id }}" title="Modifier">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <form action="{{ route('etudiants.destroy', $fi->etudiant->id) }}" method="POST" onsubmit="return confirm('Supprimer cet étudiant ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-action btn-delete" title="Supprimer"><i class="bi bi-trash3"></i></button>
                </form>
            @endif
        </div>
    </td>
</tr>
{{-- On inclut les modaux ici pour qu'ils soient aussi rafraîchis --}}
@include('etudiants.modal_edit', ['etudiant' => $fi->etudiant])
@empty
<tr>
    <td colspan="3" class="text-center py-5 text-muted">Aucun étudiant trouvé</td>
</tr>
@endforelse