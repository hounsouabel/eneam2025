<div class="row">

    <div class="mb-3 col-lg-12">
        <label for="nom" class="form-label">Nom du rôle <span class="text-danger">*</span> </label>
        <input type="text" name="name" value="{{($role ?? null) ? $role->name : old('name')}}" class="form-control @error("name") is-invalid @enderror" id="name" placeholder="Assistant">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
</div>
