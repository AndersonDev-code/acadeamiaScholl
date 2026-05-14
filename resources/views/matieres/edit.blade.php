<style>
    .custom-input .input-group-text {
        border-radius: 10px 0 0 10px;
        border-color: #e0e0e0;
        background-color: #ffffff;
        color: #9e9e9e;
    }
    .custom-input .form-control {
        border-radius: 0 10px 10px 0;
        border-color: #e0e0e0;
        font-size: 0.9rem;
    }
    .custom-select {
        border-radius: 10px;
        border-color: #e0e0e0;
        font-size: 0.75rem;
        color: #6c757d;
    }
    .btn-check:checked + .btn-outline-success {
        background-color: #e8f5e9;
        border-color: #1a5c38;
        color: #1a5c38;
    }
    .btn-check:checked + .btn-outline-danger {
        background-color: #ffebee;
        border-color: #d32f2f;
        color: #d32f2f;
    }
    .modal-content { border-radius: 20px; }
    .section-line { width: 4px; height: 16px; background: #1a5c38; border-radius: 10px; }
</style>



<div class="modal fade" id="ModifierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header border-0 pb-0 justify-content-center position-relative pt-4">
                <h5 class="modal-title fw-bold" style="color: #1a5c38; font-family: 'Syne', sans-serif;">
                    <i class="bi bi-person-plus-fill me-2"></i> Modifier la Matiere
                </h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-1" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('matieres.update', $matiere) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body px-4 pt-4">

                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Code</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="text" name="code" class="form-control" value="{{ old('code', $matiere->code) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4 ">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Nom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="text" name="nom" class="form-control" value="{{ old('nom', $matiere->nom) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4 ">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Credits</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="text" name="credits" class="form-control" value="{{ old('credits', $matiere->credits) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 ">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Semestre</label>
                            <select name="semestre" class="form-select">
                              <option value="S1" {{ old('semestre', $matiere->semestre) == 'S1' ? 'selected' : '' }}>Semestre 1</option>
                              <option value="S2" {{ old('semestre', $matiere->semestre) == 'S2' ? 'selected' : '' }}>Semestre 2</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 justify-content-center gap-3 pb-5 pt-4">
                    <button type="button" class="btn px-5 py-2 fw-bold border" 
                    data-bs-dismiss="modal" style="border-radius: 12px;">Annuler</button>
                    <button type="submit" class="btn px-5 py-2 fw-bold text-white shadow-sm" style="border-radius: 12px; background: #1a5c38;">
                        <i class="bi bi-check2-circle me-2"></i> Mise a jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>