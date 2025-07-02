@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Sauvegarde d'un contrat
@endsection
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('build/css/flatpickr.min.css')}}">
    <link href="{{ URL::asset('build/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Sauvegarder un contrat' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Contrats' }}
    @endslot
    @slot('route')
    {{ route('contrats.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

    <form action="{{ route('contrats.sauvegarder_post', ['contrat_id' => encryptid($contrat->id)]) }}" method="post"
        enctype="multipart/form-data">
        @csrf
        <div class="border card rounded-0">
            <div class="card-header" style="background-color: #e8effb !important;">
                <h2 class="card-title" style="color: #6691e7 !important;">{{ $contrat->user->nom }}
                    {{ $contrat->user->prenom }} - {{ $contrat->cycle->nom }}
                </h2>
            </div>
            @if (!contratAUnFichier($contrat->id))
                <div class="alert alert-primary alert-dismissible alert-additional fade show mb-3" role="alert">
                    <div class="alert-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="ri-alert-line fs-16 align-middle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading">Téléversement du fichier du contrat</h5>
                                <p class="mb-0">
                                    Veuillez téléverser le fichier signé du contrat. Sans ce document, le contrat ne sera pas
                                    considéré comme valide.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="alert-content">
                        <p class="mb-0">
                            Vérifiez que toutes les informations sont correctes et que les cours ont bien été programmés avant
                            de continuer.
                        </p>
                    </div>
                </div>
            @else
                <div class="alert alert-danger alert-dismissible alert-additional fade show mb-3" role="alert">
                    <div class="alert-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="ri-alert-line fs-16 align-middle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading">Remplacement du fichier du contrat</h5>
                                <p class="mb-0">
                                    Un contrat existe déjà. En ajoutant un nouveau fichier, l'ancien sera supprimé et remplacé.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="alert-content">
                        <p class="mb-0">
                            Vérifiez que le nouveau fichier est bien le contrat signé à jour.
                        </p>
                    </div>
                </div>


            @endif
            <div class="card-body">
                <div class="live-preview">
                    <div class="py-2 row">

                        <div class="col-md-4">
                            <label for="" class="form-label">Numéro du contrat</label>
                            <input required style="height: 40px; font-size: small;" type="texte" class="form-control"
                                name="numero" value="{{ $contrat->numero }}">
                        </div>
                        <div class="col-md-4">
                            <label for="" class="form-label">Date du contrat</label>
                            <input required style="height: 40px; font-size: small;" type="text"
                                value="{{ \Carbon\Carbon::parse($contrat->date_contrat)->format('d/m/Y') }}"
                                name="date_contrat" id="datepicker" class="form-control" data-provider="flatpickr"
                                data-date-format="d/m/Y">
                        </div>
                        <div class="col-md-4">
                            <label for="fichier_contrat" class="form-label">Téléverser le fichier du contrat signé
                                (PDF)</label>
                            <input type="file" class="form-control" id="fichier_contrat" name="fichier_contrat" required
                                accept=".pdf">
                        </div>
                        <br>
                        @if ($contrat->fichier)
                            <small class="text-muted mt-1 d-block">
                                Fichier actuel :
                                <a href="{{ asset('storage/contrats_fichiers/' . $contrat->fichier) }}" target="_blank">
                                    {{ $contrat->fichier }}
                                </a>
                            </small>
                        @endif

                    </div>
                    <div class="py-2 row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Liste des cours </h4>
                                </div><!-- end card header -->

                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table class="table table-borderless table-hover table-nowrap align-middle mb-0">
                                            <thead class="table-light">
                                                <tr class="text-muted">
                                                    <th scope="col" style="width: 10px;"></th>
                                                    <th scope="col">Département</th>
                                                    <th scope="col">Filière</th>
                                                    <th scope="col">Classe</th>
                                                    <th scope="col">Cycle</th>
                                                    <th scope="col">UE</th>
                                                    <th scope="col">ECUE</th>
                                                    <th scope="col">Masse</th>
                                                    <th scope="col">Date début</th>
                                                    <th scope="col">Date fin</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach (getCoursByEnseignantByCycleByUfr($contrat->user->id, $contrat->cycle_id, $contrat->ufr_id) as $cours)
                                                    @if ($cours->contrat_id && $cours->contrat_id == $contrat->id)
                                                        <tr>
                                                            <th scope="row">
                                                                <div class="form-check">
                                                                    <input class="form-check-input fs-15" type="checkbox" checked
                                                                        disabled value="{{ $cours->cours_id }}_{{ $cours->ecue }}"
                                                                        name="ecues[]">
                                                                </div>
                                                            </th>
                                                            <td>{{ rechercherClasse($cours->classe_id)->filiere->departement->nom }}
                                                            </td>
                                                            <td>{{ rechercherClasse($cours->classe_id)->filiere->code }}</td>
                                                            <td>{{ rechercherClasse($cours->classe_id)->code }}</td>
                                                            <td>{{ rechercherClasse($cours->classe_id)->cycle->nom }}</td>
                                                            <td>{{ rechercherUe($cours->ue_id)->nom }}</td>
                                                            <td>{{ rechercherEcue($cours->ecue)->nom }}</td>
                                                            <td>{{ $cours->heure_theorique }}</td>
                                                            <td>{{ $cours->date_debut ? date('d/m/Y', strtotime($cours->date_debut)) : '' }}
                                                            </td>
                                                            <td>{{ $cours->date_fin ? date('d/m/Y', strtotime($cours->date_fin)) : '' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                            <!-- end tbody -->
                                        </table><!-- end table -->
                                    </div><!-- end table responsive -->
                                </div><!-- end card body -->
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('contrats.show', ['enseignant_id' => encryptid($contrat->enseignant_id)]) }}"
                        type="button" class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                    <button type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-check-line label-icon fs-16 me-2"></i> Sauvegarder</button>

                </div>
            </div>

        </div>
    </form>
@endsection
@section('script')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ URL::asset('build/js/pages/flatpickr.min.js')}}"></script>
    <script src="{{ URL::asset('build/js/pages/flatpickr_fr.js')}}"></script>
    <script>
        flatpickr("#datepicker", {
            enableTime: false, // Enable time selection
            dateFormat: "d/m/Y", // Customize the date and time format as needed
            locale: "fr",
        });
    </script>
@endsection