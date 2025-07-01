<div class="row">
    <div class="mb-4 text-muted fs-17">
        Cycle : {{$binome->cycle->nom}}
    </div>
    <div class="mb-4 text-muted fs-17">
        Thème : {{$binome->memoire->theme?? '-'}}
    </div>
   <!-- Maître de mémoire attribué avec Select2 -->
<div class="mb-3 col-md-4">
    <label for="maitre_memoire_attribue_id" class="form-label">Maître de mémoire attribué</label>
    <div style="height: 30px">
        <select name="maitre_memoire_attribue_id" 
            class="form-select select2 @error('maitre_memoire_attribue_id') is-invalid @enderror" 
            id="maitre_memoire_attribue_id">
        <option value="">Non attribué</option>
        @foreach($professeurs as $professeur)
            <option value="{{ $professeur->id }}"
                @if(($binome ?? null) && $binome->maitre_memoire_attribue_id == $professeur->id) selected @endif
                @if(old('maitre_memoire_attribue_id') == $professeur->id) selected @endif>
                {{ $professeur->nom }} {{ $professeur->prenom }}
            </option>
        @endforeach
    </select>
    </div>
    @error('maitre_memoire_attribue_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

    <!-- Étudiant 1 -->
    <div class="mb-5 col-md-4">
        <label for="etudiant1_id" class="form-label">Étudiant 1 <span class="text-danger">*</span></label>
        <select name="etudiant1_id" class="form-select @error('etudiant1_id') is-invalid @enderror" id="etudiant1_id" required disabled>
            <option value="">Sélectionner un étudiant</option>
            @foreach($etudiants as $etudiant)
                <option value="{{ $etudiant->id }}" 
                    @if(($binome ?? null) && $binome->etudiant1_id == $etudiant->id) selected @endif
                    @if(old('etudiant1_id') == $etudiant->id) selected @endif>
                    {{ $etudiant->nom }} {{ $etudiant->prenom }} ({{ $etudiant->matricule ?? 'N/A' }})
                </option>
            @endforeach
        </select>
        @error('etudiant1_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Étudiant 2 -->
    <div class="mb-5 col-md-4">
        <label for="etudiant2_id" class="form-label">Étudiant 2</label>
        <select name="etudiant2_id" class="form-select @error('etudiant2_id') is-invalid @enderror" id="etudiant2_id" disabled>
            <option value="">Sélectionner un étudiant (optionnel)</option>
            @foreach($etudiants as $etudiant)
                <option value="{{ $etudiant->id }}"
                    @if(($binome ?? null) && $binome->etudiant2_id == $etudiant->id) selected @endif
                    @if(old('etudiant2_id') == $etudiant->id) selected @endif>
                    {{ $etudiant->nom }} {{ $etudiant->prenom }} ({{ $etudiant->matricule ?? 'N/A' }})
                </option>
            @endforeach
        </select>
        @error('etudiant2_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Choix des professeurs -->
    <div class="mb-5 col-md-4">
        <label for="choix_professeur_1_id" class="form-label">Choix 1 Professeur <span class="text-danger">*</span></label>
        <select name="choix_professeur_1_id" class="form-select @error('choix_professeur_1_id') is-invalid @enderror" id="choix_professeur_1_id" required disabled >
            <option value="">Sélectionner un professeur</option>
            @foreach($professeurs as $professeur)
                <option value="{{ $professeur->id }}"
                    @if(($binome ?? null) && $binome->choix_professeur_1_id == $professeur->id) selected @endif
                    @if(old('choix_professeur_1_id') == $professeur->id) selected @endif>
                    {{ $professeur->nom }} {{ $professeur->prenom }}
                </option>
            @endforeach
        </select>
        @error('choix_professeur_1_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-5 col-md-4">
        <label for="choix_professeur_2_id" class="form-label">Choix 2 Professeur</label>
        <select name="choix_professeur_2_id" class="form-select @error('choix_professeur_2_id') is-invalid @enderror" id="choix_professeur_2_id" disabled>
            <option value="">Sélectionner un professeur</option>
            @foreach($professeurs as $professeur)
                <option value="{{ $professeur->id }}"
                    @if(($binome ?? null) && $binome->choix_professeur_2_id == $professeur->id) selected @endif
                    @if(old('choix_professeur_2_id') == $professeur->id) selected @endif>
                    {{ $professeur->nom }} {{ $professeur->prenom }}
                </option>
            @endforeach
        </select>
        @error('choix_professeur_2_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-5 col-md-4">
        <label for="choix_professeur_3_id" class="form-label">Choix 3 Professeur</label>
        <select name="choix_professeur_3_id" class="form-select @error('choix_professeur_3_id') is-invalid @enderror" id="choix_professeur_3_id" disabled>
            <option value="">Sélectionner un professeur</option>
            @foreach($professeurs as $professeur)
                <option value="{{ $professeur->id }}"
                    @if(($binome ?? null) && $binome->choix_professeur_3_id == $professeur->id) selected @endif
                    @if(old('choix_professeur_3_id') == $professeur->id) selected @endif>
                    {{ $professeur->nom }} {{ $professeur->prenom }}
                </option>
            @endforeach
        </select>
        @error('choix_professeur_3_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Statut d'attribution -->
    {{-- <div class="mb-3 col-md-6">
        <label for="statut_attribution" class="form-label">Statut d'attribution <span class="text-danger">*</span></label>
        <select name="statut_attribution" class="form-select @error('statut_attribution') is-invalid @enderror" id="statut_attribution" required>
            <option value="en attente" @if(($binome ?? null) && $binome->statut_attribution == 'en attente') selected @endif>En attente</option>
            <option value="attribué" @if(($binome ?? null) && $binome->statut_attribution == 'attribué') selected @endif>Attribué</option>
            <option value="refusé" @if(($binome ?? null) && $binome->statut_attribution == 'refusé') selected @endif>Refusé</option>
        </select>
        @error('statut_attribution')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div> --}}
</div>