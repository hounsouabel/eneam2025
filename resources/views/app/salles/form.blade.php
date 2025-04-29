<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="code" class="form-label">Nom de la salle <span class="text-danger">*</span> </label>
        <input type="text" name="nom" value="{{($salle ?? null) ? $salle->nom : old('nom')}}"
            class="form-control @error("nom") is-invalid @enderror" id="nom" placeholder="Nom">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="capacite" class="form-label">Capacité <span class="text-danger">*</span> </label>
        <input type="number" name="capacite" value="{{($salle ?? null) ? $salle->capacite : old('capacite')}}"
            class="form-control @error("capacite") is-invalid @enderror" id="capacite" placeholder="Capacité">

        @error('capacite')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 mx-3 form-check">
        <input type="hidden" name="est_salle_soutenance" value="0">
        <input type="checkbox" class="form-check-input @error("est_salle_soutenance") is-invalid @enderror" name="est_salle_soutenance"
            {{ ($salle ?? null) ? ($salle->est_salle_soutenance ? 'checked' : '') : (old('est_salle_soutenance', true) ? 'checked' : '') }}
            id="est_salle_soutenance" value="1">
        <label for="est_salle_soutenance" class="form-check-label">Est salle de soutenance <span class="text-danger">*</span></label>
    
        @error('est_salle_soutenance')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
</div>