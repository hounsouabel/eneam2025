<div class="row">
    <div class="mb-3 col-lg-6">
        <label for="etudiant_id" class="form-label">Etudiant <span class="text-danger">*</span> </label>
        <input name="etudiant_id"
            value="{{($stage ?? null) ? $stage->etudiant->nom . ' ' . $stage->etudiant->prenom : old('etudiant_id')}}"
            class="form-control @error("etudiant_id") is-invalid @enderror" id="etudiant_id" placeholder="Etudiant"
            disabled>

        @error('etudiant')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-6">
        <label for="classe" class="form-label">Classe <span class="text-danger">*</span> </label>
        <input name="classe" value="{{($stage ?? null) ? $stage->etudiant->classe->nom : old('classe')}}"
            class="form-control @error("classe") is-invalid @enderror" id="classe" placeholder="Classe" disabled>

        @error('classe')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-4">
        <label for="nom_entreprise" class="form-label">Entreprise <span class="text-danger">*</span> </label>
        <input name="nom_entreprise" value="{{($stage ?? null) ? $stage->entreprise->nom : old('nom_entreprise')}}"
            class="form-control @error("nom_entreprise") is-invalid @enderror" id="nom_entreprise"
            placeholder="Entreprise" disabled>

        @error('nom_entreprise')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
    <div class="mb-3 col-lg-4">
        <label for="date_debut" class="form-label">Date de début <span class="text-danger">*</span> </label>
        <input name="date_debut" value="{{($stage ?? null) ? $stage->date_debut : old('date_debut')}}"
            class="form-control @error("date_debut") is-invalid @enderror" id="date_debut" placeholder="Date de début"
            disabled>

        @error('date_debut')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-4">
        <label for="date_fin" class="form-label">Date de fin <span class="text-danger">*</span> </label>
        <input name="date_fin" value="{{($stage ?? null) ? $stage->date_fin : old('date_fin')}}"
            class="form-control @error("date_fin") is-invalid @enderror" id="date_fin" placeholder="Date de fin"
            disabled>

        @error('date_fin')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-4">
        <label for="service" class="form-label">Service <span class="text-danger">*</span> </label>
        <input name="service" value="{{($stage ?? null) ? $stage->service : old('service')}}"
            class="form-control @error("service") is-invalid @enderror" id="service" placeholder="Service" disabled>

        @error('service')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-4">
        <label for="maitre_stage" class="form-label">Maitre Stage <span class="text-danger">*</span> </label>
        <input name="maitre_stage" value="{{($stage ?? null) ? $stage->maitre_stage : old('maitre_stage')}}"
            class="form-control @error("maitre_stage") is-invalid @enderror" id="maitre_stage"
            placeholder="Maitre Stage" disabled>

        @error('maitre_stage')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>


    <div class="mb-3 col-lg-4">
        <label for="contact_maitre_stage" class="form-label">Contacts <span class="text-danger">*</span> </label>
        <input name="contact_maitre_stage"
            value="{{($stage ?? null) ? $stage->contact_maitre_stage : old('contact_maitre_stage')}}"
            class="form-control @error("contact_maitre_stage") is-invalid @enderror" id="contact_maitre_stage"
            placeholder="Contact" disabled>

        @error('contact_maitre_stage')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
   
</div>