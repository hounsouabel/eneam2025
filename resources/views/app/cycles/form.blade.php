<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="code" class="form-label">Code du cycle <span class="text-danger">*</span> </label>
        <input type="text" name="code" value="{{($cycle ?? null) ? $cycle->code : old('code')}}" class="form-control @error("code") is-invalid @enderror" id="code" placeholder="Code">

        @error('code')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="nom" class="form-label">Nom du cycle <span class="text-danger">*</span> </label>
        <input type="text" name="nom" value="{{($cycle ?? null) ? $cycle->nom : old('nom')}}" class="form-control @error("nom") is-invalid @enderror" id="nom" placeholder="Nom du cycle">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="montant" class="form-label">Montant<span class="text-danger">*</span> </label>
        <input type="number" name="montant" value="{{($cycle ?? null) ? $cycle->montant : old('montant')}}" class="form-control @error("montant") is-invalid @enderror" id="nom" placeholder="Montant">

        @error('montant')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
</div>
