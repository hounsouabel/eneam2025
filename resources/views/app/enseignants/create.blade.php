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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"
        type="text/css" />
    <!-- Ajouter cette ligne pour Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        .nav-tabs .nav-link {
            border-radius: 0;
            color: #6c757d;
        }

        .nav-tabs .nav-link.active {
            background-color: #495057;
            color: white;
            border-color: #495057;
        }

        .tab-content {
            background: #f8f9fa;
            padding: 25px;
            border: 1px solid #dee2e6;
            border-top: none;
        }
    </style>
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
        <form action="{{ route('enseignants.store') }}" method="post">
            @csrf

            @php
                // Mappe chaque champ à son onglet
                $tabMap = [
                    // identite
                    'civilite' => 'identite',
                    'nom' => 'identite',
                    'prenom' => 'identite',
                    'sexe' => 'identite',
                    'date_naissance' => 'identite',
                    'lieu_naissance' => 'identite',
                    'nationalite' => 'identite',
                    'email' => 'identite',
                    'telephone' => 'identite',
                    'adresse' => 'identite',
                    'nb_enfants' => 'identite',
                    // administratif
                    'npi' => 'administratif',
                    'ifu' => 'administratif',
                    'profession' => 'administratif',
                    'status_id' => 'administratif',
                    'grade_id' => 'administratif',
                    'indice' => 'administratif',
                    'structure_origine' => 'administratif',
                    'corps_fonction_publique' => 'administratif',
                    'poste_administratif' => 'administratif',
                    'date_prise_service' => 'administratif',
                    // academique
                    'premiere_annee_collaboration' => 'academique',
                    'annee_inscription_cames' => 'academique',
                    'corps_cames' => 'academique',
                    'diplome_recrutement' => 'academique',
                    'specialite_diplome_recrutement' => 'academique',
                    'diplome_actuel' => 'academique',
                    'specialite_diplome_actuel' => 'academique',
                    // bancaire
                    'banque_id' => 'bancaire',
                    'compte' => 'bancaire',
                    // compte utilisateur
                    /* 'password' => 'compteT',
                    'password_confirmation' => 'compteT', */
                ];
                $firstError = $errors->keys()[0] ?? null;
                $activeTab = $firstError && isset($tabMap[$firstError]) ? $tabMap[$firstError] : 'identite';
            @endphp
            <input type="hidden" id="activeTabOnError" value="{{ $activeTab }}">

            <!-- Navigation des onglets -->
            <ul class="nav nav-tabs nav-justified" id="enseignantTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="identite-tab" data-bs-toggle="tab" data-bs-target="#identite"
                        type="button" role="tab">
                        <i class="mdi mdi-account me-2"></i>Identité & <br> Contact
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="administratif-tab" data-bs-toggle="tab" data-bs-target="#administratif"
                        type="button" role="tab">
                        <i class="mdi mdi-file-document me-2"></i>Informations <br> Administratives
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="academique-tab" data-bs-toggle="tab" data-bs-target="#academique"
                        type="button" role="tab">
                        <i class="mdi mdi-school me-2"></i>Parcours <br> Académique
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="bancaire-tab" data-bs-toggle="tab" data-bs-target="#bancaire"
                        type="button" role="tab">
                        <i class="mdi mdi-bank me-2"></i>Informations <br> Bancaires
                    </button>
                </li>
                {{-- <li class="nav-item" role="presentation">
                    <button class="nav-link" id="compteT-tab" data-bs-toggle="tab" data-bs-target="#compteT"
                        type="button" role="tab">
                        <i class="mdi mdi-lock me-2"></i>Compte <br> Utilisateur
                    </button>
                </li> --}}
            </ul>

            <!-- Contenu des onglets -->
            <div class="tab-content" id="enseignantTabsContent">

                <!-- ONGLET 1: Identité & Contact -->
                <div class="tab-pane fade show active" id="identite" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="civilite" class="form-label">Civilité <span class="text-danger">*</span></label>
                            <select style="height: 40px; font-size: small" name="civilite"
                                class="form-control @error('civilite') is-invalid @enderror" id="civilite">
                                <option value="">Sélectionner une civilité</option>
                                <option {{ old('civilite') == 'Monsieur' ? 'selected' : '' }} value="Monsieur">Monsieur
                                </option>
                                <option {{ old('civilite') == 'Madame' ? 'selected' : '' }} value="Madame">Madame</option>
                                <option {{ old('civilite') == 'Docteur' ? 'selected' : '' }} value="Docteur">Docteur
                                </option>
                                <option {{ old('civilite') == 'Professeur' ? 'selected' : '' }} value="Professeur">
                                    Professeur</option>
                            </select>
                            @error('civilite')
                                <span class="text-danger">{{ $errors->first('civilite') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('nom') is-invalid @enderror" name="nom"
                                value="{{ old('nom') }}" id="nom">
                            @error('nom')
                                <span class="text-danger">{{ $errors->first('nom') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="prenom" class="form-label">Prénoms <span class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('prenom') is-invalid @enderror" name="prenom"
                                value="{{ old('prenom') }}" id="prenom">
                            @error('prenom')
                                <span class="text-danger">{{ $errors->first('prenom') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="sexe" class="form-label">Sexe <span class="text-danger">*</span></label>
                            <select style="height: 40px; font-size: small" name="sexe"
                                class="form-control @error('sexe') is-invalid @enderror" id="sexe">
                                <option value="">Sélectionner le sexe</option>
                                <option {{ old('sexe') == 'Masculin' ? 'selected' : '' }} value="Masculin">Masculin
                                </option>
                                <option {{ old('sexe') == 'Féminin' ? 'selected' : '' }} value="Féminin">Féminin</option>
                            </select>
                            @error('sexe')
                                <span class="text-danger">{{ $errors->first('sexe') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="date_naissance" class="form-label">Date de naissance <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" data-provider="flatpickr"
                                data-date-format="d/m/Y" type="text"
                                class="form-control @error('date_naissance') is-invalid @enderror datepicker"
                                name="date_naissance" placeholder="JJ/MM/AAAA" value="{{ old('date_naissance') }}"
                                id="date_naissance">
                            @error('date_naissance')
                                <span class="text-danger">{{ $errors->first('date_naissance') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="lieu_naissance" class="form-label">Lieu de naissance <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('lieu_naissance') is-invalid @enderror" name="lieu_naissance"
                                value="{{ old('lieu_naissance') }}" id="lieu_naissance">
                            @error('lieu_naissance')
                                <span class="text-danger">{{ $errors->first('lieu_naissance') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="nationalite" class="form-label">Nationalité <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('nationalite') is-invalid @enderror" name="nationalite"
                                value="{{ old('nationalite') }}" id="nationalite" placeholder="Ex: Béninoise">
                            @error('nationalite')
                                <span class="text-danger">{{ $errors->first('nationalite') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="email"
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" id="email" placeholder="exemple@email.com">
                            @error('email')
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="telephone" class="form-label">Téléphone <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('telephone') is-invalid @enderror" name="telephone"
                                value="{{ old('telephone') }}" id="telephone" placeholder="+229 XX XX XX XX">
                            @error('telephone')
                                <span class="text-danger">{{ $errors->first('telephone') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="adresse" class="form-label">Adresse <span class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('adresse') is-invalid @enderror" name="adresse"
                                value="{{ old('adresse') }}" id="adresse" placeholder="Adresse complète">
                            @error('adresse')
                                <span class="text-danger">{{ $errors->first('adresse') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="nb_enfants" class="form-label">Nombre d'enfants <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="number"
                                class="form-control @error('nb_enfants') is-invalid @enderror" name="nb_enfants"
                                value="{{ old('nb_enfants', 0) }}" id="nb_enfants" min="0" max="100">
                            @error('nb_enfants')
                                <span class="text-danger">{{ $errors->first('nb_enfants') }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ONGLET 2: Informations Administratives -->
                <div class="tab-pane fade" id="administratif" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="npi" class="form-label">NPI <span class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('npi') is-invalid @enderror" name="npi" readonly
                                value="{{ old('npi', $npi) }}" id="npi">
                            @error('npi')
                                <span class="text-danger">{{ $errors->first('npi') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="ifu" class="form-label">Numéro IFU <span class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('ifu') is-invalid @enderror" name="ifu"
                                value="{{ old('ifu') }}" id="ifu">
                            @error('ifu')
                                <span class="text-danger">{{ $errors->first('ifu') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="profession" class="form-label">Profession <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('profession') is-invalid @enderror" name="profession"
                                value="{{ old('profession') }}" id="profession">
                            @error('profession')
                                <span class="text-danger">{{ $errors->first('profession') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="status_id" class="form-label">Statut actuel <span
                                    class="text-danger">*</span></label>
                            <select style="height: 40px; font-size: small" name="status_id"
                                class="form-control @error('status_id') is-invalid @enderror" id="status_id">
                                <option value="">Sélectionner un statut</option>
                                @foreach ($status as $_status)
                                    <option {{ old('status_id') == $_status->id ? 'selected' : '' }}
                                        value="{{ $_status->id }}">{{ $_status->nom }}</option>
                                @endforeach
                            </select>
                            @error('status_id')
                                <span class="text-danger">{{ $errors->first('status_id') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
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

                        <div class="col-md-4 mb-3">
                            <label for="indice" class="form-label">Indice <span class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('indice') is-invalid @enderror" name="indice"
                                value="{{ old('indice') }}" id="indice">
                            @error('indice')
                                <span class="text-danger">{{ $errors->first('indice') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="structure_origine" class="form-label">Structure d'origine</label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('structure_origine') is-invalid @enderror"
                                name="structure_origine" value="{{ old('structure_origine') }}" id="structure_origine">
                            @error('structure_origine')
                                <span class="text-danger">{{ $errors->first('structure_origine') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="corps_fonction_publique" class="form-label">Corps actuel dans la fonction
                                publique</label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('corps_fonction_publique') is-invalid @enderror"
                                name="corps_fonction_publique" value="{{ old('corps_fonction_publique') }}"
                                id="corps_fonction_publique">
                            @error('corps_fonction_publique')
                                <span class="text-danger">{{ $errors->first('corps_fonction_publique') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="poste_administratif" class="form-label">Poste administratif occupé</label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('poste_administratif') is-invalid @enderror"
                                name="poste_administratif" value="{{ old('poste_administratif') }}"
                                id="poste_administratif">
                            @error('poste_administratif')
                                <span class="text-danger">{{ $errors->first('poste_administratif') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_prise_service" class="form-label">Date de première prise de service à
                                l'UAC</label>
                            <input style="height: 40px; font-size: small" data-provider="flatpickr"
                                data-date-format="d/m/Y" type="text"
                                class="form-control @error('date_prise_service') is-invalid @enderror datepicker"
                                name="date_prise_service" value="{{ old('date_prise_service') }}"
                                id="date_prise_service">
                            @error('date_prise_service')
                                <span class="text-danger">{{ $errors->first('date_prise_service') }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ONGLET 3: Parcours Académique -->
                <div class="tab-pane fade" id="academique" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="premiere_annee_collaboration" class="form-label">Année de collaboration avec
                                l'ENEAM</label>
                            <input style="height: 40px; font-size: small" type="number"
                                class="form-control @error('premiere_annee_collaboration') is-invalid @enderror"
                                name="premiere_annee_collaboration" value="{{ old('premiere_annee_collaboration') }}"
                                id="premiere_annee_collaboration" min="1900" max="{{ date('Y') }}">
                            @error('premiere_annee_collaboration')
                                <span class="text-danger">{{ $errors->first('premiere_annee_collaboration') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="annee_inscription_cames" class="form-label">Année d'inscription au CAMES</label>
                            <input style="height: 40px; font-size: small" type="number"
                                class="form-control @error('annee_inscription_cames') is-invalid @enderror"
                                name="annee_inscription_cames" value="{{ old('annee_inscription_cames') }}"
                                id="annee_inscription_cames" min="1900" max="{{ date('Y') }}">
                            @error('annee_inscription_cames')
                                <span class="text-danger">{{ $errors->first('annee_inscription_cames') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="corps_cames" class="form-label">Corps actuel du CAMES</label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('corps_cames') is-invalid @enderror" name="corps_cames"
                                value="{{ old('corps_cames') }}" id="corps_cames">
                            @error('corps_cames')
                                <span class="text-danger">{{ $errors->first('corps_cames') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="diplome_recrutement" class="form-label">Diplôme de recrutement</label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('diplome_recrutement') is-invalid @enderror"
                                name="diplome_recrutement" value="{{ old('diplome_recrutement') }}"
                                id="diplome_recrutement">
                            @error('diplome_recrutement')
                                <span class="text-danger">{{ $errors->first('diplome_recrutement') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="specialite_diplome_recrutement" class="form-label">Spécialité du diplôme de
                                recrutement</label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('specialite_diplome_recrutement') is-invalid @enderror"
                                name="specialite_diplome_recrutement"
                                value="{{ old('specialite_diplome_recrutement') }}" id="specialite_diplome_recrutement">
                            @error('specialite_diplome_recrutement')
                                <span class="text-danger">{{ $errors->first('specialite_diplome_recrutement') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="diplome_actuel" class="form-label">Diplôme actuel <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('diplome_actuel') is-invalid @enderror" name="diplome_actuel"
                                value="{{ old('diplome_actuel') }}" id="diplome_actuel">
                            @error('diplome_actuel')
                                <span class="text-danger">{{ $errors->first('diplome_actuel') }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="specialite_diplome_actuel" class="form-label">Spécialité du diplôme actuel <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('specialite_diplome_actuel') is-invalid @enderror"
                                name="specialite_diplome_actuel" value="{{ old('specialite_diplome_actuel') }}"
                                id="specialite_diplome_actuel">
                            @error('specialite_diplome_actuel')
                                <span class="text-danger">{{ $errors->first('specialite_diplome_actuel') }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ONGLET 4: Informations Bancaires -->
                <div class="tab-pane fade" id="bancaire" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6 mb-3">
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

                        <div class="col-md-6 mb-3">
                            <label for="compte" class="form-label">Numéro de compte <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="text"
                                class="form-control @error('compte') is-invalid @enderror" name="compte"
                                value="{{ old('compte') }}" id="compte" placeholder="Numéro de compte bancaire">
                            @error('compte')
                                <span class="text-danger">{{ $errors->first('compte') }}</span>
                            @enderror
                        </div>
                        @if(isset($departement))
                            <div class="alert alert-info">
                                <strong>Département sélectionné :</strong> {{ $departement->nom }}
                                <input type="hidden" name="departement_id" value="{{ $departement_id }}">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- ONGLET 5: Compte Utilisateur -->
                {{-- <div class="tab-pane fade" id="compteT" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <div class="alert alert-info">
                                <i class="ri-information-line me-2"></i>
                                <strong>Information:</strong> Ces informations permettront à l'enseignant de se
                                connecter au système.
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Mot de passe <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <input style="height: 40px; font-size: small" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    value="{{old('password')}}" id="password" placeholder="Minimum 8 caractères">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="ri-eye-line" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                            <span class="text-danger">{{ $errors->first('password') }}</span>
                            @enderror
                            <small class="text-muted">Le mot de passe doit contenir au moins 8 caractères</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le mot de passe <span
                                    class="text-danger">*</span></label>
                            <input style="height: 40px; font-size: small" type="password"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                name="password_confirmation" value="{{old('password_confirmation')}}"
                                id="password_confirmation" placeholder="Retaper le mot de passe">
                            @error('password_confirmation')
                            <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                            @enderror
                        </div>

                    </div>
                </div> --}}

            </div>

            <!-- Boutons de navigation et soumission -->
            <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between align-items-center">
                <div>
                    <a href="{{ route('enseignants.index') }}" class="btn btn-secondary rounded-0">
                        <i class="ri-arrow-left-line me-2"></i> Retour à la liste
                    </a>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary rounded-0" id="prevTab" style="display: none;">
                        <i class="ri-arrow-left-line me-2"></i> Précédent
                    </button>
                    <button type="button" class="btn btn-primary rounded-0" id="nextTab">
                        Suivant <i class="ri-arrow-right-line ms-2"></i>
                    </button>
                    <button type="submit" class="btn btn-success rounded-0" id="submitBtn" style="display: none;">
                        <i class="ri-check-line me-2"></i> Enregistrer
                    </button>
                </div>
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

        // Gestion des onglets avec navigation
        $(document).ready(function () {
            const tabs = ['identite', 'administratif', 'academique', 'bancaire' /* 'compteT' */];
            let currentTab = 0;

            function updateButtons() {
                $('#prevTab').toggle(currentTab > 0);
                $('#nextTab').toggle(currentTab < tabs.length - 1);
                $('#submitBtn').toggle(currentTab === tabs.length - 1);
            }

            $('#nextTab').click(function () {
                if (currentTab < tabs.length - 1) {
                    currentTab++;
                    $(`#${tabs[currentTab]}-tab`).click();
                    updateButtons();
                }
            });

            $('#prevTab').click(function () {
                if (currentTab > 0) {
                    currentTab--;
                    $(`#${tabs[currentTab]}-tab`).click();
                    updateButtons();
                }
            });

            // Activation automatique de l'onglet en erreur
            var errorTab = $('#activeTabOnError').val();
            if (errorTab && errorTab !== 'identite') {
                setTimeout(function () {
                    $('#' + errorTab + '-tab').click();
                }, 100); // petit délai pour laisser Bootstrap initialiser
            }

            // Synchroniser avec les clics directs sur les onglets
            $('.nav-link').click(function () {
                const targetId = $(this).attr('data-bs-target').replace('#', '');
                currentTab = tabs.indexOf(targetId);
                updateButtons();
            });

            updateButtons();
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection