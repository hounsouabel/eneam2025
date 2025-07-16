    <div class="row">
        <div class="mb-3 col-lg-12">
            <label for="nom" class="form-label">Nom de la session <span class="text-danger">*</span></label>
            <input name="nom" 
                   value="{{ ($session ?? null) ? $session->nom : old('nom') }}"
                   class="form-control @error('nom') is-invalid @enderror" 
                   id="nom" 
                   placeholder="Nom de la session"
                   required>
            @error('nom')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        {{-- <div class="mb-3 col-lg-12">
            <label for="date_debut_session" class="form-label">Date de début de la session</label>
            <input type="date" 
                   name="date_debut_session" 
                   value="{{ ($session ?? null) ? $session->date_debut_session : old('date_debut_session') }}"
                   class="form-control @error('date_debut_session') is-invalid @enderror" 
                   id="date_debut_session" 
                   placeholder="Date de début">
            @error('date_debut_session')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3 col-lg-12">
            <label for="date_fin_session" class="form-label">Date de fin de la session</label>
            <input type="date" 
                   name="date_fin_session" 
                   value="{{ ($session ?? null) ? $session->date_fin_session : old('date_fin_session') }}"
                   class="form-control @error('date_fin_session') is-invalid @enderror" 
                   id="date_fin_session" 
                   placeholder="Date de fin">
            @error('date_fin_session')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div> --}}

        <div class="mb-3 col-md-6">
            <label for="date_debut_depot_memoire" class="form-label">Date de début dépôt mémoire <span class="text-danger">*</span></label>
            <input type="date" 
                   name="date_debut_depot_memoire" 
                   value="{{ ($session ?? null) ? $session->date_debut_depot_memoire : old('date_debut_depot_memoire') }}"
                   class="form-control @error('date_debut_depot_memoire') is-invalid @enderror" 
                   id="date_debut_depot_memoire" 
                   placeholder="Date de début dépôt"
                   required>
            @error('date_debut_depot_memoire')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3 col-md-6">
            <label for="date_fin_depot_memoire" class="form-label">Date de fin dépôt mémoire <span class="text-danger">*</span></label>
            <input type="date" 
                   name="date_fin_depot_memoire" 
                   value="{{ ($session ?? null) ? $session->date_fin_depot_memoire : old('date_fin_depot_memoire') }}"
                   class="form-control @error('date_fin_depot_memoire') is-invalid @enderror" 
                   id="date_fin_depot_memoire" 
                   placeholder="Date de fin dépôt"
                   required>
            @error('date_fin_depot_memoire')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3 col-md-6">
            <label for="annee_id" class="form-label">Année académique</label>
            <select name="annee_id" 
                    id="annee_id" 
                    class="form-control @error('annee_id') is-invalid @enderror">
                <option value="">Sélectionner une année académique</option>
                @foreach($annees as $annee)
                    <option value="{{ $annee->id }}" 
                            {{ ($session ?? null) ? ($session->annee_id == $annee->id ? 'selected' : '') : (old('annee_id') == $annee->id ? 'selected' : '') }}>
                        {{ $annee->nom }}
                    </option>
                @endforeach
            </select>
            @error('annee_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3 col-md-6">
            <label for="cycle_id" class="form-label">Cycle <span class="text-danger">*</span></label>
            <select name="cycle_id" 
                    id="cycle_id" 
                    class="form-control @error('cycle_id') is-invalid @enderror" 
                    required>
                <option value="">Sélectionner un cycle</option>
                @foreach($cycles as $cycle)
                    <option value="{{ $cycle->id }}" 
                            {{ ($session ?? null) ? ($session->cycle_id == $cycle->id ? 'selected' : '') : (old('cycle_id') == $cycle->id ? 'selected' : '') }}>
                        {{ $cycle->nom }}
                    </option>
                @endforeach
            </select>
            @error('cycle_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>