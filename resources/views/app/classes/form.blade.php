<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="code" class="form-label">
            Code de la classe
            <span class="text-danger">*</span>
        </label>

        <input  name="code" value="{{ $classe ?? null ? $classe->code : old('code') }}"
            class="form-control @error('code') is-invalid @enderror" id="code" placeholder="Code">

        @error('code')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="nom" class="form-label">
            Nom de la classe
            <span class="text-danger">*</span>
        </label>

        <input  name="nom" value="{{ $classe ?? null ? $classe->nom : old('nom') }}"
            class="form-control @error('nom') is-invalid @enderror" id="nom" placeholder="Nom de la classe">

        @error('nom')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="salle" class="form-label">
            Salle de la classe
            {{-- <span class="text-danger">*</span> --}}
        </label>
    
        <select name="salle" id="salle" class="form-control @error('salle') is-invalid @enderror" data-choices data-choices-search-true>
            <option value="">Sélectionner une salle</option>
            @foreach ($salles as $salle)
                <option @selected(old('salle', $classe->salle ?? null) === $salle->nom)
                    value="{{ $salle->nom }}">
                   Salle {{ $salle->nom }}
                </option>
            @endforeach
        </select>
    
        @error('salle_id')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="effectif" class="form-label">
            Effectif de la classe
            {{-- <span class="text-danger">*</span> --}}
        </label>

        <input  name="effectif" value="{{ $classe ?? null ? $classe->effectif : old('effectif') }}"
            class="form-control @error('effectif') is-invalid @enderror" id="effectif"
            placeholder="effectif de la classe">

        @error('effectif')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="niveau" class="form-label">
            niveau de la classe
            <span class="text-danger">*</span>
        </label>

        <input  name="niveau" value="{{ $classe ?? null ? $classe->niveau : old('niveau') }}"
            class="form-control @error('niveau') is-invalid @enderror" id="niveau" placeholder="niveau de la classe">

        @error('niveau')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="cycle" class="form-label">
            Cycle de la classe
            <span class="text-danger">*</span>
        </label>

        <select name="cycle_id" id="cycle" class="form-control @error('cycle_id') is-invalid @enderror" data-choices data-choices-search-false>
            @foreach ($cycles as $cycle)
                <option @selected(old('cycle_id', $classe->cycle_id ?? null) === $cycle->id)
                    value="{{ $cycle->id }}">{{ $cycle->nom }}</option>
            @endforeach
        </select>

        @error('cycle_id')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>

    <div class="mb-3 col-lg-12">
        <label for="filiere" class="form-label">
            Filière de la classe
            <span class="text-danger">*</span>
        </label>

        <select name="filiere_id" id="filiere" class="form-control @error('filiere_id') is-invalid @enderror w-100" data-choices data-choices-search-true>
            @foreach ($filieres as $filiere)
                <option @selected(old('filiere_id', $classe->filiere_id ?? null) === $filiere->id)
                    value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
            @endforeach
        </select>

        @error('filiere_id')
            <span class="invalid-feedback"> {{ $message }} </span>
        @enderror
    </div>
</div>
