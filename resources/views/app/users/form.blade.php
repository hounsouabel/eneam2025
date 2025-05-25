<div class="">
    <div id="default-field" class="row">
        <x-form.input required col="6" name="nom" label="Nom " value="{{ $user->nom ?? '' }}" placeholder="Nom" />
        <x-form.input required col="6" name="prenom" label="Prénom(s) " value="{{ $user->prenom ?? '' }}"
            placeholder="Prénom(s)" />

        <x-form.input required col="4" name="email" label="Adresse email " type="email" value="{{ $user->email ?? '' }}"
            placeholder="xx@yy.com" />
        <x-form.input required col="4" name="telephone" label="Téléphone " type="tel"
            value="{{ $user->telephone ?? '' }}" placeholder="01xxxxxxxx" />
        <x-form.select required col="4" name="sexe" label="Sexe " :options="['masculin' => 'Masculin', 'féminin' => 'Féminin']" value="{{ $user->sexe ?? '' }}" placeholder="-- Sélectionner le sexe --" />

        <div class="mb-3 col-lg-4 ">
            <label for="roles" class="form-label">Rôles <span class="text-danger">*</span></label>
            <select name="roles[]" id="roles" class="form-select select2" >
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
        {{-- <div class="mb-3 col-lg-12">
            <select name="roles[]" id="roles" class="form-select select2" multiple>
                @foreach ($roles as $role)
                <option value="{{ $role->id }}" {{ in_array($role->id, $selectedRoles) ? 'selected' : '' }}>
                    {{ $role->name }}
                </option>
                @endforeach
            </select>
        </div> --}}
    </div>
    
    {{-- Champs pour les chefs de departement --}}

    <div id="chefdepartement-field">
        <div class="row">
            <x-form.select required name="departement" label="Département dirigé" :options="$departements->pluck('nom', 'id')" value="{{ $user->departement_id ?? '' }}" placeholder="-- Sélectionnez le departement --" />
        </div>
    </div>

    {{-- Champs pour les étudiants --}}
    <div id="etudiant-field" class="mb-3">
        <div class="row">
            <x-form.input required col="6" name="matricule" label="Matricule de l'étudiant"
                value="{{ $user->matricule ?? old('matricule') }}" placeholder="Matricule" />
            <x-form.select required col="6" name="classe" label="Classe de l'étudiant" :options="$class->pluck('nom', 'id')" value="{{ $user->classe ?? '' }}" placeholder="-- Sélectionnez la classe --" />
        </div>
    </div>

    {{-- Champs pour les enseignants --}}
    <div id="enseignant-field">
        <div class="step row mb-3" id="step-1">

            <x-form.input required col="4" name="poste_administratif" label="Poste administratif"
                value="{{ $user->poste_administratif ?? old('poste_administratif') }}"
                placeholder="Poste administratif" />
            <x-form.input required col="4" name="date_prise_service" label="Date de prise de service" type="date"
                value="{{ $user->date_prise_service ?? old('date_prise_service') }}" />
            <x-form.input required col="4" name="structure_origine" label="Structure d'origine de l'enseignant"
                value="{{ $user->structure_origine ?? old('structure_origine') }}" placeholder="Structure d'origine" />

            <x-form.input required col="4" name="corps_fonction_publique" label="Corps de la fonction publique"
                value="{{ $user->corps_fonction_publique ?? old('corps_fonction_publique') }}"
                placeholder="Corps fonction publique" />
            <x-form.select required col="4" name="statut" label="Statut de l'enseignant"
                :options="$statuses->pluck('nom', 'id')" value="{{ $user->status_id ?? '' }}"
                placeholder="-- Sélectionnez le statut --" />
            <x-form.select required col="4" name="grade" label="Grade de l'enseignant" :options="$grades->pluck('nom', 'id')" value="{{ $user->grade ?? '' }}" placeholder="-- Sélectionnez le grade --" />
        </div>

        <div class="">
            <button class="btn  mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#infoBox"
                aria-expanded="false" aria-controls="infoBox" style="background-color: #d4d9dd; color: white;">
                Afficher / Masquer les champs optionnels
            </button>

            <div class="collapse" id="infoBox">
                <div class="card card-body">
                    <h5 class="card-title mb-3" style="font-style: italic;">1. Identité civile</h5>
                    <div class="row mb-3">
                        <x-form.input col="4" name="npi" label="NPI" value="{{ $user->npi ?? old('npi') }}"
                            placeholder="NPI" />
                        <x-form.input col="4" name="ifu" label="IFU" value="{{ $user->ifu ?? old('ifu') }}"
                            placeholder="IFU" />
                        <x-form.input col="4" name="profession" label="Profession"
                            value="{{ $user->profession ?? old('profession') }}" placeholder="Profession" />

                        <x-form.input col="4" name="civilite" label="Civilité"
                            value="{{ $user->civilite ?? old('civilite') }}" placeholder="Civilité" />
                        <x-form.input col="4" name="nationalite" label="Nationalité"
                            value="{{ $user->nationalite ?? old('nationalite') }}" placeholder="Nationalité" />
                        <x-form.input col="4" name="nb_enfants" label="Nombre d'enfants"
                            value="{{ $user->nb_enfants ?? old('nb_enfants') }}" type="number" placeholder="0" />

                        <x-form.input col="4" name="date_naissance" label="Date de naissance" type="date"
                            value="{{ $user->date_naissance ?? old('date_naissance') }}" />
                        <x-form.input col="4" name="lieu_naissance" label="Lieu de naissance"
                            value="{{ $user->lieu_naissance ?? old('lieu_naissance') }}"
                            placeholder="Lieu de naissance" />
                        <x-form.input col="4" name="adresse" label="Adresse"
                            value="{{ $user->adresse ?? old('adresse') }}" placeholder="Adresse" />
                    </div>
                    <h5 class="card-title mb-3" style="font-style: italic;">2. Informations bancaires</h5>
                    <div class="row mb-3">
                        <x-form.select col="6" name="banque" label="Banque" :options="$banques->pluck('nom', 'id')"
                            value="{{ $user->banque_id ?? '' }}" placeholder="-- Sélectionnez une banque --" />
                        <x-form.input col="6" name="compte" label="Numéro de compte"
                            value="{{ $user->compte ?? old('compte') }}" placeholder="Compte bancaire" />
                    </div>
                    <h5 class="card-title mb-3" style="font-style: italic;">3. Cames</h5>
                    <div class="row mb-3">

                        <x-form.input col="6" name="corps_cames" label="Corps CAMES"
                            value="{{ $user->corps_cames ?? old('corps_cames') }}" placeholder="Corps CAMES" />
                        <x-form.input col="6" name="annee_inscription_cames" label="Année d'inscription CAMES"
                            type="number" min="1900" max="2100"
                            value="{{ $user->annee_inscription_cames ?? old('annee_inscription_cames') }}"
                            placeholder="2000" />
                    </div>
                    <h5 class="card-title mb-3" style="font-style: italic;">4. Diplômes</h5>
                    <div class="row mb-3">
                        <x-form.input col="6" name="diplome_recrutement" label="Diplôme de recrutement"
                            value="{{ $user->diplome_recrutement ?? old('diplome_recrutement') }}"
                            placeholder="Doctorat" />
                        <x-form.input col="6" name="specialite_diplome_recrutement"
                            label="Spécialité du diplôme de recrutement"
                            value="{{ $user->specialite_diplome_recrutement ?? old('specialite_diplome_recrutement') }}"
                            placeholder="Spécialité" />
                        <x-form.input col="6" name="diplome_actuel" label="Diplôme actuel"
                            value="{{ $user->diplome_actuel ?? old('diplome_actuel') }}" placeholder="Doctorat" />
                        <x-form.input col="6" name="specialite_diplome_actuel" label="Spécialité du diplôme actuel"
                            value="{{ $user->specialite_diplome_actuel ?? old('specialite_diplome_actuel') }}"
                            placeholder="Spécialité" />
                    </div>
                    <h5 class="card-title mb-3" style="font-style: italic;">5. Autres</h5>
                    <div class="mb-3 row">
                        <x-form.input col="4" name="premiere_annee_collaboration"
                            label="Première année de collaboration" type="number" min="1900" max="2100"
                            value="{{ $user->premiere_annee_collaboration ?? old('premiere_annee_collaboration') }}"
                            placeholder="2012" />
                        <x-form.input col="4" name="indice" label="Indice" value="{{ $user->indice ?? old('indice') }}"
                            placeholder="Indice" />
                        <x-form.input col="4" type="number" name="limite_etudiants"
                            label="Nombre maximal d'étudiants à charge"
                            value="{{ $user->limite_etudiants ?? old('limite_etudiants') }}" placeholder="0" />

                    </div>
                </div>
            </div>
        </div>

    </div>