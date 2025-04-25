@csrf

<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="code" class="form-label">Code du département<span class="text-danger">*</span> </label>
        <input type="text" name="code" value="{{($data) ? ($data->code) : old('code')}}" class="form-control @error("nom") is-invalid @enderror"  placeholder="" id="code">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror

    </div>

    <div class="mb-3 col-lg-12">
        <label for="nom" class="form-label">Nom du département<span class="text-danger">*</span> </label>
        <input type="text" name="nom" value="{{($data) ? ($data->nom) : old('nom')}}" class="form-control @error("nom") is-invalid @enderror"  placeholder="" id="nom">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror

    </div>
</div>