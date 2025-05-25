<div class="">
    <div id="default-field">
        <x-form.input col="6" name="nom" label="Nom " value="{{ $user->nom ?? '' }}" placeholder="Nom"  />
        <x-form.input col="6" name="prenom" label="Prénom(s) " value="{{ $user->prenom ?? '' }}" placeholder="Prénom(s)"
             />

        <x-form.input col="4" name="email" label="Adresse email " type="email" value="{{ $user->email ?? '' }}"
            placeholder="xx@yy.com"  />
        <x-form.input col="4" name="telephone" label="Téléphone " type="tel" value="{{ $user->telephone ?? '' }}"
            placeholder="01xxxxxxxx"  />
        <x-form.select col="4" name="sexe" label="Sexe " :options="['masculin' => 'Masculin', 'féminin' => 'Féminin']"
            value="{{ $user->sexe ?? '' }}" placeholder="-- Sélectionner le sexe --"  />

        {{-- Password --}}
        {{-- <div class="mb-3 col-lg-6">
            <label for="password" class="form-label">Mot de passe</label>
            <div class="input-group">
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" value="{{($user ?? null) ? $user->password : old('password')}}" >
                <button class="btn btn-outline" type="button" id="togglePassword">
                    👁️
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 col-lg-6">
            <label for="confirm-password" class="form-label">Confirmer mot de passe</label>
            <div class="input-group">
                <input type="confirm-password" class="form-control @error('confirm-password') is-invalid @enderror"
                    id="confirm-password" name="confirm-password"
                    value="{{($user ?? null) ? $user->password : old('confirm-password')}}" >
                <button class="btn btn-outline" type="button" id="toggleConfirmPassword">
                    👁️
                </button>
            </div>
            @error('confirm-password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div> --}}

        <div class="mb-3 col-lg-12">
            <label for="roles" class="form-label">Rôles <span class="text-danger">*</span></label>
            <select name="roles[]" id="roles" class="form-select select2" multiple >
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" {{ in_array($role->id, $selectedRoles ?? []) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            @error('roles')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
    {{-- <div class="mb-3 col-lg-12">
        <select name="roles[]" id="roles" class="form-select select2" multiple >
            @foreach ($roles as $role)
            <option value="{{ $role->id }}" {{ in_array($role->id, $selectedRoles) ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
            @endforeach
        </select>
    </div> --}}
    {{-- Champs pour les chefs de departement --}}

    <div id="chefdepartement-field">
        <div class="row">
            <x-form.select name="departement" label="Département dirigé" :options="$departements->pluck('nom', 'id')"
                value="{{ $user->departement_id ?? '' }}" placeholder="-- Sélectionnez le departement --"  />
        </div>
    </div>

    {{-- Champs pour les étudiants --}}
    <div id="etudiant-field">
        <div class="row">
            <x-form.input col="6" name="matricule" label="Matricule de l'étudiant"
                value="{{ $user->matricule ?? old('matricule') }}" placeholder="Matricule"  />
            <x-form.select col="6" name="classe" label="Classe de l'étudiant" :options="$class->pluck('nom', 'id')"
                value="{{ $user->classe ?? '' }}" placeholder="-- Sélectionnez la classe --" />

            {{-- <div class="mb-3 mx-3 form-check">
                <input type="hidden" name="est_responsable" value="0">
                <input type="checkbox" class="form-check-input @error("est_responsable") is-invalid @enderror"
                    name="est_responsable" {{ ($user ?? null) ? ($user->role === "Maitre Memoire" ? 'checked' : '') : (old('est_responsable', false) ? 'checked' : '') }} id="est_responsable" value="1">
                <label for="est_responsable" class="form-check-label">Est responsable de classe <span
                        class="text-danger">*</span></label>

                @error('est_responsable')
                    <span class="invalid-feedback"> {{ $message }} </span>
                @enderror
            </div> --}}
        </div>
    </div>

    {{-- Champs pour les enseignants --}}
    <div id="enseignant-field">
        {{-- Step 1 --}}
        <div class="step row" id="step-1">
            <div class=" mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                <hr class="flex-grow-1 m-0">
                <span class="px-3 font-italic fs-5 text-black-50 text-uppercase">1. Informations de base</span>
                <hr class="flex-grow-1 m-0">
            </div>

            <x-form.input col="3" name="npi" label="NPI" value="{{ $user->npi ?? old('npi') }}" placeholder="NPI"
                 />
            <x-form.input col="3" name="ifu" label="IFU" value="{{ $user->ifu ?? old('ifu') }}" placeholder="IFU"
                 />
            <x-form.input col="6" name="profession" label="Profession"
                value="{{ $user->profession ?? old('profession') }}" placeholder="Profession"  />

            <x-form.input col="5" name="civilite" label="Civilité" value="{{ $user->civilite ?? old('civilite') }}"
                placeholder="Civilité"  />
            <x-form.input col="5" name="nationalite" label="Nationalité"
                value="{{ $user->nationalite ?? old('nationalite') }}" placeholder="Nationalité"  />
            <x-form.input col="2" name="nb_enfants" label="Nombre d'enfants"
                value="{{ $user->nb_enfants ?? old('nb_enfants') }}" type="number" placeholder="0" />

            <x-form.input col="4" name="date_naissance" label="Date de naissance" type="date"
                value="{{ $user->date_naissance ?? old('date_naissance') }}"  />
            <x-form.input col="4" name="lieu_naissance" label="Lieu de naissance"
                value="{{ $user->lieu_naissance ?? old('lieu_naissance') }}" placeholder="Lieu de naissance"  />
            <x-form.input col="4" name="adresse" label="Adresse" value="{{ $user->adresse ?? old('adresse') }}"
                placeholder="Adresse"  />



            <div class=" mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                <hr class="flex-grow-1 m-0">
                <span class="px-3 font-italic fs-5 text-black-50 text-uppercase">2. Informations
                    professionnelles</span>
                <hr class="flex-grow-1 m-0">
            </div>


            <x-form.input col="4" name="poste_administratif" label="Poste administratif"
                value="{{ $user->poste_administratif ?? old('poste_administratif') }}" placeholder="Poste administratif"
                 />
            <x-form.input col="3" name="date_prise_service" label="Date de prise de service" type="date"
                value="{{ $user->date_prise_service ?? old('date_prise_service') }}"  />
            <x-form.input col="5" name="structure_origine" label="Structure d'origine de l'enseignant"
                value="{{ $user->structure_origine ?? old('structure_origine') }}" placeholder="Structure d'origine"
                 />

            <x-form.input col="5" name="corps_fonction_publique" label="Corps de la fonction publique"
                value="{{ $user->corps_fonction_publique ?? old('corps_fonction_publique') }}"
                placeholder="Corps fonction publique"  />
            <x-form.select col="4" name="statut" label="Statut de l'enseignant" :options="$statuses->pluck('nom', 'id')"
                value="{{ $user->status_id ?? '' }}" placeholder="-- Sélectionnez le statut --"  />
            <x-form.select col="3" name="grade" label="Grade de l'enseignant" :options="$grades->pluck('nom', 'id')"
                value="{{ $user->grade ?? '' }}" placeholder="-- Sélectionnez le grade --"  />
        </div>

        {{-- Step 2 --}}
        <div class="step row" id="step-2">
            <div class=" mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                <hr class="flex-grow-1 m-0">
                <span class="px-3 font-italic fs-5 text-black-50 text-uppercase">3. Informations bancaires</span>
                <hr class="flex-grow-1 m-0">
            </div>

            <x-form.select col="7" name="banque" label="Banque" :options="$banques->pluck('nom', 'id')"
                value="{{ $user->banque_id ?? '' }}" placeholder="-- Sélectionnez une banque --"  />
            <x-form.input col="5" name="compte" label="Numéro de compte" value="{{ $user->compte ?? old('compte') }}"
                placeholder="Compte bancaire"  />

            <div class=" mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                <hr class="flex-grow-1 m-0">
                <span class="px-3 font-italic fs-5 text-black-50 text-uppercase">4. CAMES</span>
                <hr class="flex-grow-1 m-0">
            </div>

            <x-form.input col="5" name="annee_inscription_cames" label="Année d'inscription CAMES" type="number"
                min="1900" max="2100" value="{{ $user->annee_inscription_cames ?? old('annee_inscription_cames') }}"
                placeholder="2000"  />
            <x-form.input col="7" name="corps_cames" label="Corps CAMES"
                value="{{ $user->corps_cames ?? old('corps_cames') }}" placeholder="Corps CAMES"  />
        </div>

        {{-- Step 3 --}}
        <div class="step row" id="step-3">
            <div class=" mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                <hr class="flex-grow-1 m-0">
                <span class="px-3 font-italic fs-5 text-black-50 text-uppercase">5. Diplômes & spécialités
                </span>
                <hr class="flex-grow-1 m-0">
            </div>

            <x-form.input col="6" name="diplome_recrutement" label="Diplôme de recrutement"
                value="{{ $user->diplome_recrutement ?? old('diplome_recrutement') }}" placeholder="Doctorat"
                 />
            <x-form.input col="6" name="specialite_diplome_recrutement" label="Spécialité du diplôme de recrutement"
                value="{{ $user->specialite_diplome_recrutement ?? old('specialite_diplome_recrutement') }}"
                placeholder="Spécialité"  />
            <x-form.input col="6" name="diplome_actuel" label="Diplôme actuel"
                value="{{ $user->diplome_actuel ?? old('diplome_actuel') }}" placeholder="Doctorat"  />
            <x-form.input col="6" name="specialite_diplome_actuel" label="Spécialité du diplôme actuel"
                value="{{ $user->specialite_diplome_actuel ?? old('specialite_diplome_actuel') }}"
                placeholder="Spécialité"  />
            <div class=" mt-3 mb-4 text-center d-flex align-items-center justify-content-center">
                <hr class="flex-grow-1 m-0">
                <span class="px-3 font-italic fs-5 text-black-50 text-uppercase">6. Informations
                    complémentaires</span>
                <hr class="flex-grow-1 m-0">
            </div>
            <x-form.input col="4" name="premiere_annee_collaboration" label="Première année de collaboration"
                type="number" min="1900" max="2100"
                value="{{ $user->premiere_annee_collaboration ?? old('premiere_annee_collaboration') }}"
                placeholder="2012"  />
            <x-form.input col="4" name="indice" label="Indice" value="{{ $user->indice ?? old('indice') }}"
                placeholder="Indice"  />
            <x-form.input col="4" type="number" name="limite_etudiants" label="Nombre maximal d'étudiants à charge"
                value="{{ $user->limite_etudiants ?? old('limite_etudiants') }}" placeholder="0"  />

            {{-- <div class="mb-3 mx-3 form-check">
                <input type="hidden" name="est_maitre_memoire" value="0">
                <input type="checkbox" class="form-check-input @error("est_maitre_memoire") is-invalid @enderror"
                    name="est_maitre_memoire" {{ ($user ?? null) ? ($user->role === "Maitre Mémoire" ? 'checked' : '') : (old('est_maitre_memoire', true) ? 'checked' : '') }} id="est_maitre_memoire" value="1">
                <label for="est_maitre_memoire" class="form-check-label">Est maitre mémoire <span
                        class="text-danger">*</span></label>

                @error('est_maitre_memoire')
                    <span class="invalid-feedback"> {{ $message }} </span>
                @enderror
            </div> --}}

            {{-- <div class="mb-3 mx-3 form-check">
                <input type="hidden" name="est_chef_departement" value="0">
                <input type="checkbox" class="form-check-input @error("est_chef_departement") is-invalid @enderror"
                    name="est_chef_departement" {{ ($user ?? null) ? ($user->role === "Chef Département" ? 'checked' : '') : (old('est_chef_departement', true) ? 'checked' : '') }} id="est_chef_departement" value="1">
                <label for="est_chef_departement" class="form-check-label">Est chef de département <span
                        class="text-danger">*</span></label>

                @error('est_chef_departement')
                    <span class="invalid-feedback"> {{ $message }} </span>
                @enderror
            </div> --}}
        </div>
    </div>
    {{-- Boutons de navigation --}}
    <div class="d-flex justify-content-center gap-4 mt-4" id="navigation">
        <button type="button" class="btn " style="background-color: #a2a7ac; color: white;" id="prevStep"><i
                class="mdi mdi-arrow-left"></i>
            Précédent
        </button>
        <button type="button" class="btn " style="background-color: #a2a7ac; color: white;" id="nextStep">Suivant <i
                class="mdi mdi-arrow-right"></i>
        </button>
    </div>

</div>