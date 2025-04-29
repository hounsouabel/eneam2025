<div class="row">
{{-- Champ pour le nom de la filière --}}
                    <div class="mb-3 col-lg-12"">
                        <label for="nom" class="form-label">Nom de la filière <span class="text-danger">*</span></label>
                        <input type="text" name="nom" value="{{ old('nom') }}" class="form-control @error('nom') is-invalid @enderror" id="nom" placeholder="Entrez le nom de la filière" required>
                        @error('nom')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Champ pour le code de la filière --}}
                    <div class="mb-3 col-lg-12"">
                        <label for="code" class="form-label">Code de la filière</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="form-control @error('code') is-invalid @enderror" id="code" placeholder="Entrez le code de la filière">
                        @error('code')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Champ pour le département --}}
                    <div class="mb-3 col-lg-12"">
                        <label for="departement_id" class="form-label">Département <span class="text-danger">*</span></label>
                        <select name="departement_id" id="departement_id" class="form-control @error('departement_id') is-invalid @enderror" required>
                            <option value="" disabled selected>Sélectionnez un département</option>
                            @foreach ($departements as $departement)
                                <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('departement_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
</div>
