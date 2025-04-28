<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="code" class="form-label">Code du département <span class="text-danger">*</span> </label>
        <input type="text" name="code" value="{{($departement ?? null) ? $departement->code : old('code')}}" class="form-control @error("code") is-invalid @enderror" id="code" placeholder="Code">

        @error('code')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="nom" class="form-label">Nom du département <span class="text-danger">*</span> </label>
        <input type="text" name="nom" value="{{($departement ?? null) ? $departement->nom : old('nom')}}" class="form-control @error("nom") is-invalid @enderror" id="nom" placeholder="Nom du département">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
</div>
