@extends('layouts.master')
@section('title')
    {{ " Detail de l'utilisateur $user->nom $user->prenom" }}
@endsection
@section('css')
    <link href="{{ URL::asset('build/js/dropzone/dropzone.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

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

        /* Style pour l'avatar actuel */
        .current-avatar {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-top: 15px;
        }

        .current-avatar img {
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .current-avatar p {
            margin: 0;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
@endsection
@section('content')

    <div class="card rounded-0 ">
        <div class="card-header">
            <h2 class="card-title">
                {{ "$user->nom $user->prenom" }}
            </h2>
        </div>
        <div class="card-body">

            <form action="{{ route('users_.update', $user) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
            <div class="py-2 row d-flex justify-content-center">

                <div class="py-2 row d-flex justify-content-center">

                    <div class="mb-3 col-md-6">
                        <label for="basiInput" class="form-label">UFR</label>
                        <select style="height: 40px; font-size: small;" class="form-control " name="ufr_id" >
                            @foreach($universites as $universite)
                                <optgroup label="{{$universite->nom}}">
                                    @foreach($universite->ufrs as $ufr)
                                        <option {{ $ufr->id == $user->ufr_id ? 'selected' : '' }} value="{{$ufr->id}}">
                                            <span>
                                                <img src="{{$ufr->logo}}" alt="logo" height="30" width="30">
                                            </span>
                                            <span>{{$ufr->nom}}</span>
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('ufr_id')
                        <span class="text-danger"> {{ $errors->first('ufr_id') }}</span>
                        @enderror
                    </div>

                    <div class="mb-3 col-md-6">
                        <label for="basiInput" class="form-label">Rôle</label>
                        <select style="height: 40px; font-size: small;" class="form-control " name="role_id" >
                            @foreach($roles as $role)
                                <option {{ $user->hasRole($role->name) ? 'selected' : '' }} value="{{$role->id}}">
                                    <span>{{$role->name}}</span>
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')
                        <span class="text-danger"> {{ $errors->first('role_id') }}</span>
                        @enderror
                    </div>
                    <div class=" mb-3 col-md-6">
                        <label for="basiInput" class="form-label">Nom <span class="text-danger">*</span></label>
                        <input style="height: 40px; font-size: small;" type="text" placeholder="" class="form-control @error('nom') is-invalid @enderror"
                               name="nom"
                               value="{{ old('nom', $user->nom) }}" id="basiInput">
                        @error('nom')
                        <span class="text-danger"> {{ $errors->first('nom') }}</span>
                        @enderror
                    </div>
                    <div class=" mb-3  col-md-6">
                        <label for="basiInput" class="form-label">Prénoms <span class="text-danger">*</span></label>
                        <input style="height: 40px; font-size: small;" type="text" placeholder="" class="form-control @error('prenom') is-invalid @enderror"
                               name="prenom"
                               value="{{ old('prenom',$user->prenom) }}" id="basiInput">
                        @error('prenom')
                        <span class="text-danger"> {{ $errors->first('prenom') }}</span>
                        @enderror
                    </div>


                    <div class="col-md-12 mb-3 ">
                        <label for="basiInput" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" placeholder="" class="form-control @error('email') is-invalid @enderror"
                               name="email" 
                               value="{{ old('email', $user->email) }}" id="basiInput">
                        @error('email')
                        <span class="text-danger"> {{ $errors->first('email') }}</span>
                        @enderror
                    </div>
                    {{--                        <div class="col-md-6 mb-3 ">--}}
                    {{--                            <label for="basiInput" class="form-label">Mot de Passe <span--}}
                    {{--                                    class="text-danger">*</span></label>--}}
                    {{--                            <input type="password" placeholder=""--}}
                    {{--                                   class="form-control @error('password') is-invalid @enderror"--}}
                    {{--                                   name="password"--}}
                    {{--                                   value="{{ old('password') }}" id="basiInput">--}}
                    {{--                            @error('password')--}}
                    {{--                            <span class="text-danger"> {{ $errors->first('password') }}</span>--}}
                    {{--                            @enderror--}}
                    {{--                        </div>--}}

                    <div class="col-md-6 mb-3 ">
                        <label for="basiInput" class="form-label">Téléphone <span class="text-danger">*</span></label>
                        <input style="height: 40px; font-size: small;" required type="text" placeholder="60606060" 
                               class="form-control @error('telephone') is-invalid @enderror" name="telephone"
                               value="{{ old('telephone',$user->telephone) }}" id="basiInput">
                        @error('telephone')
                        <span class="text-danger"> {{ $errors->first('telephone') }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3 ">
                        <label for="basiInput" class="form-label">Sexe <span class="text-danger">*</span></label>
                        <select style="height: 40px; font-size: small;" required name="sexe" class="form-control" value="{{ old('sexe') }}" id="basiInput"
                                @error('sexe') is-invalid @enderror">
                        <option {{old('sexe', $user->sexe)== 'Masculin' ? 'selected' : ''}} value="Masculin">Masculin</option>
                        <option {{old('sexe',$user->sexe)== 'Féminin' ? 'selected' : ''}} value="Féminin">Féminin</option>
                        <option {{old('sexe',$user->sexe)== 'Autre' ? 'selected' : ''}} value="Autre">Autre</option>
                        </select>
                        @error('sexe')
                        <span class="text-danger"> {{ $errors->first('sexe') }}</span>
                        @enderror
                    </div>


                    {{--                            <label for="basiInput" class="form-label">Avatar</label>--}}
                    <div class="mb-3">
                        <label for="avatar" class="form-label">Avatar</label>
                        @error('avatar')
                            <span class="text-danger">{{ $errors->first('avatar') }}</span>
                        @enderror
                        
                        <!-- Input file caché -->
                        <input type="file" name="avatar" id="avatar-file" style="display: none;" accept="image/*">
                        
                        <!-- Dropzone comme trigger -->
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
                        
                        <!-- Afficher l'avatar actuel -->
                        @if($user->avatar)
                            <div class="mt-3">
                                <img src="{{ asset('storage/' . $user->avatar) }}" 
                                     alt="Avatar actuel" 
                                     class="img-thumbnail" 
                                     style="width: 100px; height: 100px;">
                                <p class="text-muted">Avatar actuel</p>
                            </div>
                        @endif
                    </div>


                </div>




            </div>
            <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between">
                <a href="{{ route('users_.index') }}" type="button"
                   class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                        class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>

                <button type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                        class="align-middle ri-check-line label-icon fs-16 me-2"></i> Modifier</button>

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

    <script src="{{ URL::asset('build/js/ckeditor.js') }}"></script>
    <script src="{{ URL::asset('build/js/dropzone/dropzone-min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/ecommerce-product-create.init.js') }}"></script>

    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script>
@endsection
