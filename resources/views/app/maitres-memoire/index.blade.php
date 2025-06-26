@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Attribution des maîtres mémoire
@endsection

@section('css')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Custom Styles */

        .text-muted {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #6c757d !important;
        margin-bottom: 1.5rem;
        padding: 0.75rem 1.25rem;
        background-color: #f8f9fa;
        border-left: 4px solid #bbbbbb;
        border-radius: 0.25rem;
    }
        /* Accordion Styles */

        .accordion-button:not(. text-black-50collapsed) {
            color: #212529;
            background-color: #e7f1ff;
        }

        .accordion-button:focus text-black-50 {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .accordion-body {
            padding: 1rem;
        }

/* Style pour le fond et le texte de Select2 */
.select2-container--default .select2-selection--single {
    background-color: #ffffff; /* Couleur de fond jaune clair */
    border: 1px solid #fff3cd; /* Bordure d'avertissement */
}
/* Couleur du texte sélectionné */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #856404; /* Couleur du texte (jaune foncé) */
}
/* Couleur du placeholder */
.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #6c757d; /* Couleur du placeholder */
}
/* Style pour le menu déroulant */
.select2-container--default .select2-results__option {
    background-color: #fff; /* Fond blanc pour les options */
    color: #495057; /* Couleur du texte des options */
}
/* Fond et texte des options au survol dans Select2 */
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #ffc107 !important; /* fond warning (jaune vif) */
    color: #ffffff !important;            /* texte foncé pour bon contraste */
}
/* Style pour le champ de recherche dans Select2 */
.select2-container--default .select2-search--dropdown .select2-search__field {
    background-color: #fff3cd !important; /* Fond jaune clair */
    border: 1px solid #ffc107 !important; /* Bordure d'avertissement */
    color: #856404 !important; /* Couleur du texte (jaune foncé) */
}
/* Lorsque la barre de recherche est focus */
.select2-container--default .select2-search--dropdown .select2-search__field:focus {
    background-color: #fff3cd !important; /* Fond jaune clair */
    border-color: #ffc107 !important; /* Bordure d'avertissement */
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25) !important; /* Ombre d'avertissement */
    color: #856404 !important; /* Couleur du texte (jaune foncé) */
    outline: none !important;
}
/* Supprimer la bordure bleue par défaut */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    border: none !important; /* Supprime la bordure bleue */
}
/* Style pour le focus de la sélection */
.select2-container--default .select2-selection--single:focus {
    border-color: #ffc107 !important; /* Bordure d'avertissement */
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25) !important; /* Ombre d'avertissement */
}

    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? 'Maîtres mémoire' }}
        @endslot
        @slot('li_1')
            {{ $title ?? 'Attribution' }}
        @endslot
        @slot('route')
            {{ route('attribution.index') }}
        @endslot
        @slot('subtitle')
            {{ $titlepage ?? 'Liste' }}
        @endslot
    @endcomponent

    <div class="col">
        <div class="">
            {{-- Accordion --}}
            <div class="accordion" id="attributionAccordion">
                {{-- Paramètres --}}
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button fs-15 text-black-50" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <i class="fas fa-cog me-2"></i> Attribution Automatisée
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse show collapse" aria-labelledby="headingOne"
                        data-bs-parent="#attributionAccordion">
                        <div class="accordion-body">
                            <div class="card">
                                <form method="POST" action="{{ route('attribution.automatique') }}">
                                    @csrf
                                    <div class="card-header d-sm-flex align-items-center justify-content-between py-3">
                                        <div class="card-title mb-0">
                                            Paramètres d'attribution
                                        </div>
                                        <div class="">
                                            <button type="submit" class="btn btn-primary" style="">
                                                <i class="fas fa-play me-1"></i> Lancer l'attribution
                                            </button>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <p class="text-muted">Veuillez sélectionner le département et le cycle pour
                                            lesquels vous souhaitez attribuer les maîtres mémoire. Indiquez également
                                            la capacité par enseignant et si vous souhaitez tenir compte des choix des
                                            étudiants.</p>
                                        <div>
                                            <div class="row">
                                                <x-form.select required name="departement" label="Département"
                                                    :options="$departements->pluck('nom', 'id')" value="{{ $user->departement_id ?? '' }}"
                                                    placeholder="-- Sélectionnez le département --" col="4" />

                                                <x-form.select required name="cycle" label="Cycle" :options="$cycles->pluck('nom', 'id')"
                                                    value="{{ $cycles->first()->id ?? '' }}"
                                                    placeholder="-- Sélectionnez le cycle --" col="4" />

                                                <x-form.input required col="4" name="capacite_par_enseignant"
                                                    type="number" min="1" value="4" max="15"
                                                    label="Capacité par enseignant" placeholder="4" />

                                                <div class="form-check mx-3 mt-3">
                                                    <input type="hidden" name="tenir_compte_des_choix" value="0">
                                                    <input type="checkbox"
                                                        class="form-check-input @error('tenir_compte_des_choix') is-invalid @enderror"
                                                        name="tenir_compte_des_choix" checked id="tenir_compte_des_choix"
                                                        value="1">
                                                    <label for="tenir_compte_des_choix" class="form-check-label">Tenir
                                                        compte des choix des étudiants <span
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
                        </div>
                    </div>
                </div>

                {{-- Résultats d'attribution automatique --}}
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button fs-15 text-black-50 collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <i class="fas fa-list-alt me-2"></i> Résultats d'attribution automatique
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                        data-bs-parent="#attributionAccordion">
                        <div class="accordion-body">
                            <div class="card">
                                <div class="card-header d-sm-flex align-items-center justify-content-between py-3">
                                    <div class="card-title mb-0">
                                        Liste des attributions
                                    </div>
                                    <div class="">
                                        <form method="POST" action="{{ route('attribution.valider') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success" style="">
                                                <i class="fas fa-check me-1"></i> Valider les attributions
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Voici la liste des attributions automatiques effectuées. Vous
                                        pouvez vérifier les choix des étudiants et les maîtres mémoire qui leur ont été
                                        attribués. Assurez-vous que tout est correct avant de valider.</p>
                                    <div class="table-responsive">
                                        <table id="buttons-datatables" class="table-striped table-bordered table"
                                            style="width:100%">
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
                        </div>
                    </div>
                </div>

                {{-- Ajustements --}}
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button fs-15 text-black-50 collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <i class="fas fa-edit me-2"></i> Ajustements Manuels
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                        data-bs-parent="#attributionAccordion">
                        <div class="accordion-body">
                            <div class="card">
                                <div class="card-header d-sm-flex align-items-center justify-content-between py-3">
                                    <div class="card-title mb-0">
                                        Réassigner les maîtres de mémoire
                                    </div>
                                    <div class="">
                                        <form method="POST" action="{{ route('attribution.valider') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success" style="">
                                                <i class="fas fa-check me-1"></i> Valider les ajustements
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Dans cette section, vous pouvez réassigner les maîtres de mémoire
                                        aux étudiants. Sélectionnez un professeur dans la liste déroulante pour chaque
                                        binôme d'étudiants et cliquez sur "Réassigner" pour appliquer les changements.</p>
                                    <div class="table-responsive">
                                        <table id="example" class="table-striped table-bordered table"
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th width="100px">Étudiant 1</th>
                                                    <th width="100px">Étudiant 2</th>
                                                    <th width="100px">Maître actuel</th>
                                                    <th width="200px">Réassigner</th>
                                                    <th width="70px">Action</th>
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
                                                                <select class=" select2 mx-auto text-center" name="professeur_id" required>
                                                                    <option value="">-- Sélectionner professeur --</option>
                                                                    @foreach ($professeurs as $prof)
                                                                        <option value="{{ $prof->id }}">{{ $prof->nom }} {{ $prof->prenom }}</option>
                                                                    @endforeach
                                                                </select>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="submit" class="btn btn-sm btn-warning">
                                                                <i class="fas fa-sync-alt"></i> Réassigner
                                                            </button>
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

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        // Initialisation Select2 sur tous les selects ayant la classe select2
        $('.select2').select2({
            // theme: "classic",
            placeholder: "-- Sélectionner professeur --",
            allowClear: true,
            width: '100%' // s'adapte à la largeur du conteneur
        });
    });
</script>

@endsection
