<!-- filepath: /home/aureltchn/Documents/PROJET_AIP_2025/eneam2025/resources/views/app/enseignants/create.blade.php -->
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Création d'un enseignant
@endsection
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
    <!-- Ajouter cette ligne pour Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
@endsection

@section('content')
@component('components.breadcrumb')
@slot('title')
{{ $titlepage ?? 'Création d\'un enseignant' }}
@endslot
@slot('li_1')
{{ $title ?? 'Enseignants' }}
@endslot
@slot('route')
{{ route('enseignants.index') }}
@endslot
@slot('subtitle')
{{ $titlepage ?? 'Créer' }}
@endslot
@endcomponent

<div class="card rounded-0">
    <div class="card-header">
        <h2 class="card-title mb-0">
            <i class="ri-user-add-line me-2"></i>Création d'un nouvel enseignant
        </h2>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('enseignants.store') }}" method="post">
            @csrf
            
            <div class="py-2 row d-flex justify-content-center">

                <!-- Nom -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('nom') is-invalid @enderror" 
                           name="nom" value="{{ old('nom') }}" id="nom">
                    @error('nom')
                        <span class="text-danger">{{ $errors->first('nom') }}</span>
                    @enderror
                </div>

                <!-- Prénoms -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="prenom" class="form-label">Prénoms <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('prenom') is-invalid @enderror" 
                           name="prenom" value="{{ old('prenom') }}" id="prenom">
                    @error('prenom')
                        <span class="text-danger">{{ $errors->first('prenom') }}</span>
                    @enderror
                </div>

                <!-- Civilité -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="civilite" class="form-label">Civilité <span class="text-danger">*</span></label>
                    <select style="height: 40px; font-size: small" name="civilite" 
                            class="form-control @error('civilite') is-invalid @enderror" id="civilite">
                        <option value="">Sélectionner une civilité</option>
                        <option {{ old('civilite') == 'Monsieur' ? 'selected' : '' }} value="Monsieur">Monsieur</option>
                        <option {{ old('civilite') == 'Madame' ? 'selected' : '' }} value="Madame">Madame</option>
                        <option {{ old('civilite') == 'Docteur' ? 'selected' : '' }} value="Docteur">Docteur</option>
                        <option {{ old('civilite') == 'Professeur' ? 'selected' : '' }} value="Professeur">Professeur</option>
                    </select>
                    @error('civilite')
                        <span class="text-danger">{{ $errors->first('civilite') }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" id="email" placeholder="exemple@email.com">
                    @error('email')
                        <span class="text-danger">{{ $errors->first('email') }}</span>
                    @enderror
                </div>

                <!-- Téléphone -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="telephone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('telephone') is-invalid @enderror" 
                           name="telephone" value="{{ old('telephone') }}" id="telephone" placeholder="+229 XX XX XX XX">
                    @error('telephone')
                        <span class="text-danger">{{ $errors->first('telephone') }}</span>
                    @enderror
                </div>

                <!-- Sexe -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="sexe" class="form-label">Sexe <span class="text-danger">*</span></label>
                    <select style="height: 40px; font-size: small" name="sexe" 
                            class="form-control @error('sexe') is-invalid @enderror" id="sexe">
                        <option value="">Sélectionner le sexe</option>
                        <option {{ old('sexe') == 'Masculin' ? 'selected' : '' }} value="Masculin">Masculin</option>
                        <option {{ old('sexe') == 'Féminin' ? 'selected' : '' }} value="Féminin">Féminin</option>
                    </select>
                    @error('sexe')
                        <span class="text-danger">{{ $errors->first('sexe') }}</span>
                    @enderror
                </div>

                <!-- Profession -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="profession" class="form-label">Profession <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('profession') is-invalid @enderror" 
                           name="profession" value="{{ old('profession') }}" id="profession">
                    @error('profession')
                        <span class="text-danger">{{ $errors->first('profession') }}</span>
                    @enderror
                </div>

                <!-- Adresse -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="adresse" class="form-label">Adresse <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('adresse') is-invalid @enderror" 
                           name="adresse" value="{{ old('adresse') }}" id="adresse" placeholder="Adresse complète">
                    @error('adresse')
                        <span class="text-danger">{{ $errors->first('adresse') }}</span>
                    @enderror
                </div>

                <!-- Nationalité -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="nationalite" class="form-label">Nationalité <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('nationalite') is-invalid @enderror" 
                           name="nationalite" value="{{ old('nationalite') }}" id="nationalite" placeholder="Ex: Béninoise">
                    @error('nationalite')
                        <span class="text-danger">{{ $errors->first('nationalite') }}</span>
                    @enderror
                </div>

                <!-- Date de naissance -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="date_naissance" class="form-label">Date de naissance <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" data-provider="flatpickr" data-date-format="d/m/Y" 
                           type="text" class="form-control @error('date_naissance') is-invalid @enderror datepicker" 
                           name="date_naissance" placeholder="JJ/MM/AAAA" value="{{ old('date_naissance') }}" id="date_naissance">
                    @error('date_naissance')
                        <span class="text-danger">{{ $errors->first('date_naissance') }}</span>
                    @enderror
                </div>

                <!-- Lieu de naissance -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="lieu_naissance" class="form-label">Lieu de naissance <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('lieu_naissance') is-invalid @enderror" 
                           name="lieu_naissance" value="{{ old('lieu_naissance') }}" id="lieu_naissance">
                    @error('lieu_naissance')
                        <span class="text-danger">{{ $errors->first('lieu_naissance') }}</span>
                    @enderror
                </div>

                <!-- NPI -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="npi" class="form-label">NPI <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('npi') is-invalid @enderror" 
                           name="npi" readonly value="{{ old('npi', $npi) }}" id="npi">
                    @error('npi')
                        <span class="text-danger">{{ $errors->first('npi') }}</span>
                    @enderror
                </div>

                <!-- IFU -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="ifu" class="form-label">Numéro IFU <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('ifu') is-invalid @enderror" 
                           name="ifu" value="{{ old('ifu') }}" id="ifu">
                    @error('ifu')
                        <span class="text-danger">{{ $errors->first('ifu') }}</span>
                    @enderror
                </div>

                <!-- Banque -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="banque_id" class="form-label">Banque <span class="text-danger">*</span></label>
                    <select style="height: 40px; font-size: small" name="banque_id" 
                            class="form-control @error('banque_id') is-invalid @enderror" id="banque_id">
                        <option value="">Sélectionner une banque</option>
                        @foreach ($banques as $banque)
                            <option {{ old('banque_id') == $banque->id ? 'selected' : '' }} value="{{ $banque->id }}">
                                {{ $banque->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('banque_id')
                        <span class="text-danger">{{ $errors->first('banque_id') }}</span>
                    @enderror
                </div>

                <!-- Numéro de compte -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="compte" class="form-label">Numéro de compte <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('compte') is-invalid @enderror" 
                           name="compte" value="{{ old('compte') }}" id="compte" placeholder="Numéro de compte bancaire">
                    @error('compte')
                        <span class="text-danger">{{ $errors->first('compte') }}</span>
                    @enderror
                </div>

                <!-- Statut -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="status_id" class="form-label">Statut actuel <span class="text-danger">*</span></label>
                    <select style="height: 40px; font-size: small" name="status_id" 
                            class="form-control @error('status_id') is-invalid @enderror" id="status_id">
                        <option value="">Sélectionner un statut</option>
                        @foreach ($status as $_status)
                            <option {{ old('status_id') == $_status->id ? 'selected' : '' }} value="{{ $_status->id }}">
                                {{ $_status->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('status_id')
                        <span class="text-danger">{{ $errors->first('status_id') }}</span>
                    @enderror
                </div>

                <!-- Grade -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="grade_id" class="form-label">Grade <span class="text-danger">*</span></label>
                    <select style="height: 40px; font-size: small" name="grade_id" 
                            class="form-control @error('grade_id') is-invalid @enderror" id="grade_id">
                        <option value="">Sélectionner un grade</option>
                        @foreach ($grades as $grade)
                            <option {{ old('grade_id') == $grade->id ? 'selected' : '' }} value="{{ $grade->id }}">
                                {{ $grade->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('grade_id')
                        <span class="text-danger">{{ $errors->first('grade_id') }}</span>
                    @enderror
                </div>

                <!-- Indice -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="indice" class="form-label">Indice <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('indice') is-invalid @enderror" 
                           name="indice" value="{{ old('indice') }}" id="indice">
                    @error('indice')
                        <span class="text-danger">{{ $errors->first('indice') }}</span>
                    @enderror
                </div>

                <!-- Nombre d'enfants -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="nb_enfants" class="form-label">Nombre d'enfants <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="number" 
                           class="form-control @error('nb_enfants') is-invalid @enderror" 
                           name="nb_enfants" value="{{ old('nb_enfants', 0) }}" id="nb_enfants" min="0" max="100">
                    @error('nb_enfants')
                        <span class="text-danger">{{ $errors->first('nb_enfants') }}</span>
                    @enderror
                </div>

                <!-- Structure d'origine -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="structure_origine" class="form-label">Structure d'origine</label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('structure_origine') is-invalid @enderror" 
                           name="structure_origine" value="{{ old('structure_origine') }}" id="structure_origine">
                    @error('structure_origine')
                        <span class="text-danger">{{ $errors->first('structure_origine') }}</span>
                    @enderror
                </div>

                <!-- Corps CAMES -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="corps_cames" class="form-label">Corps actuel du CAMES</label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('corps_cames') is-invalid @enderror" 
                           name="corps_cames" value="{{ old('corps_cames') }}" id="corps_cames">
                    @error('corps_cames')
                        <span class="text-danger">{{ $errors->first('corps_cames') }}</span>
                    @enderror
                </div>

                <!-- Année inscription CAMES -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="annee_inscription_cames" class="form-label">Année d'inscription au CAMES</label>
                    <input style="height: 40px; font-size: small" type="number" 
                           class="form-control @error('annee_inscription_cames') is-invalid @enderror" 
                           name="annee_inscription_cames" value="{{ old('annee_inscription_cames') }}" 
                           id="annee_inscription_cames" min="1900" max="{{ date('Y') }}">
                    @error('annee_inscription_cames')
                        <span class="text-danger">{{ $errors->first('annee_inscription_cames') }}</span>
                    @enderror
                </div>

                <!-- Première année collaboration -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="premiere_annee_collaboration" class="form-label">Année de collaboration avec l'ENEAM</label>
                    <input style="height: 40px; font-size: small" type="number" 
                           class="form-control @error('premiere_annee_collaboration') is-invalid @enderror" 
                           name="premiere_annee_collaboration" value="{{ old('premiere_annee_collaboration') }}" 
                           id="premiere_annee_collaboration" min="1900" max="{{ date('Y') }}">
                    @error('premiere_annee_collaboration')
                        <span class="text-danger">{{ $errors->first('premiere_annee_collaboration') }}</span>
                    @enderror
                </div>

                <!-- Corps fonction publique -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="corps_fonction_publique" class="form-label">Corps actuel dans la fonction publique</label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('corps_fonction_publique') is-invalid @enderror" 
                           name="corps_fonction_publique" value="{{ old('corps_fonction_publique') }}" id="corps_fonction_publique">
                    @error('corps_fonction_publique')
                        <span class="text-danger">{{ $errors->first('corps_fonction_publique') }}</span>
                    @enderror
                </div>

                <!-- Poste administratif -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="poste_administratif" class="form-label">Poste administratif occupé</label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('poste_administratif') is-invalid @enderror" 
                           name="poste_administratif" value="{{ old('poste_administratif') }}" id="poste_administratif">
                    @error('poste_administratif')
                        <span class="text-danger">{{ $errors->first('poste_administratif') }}</span>
                    @enderror
                </div>

                <!-- Date prise de service -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="date_prise_service" class="form-label">Date de première prise de service à l'UAC</label>
                    <input style="height: 40px; font-size: small" data-provider="flatpickr" data-date-format="d/m/Y" 
                           type="text" class="form-control @error('date_prise_service') is-invalid @enderror datepicker" 
                           name="date_prise_service" value="{{ old('date_prise_service') }}" id="date_prise_service">
                    @error('date_prise_service')
                        <span class="text-danger">{{ $errors->first('date_prise_service') }}</span>
                    @enderror
                </div>

                <!-- Diplôme de recrutement -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="diplome_recrutement" class="form-label">Diplôme de recrutement</label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('diplome_recrutement') is-invalid @enderror" 
                           name="diplome_recrutement" value="{{ old('diplome_recrutement') }}" id="diplome_recrutement">
                    @error('diplome_recrutement')
                        <span class="text-danger">{{ $errors->first('diplome_recrutement') }}</span>
                    @enderror
                </div>

                <!-- Spécialité diplôme recrutement -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="specialite_diplome_recrutement" class="form-label">Spécialité du diplôme de recrutement</label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('specialite_diplome_recrutement') is-invalid @enderror" 
                           name="specialite_diplome_recrutement" value="{{ old('specialite_diplome_recrutement') }}" 
                           id="specialite_diplome_recrutement">
                    @error('specialite_diplome_recrutement')
                        <span class="text-danger">{{ $errors->first('specialite_diplome_recrutement') }}</span>
                    @enderror
                </div>

                <!-- Diplôme actuel -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="diplome_actuel" class="form-label">Diplôme actuel <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('diplome_actuel') is-invalid @enderror" 
                           name="diplome_actuel" value="{{ old('diplome_actuel') }}" id="diplome_actuel">
                    @error('diplome_actuel')
                        <span class="text-danger">{{ $errors->first('diplome_actuel') }}</span>
                    @enderror
                </div>

                <!-- Spécialité diplôme actuel -->
                <div class="mb-3 col-md-4 col-sm-6">
                    <label for="specialite_diplome_actuel" class="form-label">Spécialité du diplôme actuel <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="text" 
                           class="form-control @error('specialite_diplome_actuel') is-invalid @enderror" 
                           name="specialite_diplome_actuel" value="{{ old('specialite_diplome_actuel') }}" 
                           id="specialite_diplome_actuel">
                    @error('specialite_diplome_actuel')
                        <span class="text-danger">{{ $errors->first('specialite_diplome_actuel') }}</span>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div class="mb-3 col-md-6 col-sm-6">
                    <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input style="height: 40px; font-size: small" type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               name="password" value="{{ old('password') }}" id="password" placeholder="Minimum 8 caractères">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="ri-eye-line" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-danger">{{ $errors->first('password') }}</span>
                    @enderror
                    <small class="text-muted">Le mot de passe doit contenir au moins 8 caractères</small>
                </div>

                <!-- Confirmer mot de passe -->
                <div class="mb-3 col-md-6 col-sm-6">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                    <input style="height: 40px; font-size: small" type="password" 
                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                           name="password_confirmation" value="{{ old('password_confirmation') }}" 
                           id="password_confirmation" placeholder="Retaper le mot de passe">
                    @error('password_confirmation')
                        <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                    @enderror
                </div>

            </div>

            <!-- Boutons -->
            <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between">
                <a href="{{ route('enseignants.index') }}" class="btn btn-secondary rounded-0 btn-label waves-effect waves-light">
                    <i class="ri-arrow-left-line me-2"></i> Retour à la liste
                </a>
                <button type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light">
                    <i class="ri-check-line me-2"></i> Enregistrer
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ URL::asset('assets/js/pages/select2.init.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script>

    <script>
        // Initialize Flatpickr
        flatpickr(".datepicker", {
            enableTime: false,
            dateFormat: "d/m/Y",
            locale: "fr",
            maxDate: "today"
        });

        // Toggle password visibility
        $('#togglePassword').click(function () {
            const passwordField = $('#password');
            const icon = $('#togglePasswordIcon');

            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                icon.removeClass('ri-eye-line').addClass('ri-eye-off-line');
            } else {
                passwordField.attr('type', 'password');
                icon.removeClass('ri-eye-off-line').addClass('ri-eye-line');
            }
        });

        // Validation en temps réel du mot de passe
        $('#password_confirmation').on('keyup', function () {
            const password = $('#password').val();
            const confirmation = $(this).val();

            if (password !== confirmation && confirmation !== '') {
                $(this).addClass('is-invalid');
                $(this).next('.text-danger').remove();
                $(this).after('<span class="text-danger">Les mots de passe ne correspondent pas</span>');
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.text-danger').remove();
            }
        });
    </script>
@endsection
