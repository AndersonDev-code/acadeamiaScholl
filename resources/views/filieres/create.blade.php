{{-- resources/views/filieres/create.blade.php --}}
<!-- <div class="mb-3">
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Nouvelle Filière</h5>
</div>
<div class="card p-4" style="max-width:550px;">
    <form method="POST" action="{{ route('filieres.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Nom de la filière <span class="text-danger">*</span></label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required placeholder="ex: Informatique">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="ex: INFO" style="text-transform:uppercase;">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.82rem;">Cycle <span class="text-danger">*</span></label>
            <select name="cycle_id" class="form-select" required>
                <option value="">Choisir un cycle </option>
                <option value="">BTS</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('filieres.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn" style="background:#1a5c38;color:#fff;font-weight:600;">💾 Enregistrer</button>
        </div>
    </form>
</div> -->


<div class="modal fade" id="createFiliereModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header border-0 pb-0 justify-content-center position-relative pt-4">
                <h5 class="modal-title fw-bold" style="color: #1a5c38; font-family: 'Syne', sans-serif;">
                    <i class="bi bi-add me-2"></i> Nouvelle Filiere
                </h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-1" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('filieres.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 pt-4">

                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Code de la filiere</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-people-fill text-success"></i></span>
                                <input type="text" name="code" class="form-control" placeholder="exemple : GI26"  value="{{ old('code') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Nom de la filiere</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person-fill text-success"></i></span>
                                <input type="text" name="nom" class="form-control" placeholder="Exemple : Genie Informatique"  value="{{ old('nom') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Cycle</label>
                            <div class="input-group custom-input">
                                <select name="cycle" class="form-select" required>
                                 <option value="">Choisir le cycle</option>
                                 <option value="Bts">BTS</option>
                                 <option value="Licence">Licence</option>
                                 <option value="Master">Master</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer border-0 justify-content-center gap-3 pb-5 pt-4">
                    <button type="button" class="btn px-5 py-2 fw-bold border" data-bs-dismiss="modal" style="border-radius: 12px;">Annuler</button>
                    <button type="submit" class="btn px-5 py-2 fw-bold text-white shadow-sm" style="border-radius: 12px; background: #1a5c38;">
                        <i class="bi bi-check2-circle me-2"></i> Enregistre
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

