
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
        font-size: 0.85rem;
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



<div class="modal fade" id="createEtudiantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header border-0 pb-0 justify-content-center position-relative pt-4">
                <h5 class="modal-title fw-bold" style="color: #1a5c38; font-family: 'Syne', sans-serif;">
                    <i class="bi bi-person-plus-fill me-2"></i> Nouvel Etudiant
                </h5>
                <button type="button" class="btn-close position-absolute end-0 me-3 mt-1" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('etudiants.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 pt-4">
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="section-line me-2"></div>
                        <h6 class="mb-0 fw-bold" style="font-size: 0.85rem;">Informations personnelles</h6>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person-fill text-success"></i></span>
                                <input type="text" name="name" class="form-control" placeholder="Entrez le nom" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Prénom</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-person-fill text-success"></i></span>
                                <input type="text" name="prenom" class="form-control" placeholder="Entrez le Prénom">
                            </div>
                        </div>
                         <div class="col-md-6">
                            <label class="form-label small fw-bold">Numero de telephone</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-phone-fill text-success"></i></span>
                                <input type="tel" name="telephone" class="form-control" placeholder="Ex: 676 44 33 60" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-envelope-fill text-success"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Dev@gmail.com" required>
                            </div>
                        </div>
                         <div class="col-md-6">
                            <label class="form-label small fw-bold">Date de naissance</label>
                            <div class="input-group custom-input">
                                <span class="input-group-text"><i class="bi bi-calendar-event-fill text-success"></i></span>
                                <input type="date" name="date_naissance" class="form-control" placeholder="01 janvier 2026" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold d-block">Sexe</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="sexe" id="sexeM" value="M" checked>
                                <label class="btn btn-outline-success w-100 border text-muted py-2" for="sexeM" style="border-radius: 10px;">
                                    <i class="bi bi-gender-male-fill text-success me-1"></i> Male
                                </label>
                                <input type="radio" class="btn-check" name="sexe" id="sexeF" value="F">
                                <label class="btn btn-outline-danger w-100 border text-muted py-2" for="sexeF" style="border-radius: 10px;">
                                    <i class="bi bi-gender-female-fill text-warning me-1"></i> Femelle
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="section-line me-2"></div>
                        <h6 class="mb-0 fw-bold" style="font-size: 0.85rem;">Informations Academique</h6>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Filiere</label>
                            <select name="niveau_id" class="form-select custom-select" required>
                                <option value="">Choisir la filiere</option>
                                @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                {{ $filiere->nom }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Specialite</label>
                            <select name="nom_specialite" class="form-select custom-select" required>
                                <option value="">Choisir la specialite</option>
                                @foreach($specialites as $specialite)
                                    <option value="{{ $specialite->id }}">
                                        {{ $specialite->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Diplome obtenue</label>
                            <select name="diplome" class="form-select custom-select" required>
                            <option value="">Choisir le Diplome</option>
                             <option>Baccalaureat</option>
                             <option>BTS</option>
                             <option>Licence</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Niveau</label>
                            <select name="niveau_id" class="form-select custom-select" required>
                             <option value="">Choisir le Niveau</option>
                             <option>1</option>
                             <option>2</option>
                             <option>3</option>
                             <option>4</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 justify-content-center gap-3 pb-5 pt-4">
                    <button type="button" class="btn px-5 py-2 fw-bold border" 
                    data-bs-dismiss="modal" style="border-radius: 12px;">Annuler</button>
                    <button type="submit" class="btn px-5 py-2 fw-bold text-white shadow-sm" style="border-radius: 12px; background: #1a5c38;">
                        <i class="bi bi-check2-circle me-2"></i> Enregistre
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>