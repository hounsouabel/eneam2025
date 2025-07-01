<div class="row">
    <!-- Titre (disabled) -->
    <div class="mb-3 col-lg-12">
        <label for="titre" class="form-label">Titre du projet <span class="text-danger">*</span></label>
        <input name="titre" value="{{ $projet->titre ?? old('titre') }}" 
               class="form-control @error('titre') is-invalid @enderror" 
               id="titre" placeholder="Titre du projet" disabled>
        @error('titre')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Description sommaire (disabled) -->
    {{-- <div class="mb-3 col-lg-12">
        <label for="description_sommaire" class="form-label">Description sommaire</label>
        <textarea name="description_sommaire" class="form-control @error('description_sommaire') is-invalid @enderror" 
                  id="description_sommaire" placeholder="Description sommaire du projet" disabled>{{ $projet->description_sommaire ?? old('description_sommaire') }}</textarea>
        @error('description_sommaire')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div> --}}

    <!-- Problematique (disabled) -->
    <div class="mb-3 col-lg-12">
        <label for="problematique" class="form-label">Problématique</label>
        <textarea name="problematique" class="form-control @error('problematique') is-invalid @enderror" 
                  id="problematique" placeholder="Problématique du projet" disabled>{{ $projet->problematique ?? old('problematique') }}</textarea>
        @error('problematique')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Objectifs (disabled) -->
    <div class="mb-3 col-lg-12">
        <label for="objectifs" class="form-label">Objectifs</label>
        <textarea name="objectifs" class="form-control @error('objectifs') is-invalid @enderror" 
                  id="objectifs" placeholder="Objectifs du projet" disabled>{{ $projet->objectifs ?? old('objectifs') }}</textarea>
        @error('objectifs')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Méthodologie envisagée (disabled) -->
    {{-- <div class="mb-3 col-lg-12">
        <label for="methodologie_envisagee" class="form-label">Méthodologie envisagée</label>
        <textarea name="methodologie_envisagee" class="form-control @error('methodologie_envisagee') is-invalid @enderror" 
                  id="methodologie_envisagee" placeholder="Méthodologie envisagée" disabled>{{ $projet->methodologie_envisagee ?? old('methodologie_envisagee') }}</textarea>
        @error('methodologie_envisagee')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div> --}}

    <!-- Besoins spécifiques (disabled) -->
    {{-- <div class="mb-3 col-lg-12">
        <label for="besoins_specifiques" class="form-label">Besoins spécifiques</label>
        <textarea name="besoins_specifiques" class="form-control @error('besoins_specifiques') is-invalid @enderror" 
                  id="besoins_specifiques" placeholder="Besoins spécifiques" disabled>{{ $projet->besoins_specifiques ?? old('besoins_specifiques') }}</textarea>
        @error('besoins_specifiques')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div> --}}

    <!-- Statut de validation (seul champ modifiable) -->
    <div class="mb-3 col-lg-12">
        <label for="statut_validation" class="form-label">Statut de validation <span class="text-danger">*</span></label>
        <select name="statut_validation" class="form-control @error('statut_validation') is-invalid @enderror" id="statut_validation">
            <option value="En attente" {{ ($projet->statut_validation ?? old('statut_validation')) == 'En attente' ? 'selected' : '' }}>En attente</option>
            <option value="Validé" {{ ($projet->statut_validation ?? old('statut_validation')) == 'Validé' ? 'selected' : '' }}>Validé</option>
            <option value="Refusé" {{ ($projet->statut_validation ?? old('statut_validation')) == 'Refusé' ? 'selected' : '' }}>Refusé</option>
        </select>
        @error('statut_validation')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>