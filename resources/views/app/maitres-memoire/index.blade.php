@extends('layouts.master')

@section('title')
    Attribution des maîtres mémoire
@endsection

@section('css')
<link
href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
rel="stylesheet">
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? "Maîtres mémoire" }}
        @endslot
        @slot('li_1')
            {{ $title ?? "Attribution" }}
        @endslot
        @slot('route')
            {{ route('maitres-memoire.index') }}
        @endslot
        @slot('subtitle')
            {{ $titlepage ?? "Liste" }}
        @endslot
    @endcomponent

    <div class="col">
        <div class="">
            {{-- Affichage des messages de succès ou d'erreur --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Paramètres --}}
            <div class="card">
                <form method="POST" action="{{ route('attribution.automatique') }}">
                    @csrf
                    <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                        <div class="card-title mb-0">
                            Attribution Automatisée
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-primary" style="width: 130px">
                                Lancer
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div>
                            <div class="row">
                                <x-form.select required name="departement" label="Département" :options="$departements->pluck('nom', 'id')" value="{{ $user->departement_id ?? '' }}" placeholder="-- Sélectionnez le département --" col="4"/>

                                <x-form.select required name="cycle" label="Cycle" :options="$cycles->pluck('nom', 'id')" value="{{ $cycles->first()->id ?? '' }}" placeholder="-- Sélectionnez le cycle --" col="4"/>

                                <x-form.input required col="4" name="capacite_par_enseignant" label="Capacité par enseignant"
                                    type="number" min="1" value="4" max="15" placeholder="4" />

                                <div class="mt-3 mx-3 form-check">
                                    <input type="hidden" name="tenir_compte_des_choix" value="0">
                                    <input type="checkbox" class="form-check-input @error('tenir_compte_des_choix') is-invalid @enderror"
                                        name="tenir_compte_des_choix" checked id="tenir_compte_des_choix" value="1">
                                    <label for="tenir_compte_des_choix" class="form-check-label">Tenir compte des choix des étudiants <span
                                            class="text-danger">*</span></label>

                                    @error('tenir_compte_des_choix')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Résultats d'attribution automatique --}}
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Résultats d'attribution automatique
                    </div>
                    <div class="">
                        <form method="POST" action="{{ route('attribution.valider') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary" style="width: 130px">
                                Valider Planning
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buttons-datatables" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Étudiant 1</th>
                                    <th>Étudiant 2</th>
                                    <th>Choix 1</th>
                                    <th>Choix 2</th>
                                    <th>Choix 3</th>
                                    <th>Maître attribué</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($binomes as $binome)
                                    <tr>
                                        <td>{{ $binome->etudiant1->nom }} {{ $binome->etudiant1->prenom }}</td>
                                        <td>{{ $binome->etudiant2->nom }} {{ $binome->etudiant2->prenom }}</td>
                                        <td>{{ $binome->choix_professeur_1->nom ?? 'N/A' }} {{ $binome->choix_professeur_1->prenom ?? '' }}</td>
                                        <td>{{ $binome->choix_professeur_2->nom ?? 'N/A' }} {{ $binome->choix_professeur_2->prenom ?? '' }}</td>
                                        <td>{{ $binome->choix_professeur_3->nom ?? 'N/A' }} {{ $binome->choix_professeur_3->prenom ?? '' }}</td>
                                        <td>{{ $binome->maitre_memoire_attribue->nom ?? 'Non attribué' }} {{ $binome->maitre_memoire_attribue->prenom ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Ajustements --}}
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Ajustements
                    </div>
                    <div class="">
                        <form method="POST" action="{{ route('attribution.valider') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary" style="width: 130px">
                                Valider Planning
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Étudiant 1</th>
                                    <th>Étudiant 2</th>
                                    <th>Maître actuel</th>
                                    <th>Réassigner</th>
                                    <th width="60px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($binomes as $binome)
                                    <tr>
                                        <td>{{ $binome->etudiant1->nom }} {{ $binome->etudiant1->prenom }}</td>
                                        <td>{{ $binome->etudiant2->nom }} {{ $binome->etudiant2->prenom }}</td>
                                        <td>{{ $binome->maitre_memoire_attribue->nom ?? 'Non attribué' }} {{ $binome->maitre_memoire_attribue->prenom ?? '' }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('attribution.reassigner', $binome->id) }}">
                                                @csrf
                                                <select class="form-select" name="professeur_id">
                                                    <option value="">-- Sélectionner un professeur --</option>
                                                    @foreach ($professeurs as $prof)
                                                        <option value="{{ $prof->id }}">{{ $prof->nom }} {{ $prof->prenom }}</option>
                                                    @endforeach
                                                </select>
                                        </td>
                                        <td>
                                            <button type="submit" class="btn btn-sm btn-warning">Réassigner</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>
@endsection