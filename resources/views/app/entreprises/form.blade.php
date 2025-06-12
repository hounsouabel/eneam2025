<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="nom" class="form-label">Entreprise <span class="text-danger">*</span> </label>
        <input type="text" name="nom" value="{{($entreprise ?? null) ? $entreprise->nom : old('nom')}}" class="form-control @error("nom") is-invalid @enderror" id="nom" placeholder="Nom">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="adresse" class="form-label">Adresse<span class="text-danger"> *</span> </label>
        <input type="text" name="adresse" value="{{($entreprise ?? null) ? $entreprise->adresse : old('adresse')}}" class=" @error("adresse") is-invalid @enderror" id="adresse" placeholder="Adresse d'une entreprise">

        @error('addresse')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="col-lg-12">
        <label for="estPublie" class="form-label">Statut de publication <span class="text-danger">*</span></label>
        <select name="estPublie" class="form-control @error('estPublie') is-invalid @enderror" id="estPublie">
            <option value="" disabled selected> Sélectionner un statut</option>
            <option value="1" {{ ($entreprise->estPublié ?? old('estPublie', 0)) == 1 ? 'selected' : '' }}>Publié</option>
            <option value="0" {{ ($entreprise->estPublié ?? old('estPublie', 0)) == 0 ? 'selected' : '' }}>Non publié</option>
        </select>
        @error('estPublie')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>
