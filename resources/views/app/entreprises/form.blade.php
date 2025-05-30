<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="nom" class="form-label">Nom d'une entreprise <span class="text-danger">*</span> </label>
        <input  name="nom" value="{{($entreprises ?? null) ? $entreprises->nom : old('nom')}}" class="form-control @error("nom") is-invalid @enderror" id="nom" placeholder="Nom">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="adresse" class="form-label">Adresse d'une entreprise <span class="text-danger">*</span> </label>
        <input  name="adresse" value="{{($entreprises ?? null) ? $entreprises->adresse : old('adresse')}}" class="form-control @error("adresse") is-invalid @enderror" id="adresse" placeholder="Adresse d'une entreprise">

        @error('addresse')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
</div>
