@extends('layouts.master')
@section('title')
    Création d'un utilisateur
@endsection
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ URL::asset('build/js/dropzone/dropzone.css') }}" rel="stylesheet">

    <!-- CSS personnalisé pour la dropzone -->
    <style>
        .dropzone-wrapper {
            margin-bottom: 15px;
        }

        .dropzone-area {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            min-height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dropzone-area:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
            transform: translateY(-1px);
        }

        .dropzone-area .dz-message {
            text-align: center;
            margin: 0;
        }

        .dropzone-area .dz-message i {
            color: #6b7280;
            margin-bottom: 12px;
            display: block;
        }

        .dropzone-area:hover .dz-message i {
            color: #3b82f6;
        }

        .dropzone-area .dz-message h5 {
            color: #6b7280;
            font-size: 16px;
            font-weight: 500;
            margin: 0;
        }

        .dropzone-area:hover .dz-message h5 {
            color: #3b82f6;
        }

        .dropzone-preview {
            text-align: center;
            padding: 20px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            background-color: #f9fafb;
        }

        .dropzone-preview img {
            border-radius: 6px;
            margin-bottom: 10px;
        }

        /* Animation de pulsation pour l'icône */
        .dropzone-area:hover .dz-message i {
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

    </style>
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? "Gestion des utilisateurs" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "Utilisateurs" }}
    @endslot
    @slot('route')
    {{ route('users_.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? "Liste" }}
    @endslot
    @endcomponent

    <div class="border card rounded-0">
        <div class="card-body">
            <form action="{{ route('users_.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="py-2 row d-flex justify-content-center">

                    <div class="mb-3 col-md-12">
                        <label for="role_select" class="form-label">Rôle</label>
                        <select multiple style="height: 40px; font-size: small;" class="select2"
                            name="role_id[]" id="role_select">
                            @foreach($roles as $role)
                                @if(!in_array($role->name, ['ROLE_ETUDIANT', 'ROLE_RESPONSABLE']))
                                    <option value="{{$role->id}}" data-role-name="{{$role->name}}">
                                        <span>{{$role->display_name}}</span>
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('role_id')
                            <span class="text-danger"> {{ $errors->first('role_id') }}</span>
                        @enderror
                    </div>

                    {{-- <div style="width: 49%; margin-right: 9px;" class="mb-3 col-md-6" id="champ_ufr">
                        <label for="basiInput" class="form-label">UFR</label>
                        <select disabled style="font-size: small; height: 40px;" class="form-control " name="ufr_id" required>
                            @foreach($universites as $universite)
                                <optgroup label="{{$universite->nom}}">
                                    @foreach($universite->ufrs as $ufr)
                                        <option value="{{$ufr->id}}">
                                            <span>{{$ufr->nom}}</span>
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('ufr_id')
                            <span class="text-danger"> {{ $errors->first('ufr_id') }}</span>
                        @enderror
                    </div> --}}

                    <div style="display: none;" class="mb-3 col-md-12" id="champ_departement">
                        <label for="basiInput" class="form-label">Département</label>
                        <select  style="font-size: small; height: 40px;" class="form-control " name="departement_id" required>
                            <option value="">Sélectionner un département</option>
                            @foreach($departements as $departement)
                                <option value="{{$departement->id}}">
                                    <span>{{$departement->nom}}</span>
                                </option>
                            @endforeach
                        </select>
                        @error('departement_id')
                            <span class="text-danger"> {{ $errors->first('departement_id') }}</span>
                        @enderror
                    </div>
                
                    <!-- Formulaire normal (affiché par défaut) -->
                    <div class="row container-fluid" id="normal_form_fields">
                        <div class=" mb-3 col-md-6">
                            <label for="basiInput" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input style="font-size: small; height: 40px;" required type="text" placeholder="" class="form-control @error('nom') is-invalid @enderror" name="nom"
                                value="{{ old('nom') }}" id="basiInput">
                            @error('nom')
                                <span class="text-danger"> {{ $errors->first('nom') }}</span>
                            @enderror
                        </div>
                        <div class=" mb-3  col-md-6">
                            <label for="basiInput" class="form-label">Prénoms <span class="text-danger">*</span></label>
                            <input style="font-size: small; height: 40px;" required type="text" placeholder="" class="form-control @error('prenom') is-invalid @enderror"
                                name="prenom" value="{{ old('prenom') }}" id="basiInput">
                            @error('prenom')
                                <span class="text-danger"> {{ $errors->first('prenom') }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 ">
                            <label for="basiInput" class="form-label">Email <span class="text-danger">*</span></label>
                            <input style="font-size: small; height: 40px;" required type="email" placeholder="" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" id="basiInput">
                            @error('email')
                                <span class="text-danger"> {{ $errors->first('email') }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 ">
                            <label for="basiInput" class="form-label">Mot de Passe <span class="text-danger">*</span></label>
                            <input style="font-size: small; height: 40px;" required type="password" placeholder="" class="form-control @error('password') is-invalid @enderror"
                                name="password" value="{{ old('password') }}" id="basiInput">
                            @error('password')
                                <span class="text-danger"> {{ $errors->first('password') }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 ">
                            <label for="basiInput" class="form-label">Téléphone <span class="text-danger">*</span></label>
                            <input style="font-size: small; height: 40px;" required type="text" placeholder="60606060"
                                class="form-control @error('telephone') is-invalid @enderror" name="telephone"
                                value="{{ old('telephone') }}" id="basiInput">
                            @error('telephone')
                                <span class="text-danger"> {{ $errors->first('telephone') }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3 ">
                            <label for="basiInput" class="form-label">Sexe <span class="text-danger">*</span></label>
                            <select style="font-size: small; height: 40px;" required name="sexe" class="form-control" value="{{ old('sexe') }}" id="basiInput"
                                @error('sexe') is-invalid @enderror">
                                <option value="">Sélectionnez votre sexe</option>
                                <option {{old('sexe') == 'Masculin' ? 'selected' : ''}} value="Masculin">Masculin</option>
                                <option {{old('sexe') == 'Féminin' ? 'selected' : ''}} value="Féminin">Féminin</option>
                                <option {{old('sexe') == 'Autre' ? 'selected' : ''}} value="Autre">Autre</option>
                            </select>
                            @error('sexe')
                                <span class="text-danger"> {{ $errors->first('sexe') }}</span>
                            @enderror
                        </div>
                
                        <!-- Avatar -->
                        <div class="mb-3">
                            <label for="avatar" class="form-label">Avatar</label>
                            @error('avatar')
                                <span class="text-danger">{{ $errors->first('avatar') }}</span>
                            @enderror
                            
                            <input type="file" name="avatar" id="avatar-file" style="display: none;" accept="image/*">
                            
                            <div class="dropzone-wrapper" id="avatar-dropzone-wrapper">
                                <div class="dropzone-preview" id="avatar-preview" style="display: none;">
                                    <img id="preview-image" src="" style="width: 100px; height: 100px;" class="img-thumbnail">
                                    <button type="button" id="remove-image" class="btn btn-sm btn-danger">Supprimer</button>
                                </div>
                                
                                <div class="dropzone-area" id="dropzone-area" onclick="document.getElementById('avatar-file').click()">
                                    <div class="dz-message">
                                        <i class="display-4 text-muted ri-upload-cloud-2-fill"></i>
                                        <h5>Cliquer pour sélectionner une image</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Formulaire NPI pour enseignants (caché par défaut) -->
                    <div id="npi_form_fields" style="display: none;">
                        <div class="col-md-12">
                            <div class="py-2 row d-flex justify-content-center">
                                <div class="mb-3 col-md-12">
                                    <label for="npi_input" class="form-label">NPI</label>
                                    <input style="font-size: small" type="text" style="font-size: medium" class="form-control @error('npi') is-invalid @enderror" name="npi"
                                        value="{{ old('npi') }}" id="npi_input">
                                    @error('npi')
                                        <span class="text-danger"> {{ $errors->first('npi') }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                
                </div>
                
                <!-- Boutons de navigation (adaptés selon le formulaire) -->
                <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between">
                    <a href="{{ route('users_.index') }}" type="button"
                        class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                
                    <!-- Bouton pour formulaire normal -->
                    <button type="submit" id="normal_submit_btn" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-check-line label-icon fs-16 me-2"></i> Enregistrer</button>
                
                    <!-- Bouton pour recherche NPI (caché par défaut) -->
                    <button type="button" id="npi_search_btn" style="display: none;" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-search-line label-icon fs-16 me-2"></i> Rechercher</button>
                </div>


            </form>

        </div>
    </div>
@endsection

@section('script')
    <!--jquery cdn-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!--select2 cdn-->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ URL::asset('assets/js/pages/select2.init.js') }}"></script>

    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!--select2 cdn-->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>

    <script>
        $(document).ready(function () {
            // Initialiser Select2 pour la sélection multiple des rôles
            $('#role_select').select2({
                placeholder: "Sélectionnez un ou plusieurs rôles",
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function () {
                        return "Aucun résultat trouvé";
                    },
                    searching: function () {
                        return "Recherche en cours...";
                    }
                }
            });

            // Forcer la hauteur après l'initialisation
            $('.select2-selection--multiple').css({
                'min-height': '40px',
                'height': 'auto',
                'font-size': 'small',
                'padding-top': '4px',
            });
        });
    </script>

    <script>
    $(document).ready(function() {
        // Gérer le changement de rôle
        $('#role_select').on('change', function() {
            // Récupérer toutes les options sélectionnées
            const selectedOptions = $(this).find('option:selected');
            let hasTeacherRole = false;
            let hasCDRole = false;
            
            // Vérifier si ROLE_ENSEIGNANT est parmi les rôles sélectionnés
            selectedOptions.each(function() {
                const roleName = $(this).data('role-name');
                if (roleName === 'ROLE_ENSEIGNANT') {
                    hasTeacherRole = true;
                    return false; // Sortir de la boucle each()
                }
            });
            // Vérifier si ROLE_CD est parmi les rôles sélectionnés
            selectedOptions.each(function() {
                const roleName = $(this).data('role-name');
                if (roleName === 'ROLE_CD') {
                    hasCDRole = true;
                    return false; // Sortir de la boucle each()
                }
            });
            
            // Alternative plus simple avec les valeurs textuelles
            // const selectedTexts = selectedOptions.map(function() {
            //     return $(this).text().trim();
            // }).get();
            // const hasTeacherRole = selectedTexts.includes('Enseignant');
            
            if (hasTeacherRole) {
                // Afficher le formulaire NPI et cacher le formulaire normal
                $('#normal_form_fields').hide();
                $('#npi_form_fields').show();
                $('#normal_submit_btn').hide();
                $('#npi_search_btn').show();
                
                // Changer l'action du formulaire
                $('form').attr('action', '{{ route("find-by-npi") }}');
            } else {
                // Afficher le formulaire normal et cacher le formulaire NPI
                $('#normal_form_fields').show();
                $('#npi_form_fields').hide();
                $('#normal_submit_btn').show();
                $('#npi_search_btn').hide();
                
                // Remettre l'action du formulaire normale
                $('form').attr('action', '{{ route("users_.store") }}');
            }

            if(hasCDRole) {
                // Afficher le champ département
                $('#champ_departement').show();
            } else {
                // Cacher le champ département
                $('#champ_departement').hide();
            }
        });
    
        // Gérer le clic sur le bouton de recherche NPI
        $('#npi_search_btn').on('click', function() {
            const npi = $('#npi_input').val().trim();
            
            if (!npi) {
                alert('Veuillez entrer un NPI');
                return;
            }

            // Récupérer l'ID du département s'il est sélectionné
            const departementId = $('#champ_departement select[name="departement_id"]').val();
        
            // Ajouter l'ID du département au formulaire si sélectionné
            if (departementId) {
                // Créer un champ caché pour le département
                if ($('#hidden_departement_id').length === 0) {
                    $('<input>').attr({
                        type: 'hidden',
                        id: 'hidden_departement_id',
                        name: 'departement_id',
                        value: departementId
                    }).appendTo('#npi_form_fields');
                } else {
                    $('#hidden_departement_id').val(departementId);
                }
            }
            
            // Soumettre le formulaire pour la recherche NPI
            $('form').submit();
        });
    });
    </script>

    <script>
        document.getElementById('avatar-file').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                    document.getElementById('avatar-preview').style.display = 'block';
                    document.getElementById('dropzone-area').style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
        
        document.getElementById('remove-image').addEventListener('click', function() {
            document.getElementById('avatar-file').value = '';
            document.getElementById('avatar-preview').style.display = 'none';
            document.getElementById('dropzone-area').style.display = 'block';
        });
    </script>


    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    <script src="{{ URL::asset('build/js/ckeditor.js') }}"></script>

    <script src="{{ URL::asset('build/js/dropzone/dropzone-min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/ecommerce-product-create.init.js') }}"></script>

@endsection