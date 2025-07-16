@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp

@extends($layout)

@section('title')
    Nommer un responsable de classe
@endsection

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"
        type="text/css" />

    <style>
        .classe-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .classe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .classe-badge {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        /* Animation pour les cartes filtrées */
        .classe-card.hidden {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s ease;
        }

        .classe-card.visible {
            opacity: 1;
            transform: scale(1);
            transition: all 0.3s ease;
        }

        /* Message aucun résultat */
        .no-results {
            display: none;
            text-align: center;
            padding: 3rem 1rem;
        }

        /* Responsive pour le champ de recherche */
        @media (max-width: 768px) {
            .search-box {
                min-width: 250px;
                margin-top: 1rem;
            }

            .card-header .d-flex {
                flex-direction: column;
                align-items: stretch !important;
            }
        }
    </style>
@endsection




@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Tableau de bord' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Dashbord' }}
    @endslot
    @slot('route')
    {{ route('dashboard') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3">
                                <span class="avatar-title bg-primary rounded-circle fs-18">
                                    <i class="bx bx-user-check"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Sélectionner une classe</h5>
                                <p class="text-muted mb-0">Choisissez la classe pour laquelle vous souhaitez nommer un
                                    responsable</p>
                            </div>
                        </div>

                        <!-- Champ de recherche -->
                        <div class="search-box">
                            <div class="position-relative">
                                <input type="text" class="form-control" id="searchClasse"
                                    placeholder="Rechercher une classe..." autocomplete="off">
                                {{-- <i class="bx bx-search search-icon"></i> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($classes->isEmpty())
                        <div class="text-center py-5">
                            <div class="avatar-lg mx-auto mb-4">
                                <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-2">
                                    <i class="bx bx-info-circle"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">Aucune classe disponible</h5>
                            <p class="text-muted">Vous n'avez accès à aucune classe pour le moment.</p>
                        </div>
                    @else
                        <!-- Message aucun résultat de recherche -->
                        <div class="no-results text-center py-5" id="noResults" style="display: none;">
                            <div class="avatar-lg mx-auto mb-4">
                                <span class="avatar-title bg-info-subtle text-info rounded-circle fs-2">
                                    <i class="bx bx-search-alt"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">Aucune classe trouvée</h5>
                            <p class="text-muted">Aucune classe ne correspond à votre recherche "<span
                                    id="searchTermDisplay"></span>".</p>
                            <button class="btn btn-outline-primary btn-sm" onclick="clearSearch()">
                                <i class="bx bx-x me-1"></i>
                                Effacer la recherche
                            </button>
                        </div>

                        <div class="row" id="classesContainer">
                            @foreach($classes->take(8) as $classe)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4" data-nom="{{ strtolower($classe->nom) }}"
                                    data-filiere="{{ strtolower($classe->filiere->nom) }}"
                                    data-departement="{{ strtolower($classe->filiere->departement->nom) }}"
                                    data-cycle="{{ strtolower($classe->cycle->nom) }}">
                                    <div class="card classe-card h-100 border-0 shadow-sm position-relative"
                                        onclick="window.location.href='{{ route('responsable.etudiants', encryptid($classe->id)) }}'">

                                        <!-- Badge du cycle -->
                                        <span
                                            class="badge bg-{{ $classe->cycle->id == 1 ? 'primary' : ($classe->cycle->id == 2 ? 'success' : 'info') }} classe-badge">
                                            {{ $classe->cycle->nom }}
                                        </span>

                                        <div class="card-body text-center">
                                            <div class="avatar-lg mx-auto mb-3">
                                                <span class="avatar-title bg-light text-primary rounded-circle fs-1">
                                                    {{ substr($classe->nom, 0, 2) }}
                                                </span>
                                            </div>

                                            <h5 class="card-title mb-2">{{ $classe->nom }}</h5>
                                            <p class="text-muted mb-2">{{ $classe->filiere->nom }}</p>
                                            <small class="text-muted">{{ $classe->filiere->departement->nom }}</small>

                                            <!-- Indicateur de responsables -->
                                            @php
                                                $responsables = \App\Models\Etudiant::where('classe_id', $classe->id)
                                                    ->where('is_responsable', true)
                                                    /* ->where('annee_id', getAnnee()->id) */
                                                    ->get();
                                            @endphp

                                            @if($responsables->count() > 0)
                                                <div class="mt-3">
                                                    <span class="badge bg-success-subtle text-success">
                                                        <i class="bx bx-check me-1"></i>
                                                        {{ $responsables->count() }}
                                                        Responsable{{ $responsables->count() > 1 ? 's' : '' }}
                                                        nommé{{ $responsables->count() > 1 ? 's' : '' }}
                                                    </span>

                                                    <!-- Affichage compact des responsables -->
                                                    <div class="mt-2">
                                                        @foreach($responsables as $index => $responsable)
                                                            <div class="d-flex align-items-center justify-content-center mb-1">
                                                                <div class="me-2" style="width: 16px; height: 16px;">
                                                                    <span
                                                                        class="avatar-title bg-success rounded-circle text-white d-flex align-items-center justify-content-center"
                                                                        style="width: 16px; height: 16px; font-size: 10px; line-height: 1;">
                                                                        {{ $index + 1 }}
                                                                    </span>
                                                                </div>
                                                                <small class="text-muted text-center">
                                                                    {{ $responsable->nom }} {{ $responsable->prenoms }}
                                                                </small>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                    <!-- Indicateur de places disponibles -->
                                                    @if($responsables->count() < 3)
                                                        <div class="mt-2">
                                                            <small class="text-muted">
                                                                <i class="bx bx-info-circle me-1"></i>
                                                                {{ 3 - $responsables->count() }}
                                                                place{{ (3 - $responsables->count()) > 1 ? 's' : '' }}
                                                                disponible{{ (3 - $responsables->count()) > 1 ? 's' : '' }}
                                                            </small>
                                                        </div>
                                                    @else
                                                        <div class="mt-2">
                                                            <small class="text-success">
                                                                <i class="bx bx-check-circle me-1"></i>
                                                                Complet (3/3)
                                                            </small>
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="mt-3">
                                                    <span class="badge bg-warning-subtle text-warning">
                                                        <i class="bx bx-user-plus me-1"></i>
                                                        Aucun responsable
                                                    </span>
                                                    <div class="mt-2">
                                                        <small class="text-muted">
                                                            <i class="bx bx-info-circle me-1"></i>
                                                            3 places disponibles
                                                        </small>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="card-footer bg-transparent border-top-0 text-center">
                                            <small class="text-muted">
                                                <i class="bx bx-mouse me-1"></i>
                                                Cliquer pour gérer
                                            </small>
                                        </div>
                                    </div>
                                </div>

                            @endforeach
                        </div>
                        <!-- Classes cachées (initialement) -->
                        <div class="row" id="hiddenClasses" style="display: none;">
                            @foreach($classes->skip(8) as $classe)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4 classe-item hidden-initially"
                                    data-nom="{{ strtolower($classe->nom) }}" data-filiere="{{ strtolower($classe->filiere->nom) }}"
                                    data-departement="{{ strtolower($classe->filiere->departement->nom) }}"
                                    data-cycle="{{ strtolower($classe->cycle->nom) }}">
                                    <div class="card classe-card h-100 border-0 shadow-sm position-relative"
                                        onclick="window.location.href='{{ route('responsable.etudiants', encryptid($classe->id)) }}'">

                                        <!-- Badge du cycle -->
                                        <span
                                            class="badge bg-{{ $classe->cycle->id == 1 ? 'primary' : ($classe->cycle->id == 2 ? 'success' : 'info') }} classe-badge">
                                            {{ $classe->cycle->nom }}
                                        </span>

                                        <div class="card-body text-center">
                                            <div class="avatar-lg mx-auto mb-3">
                                                <span class="avatar-title bg-light text-primary rounded-circle fs-1">
                                                    {{ substr($classe->nom, 0, 2) }}
                                                </span>
                                            </div>

                                            <h5 class="card-title mb-2">{{ $classe->nom }}</h5>
                                            <p class="text-muted mb-2">{{ $classe->filiere->nom }}</p>
                                            <small class="text-muted">{{ $classe->filiere->departement->nom }}</small>

                                            <!-- Indicateur de responsables -->
                                            @php
                                                $responsables = \App\Models\Etudiant::where('classe_id', $classe->id)
                                                    ->where('is_responsable', true)
                                                    /* ->where('annee_id', getAnnee()->id) */
                                                    ->get();
                                            @endphp

                                            @if($responsables->count() > 0)
                                                <div class="mt-3">
                                                    <span class="badge bg-success-subtle text-success">
                                                        <i class="bx bx-check me-1"></i>
                                                        {{ $responsables->count() }}
                                                        Responsable{{ $responsables->count() > 1 ? 's' : '' }}
                                                        nommé{{ $responsables->count() > 1 ? 's' : '' }}
                                                    </span>

                                                    <!-- Affichage compact des responsables -->
                                                    <div class="mt-2">
                                                        @foreach($responsables as $index => $responsable)
                                                            <div class="d-flex align-items-center justify-content-center mb-1">
                                                                <div class="me-2" style="width: 16px; height: 16px;">
                                                                    <span
                                                                        class="avatar-title bg-success rounded-circle text-white d-flex align-items-center justify-content-center"
                                                                        style="width: 16px; height: 16px; font-size: 10px; line-height: 1;">
                                                                        {{ $index + 1 }}
                                                                    </span>
                                                                </div>
                                                                <small class="text-muted text-center">
                                                                    {{ $responsable->nom }} {{ $responsable->prenoms }}
                                                                </small>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                    <!-- Indicateur de places disponibles -->
                                                    @if($responsables->count() < 3)
                                                        <div class="mt-2">
                                                            <small class="text-muted">
                                                                <i class="bx bx-info-circle me-1"></i>
                                                                {{ 3 - $responsables->count() }}
                                                                place{{ (3 - $responsables->count()) > 1 ? 's' : '' }}
                                                                disponible{{ (3 - $responsables->count()) > 1 ? 's' : '' }}
                                                            </small>
                                                        </div>
                                                    @else
                                                        <div class="mt-2">
                                                            <small class="text-success">
                                                                <i class="bx bx-check-circle me-1"></i>
                                                                Complet (3/3)
                                                            </small>
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="mt-3">
                                                    <span class="badge bg-warning-subtle text-warning">
                                                        <i class="bx bx-user-plus me-1"></i>
                                                        Aucun responsable
                                                    </span>
                                                    <div class="mt-2">
                                                        <small class="text-muted">
                                                            <i class="bx bx-info-circle me-1"></i>
                                                            3 places disponibles
                                                        </small>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="card-footer bg-transparent border-top-0 text-center">
                                            <small class="text-muted">
                                                <i class="bx bx-mouse me-1"></i>
                                                Cliquer pour gérer
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Bouton "Charger plus" -->
                        @if($classes->count() > 8)
                            <div class="text-center mt-4" id="loadMoreSection">
                                <button class="btn btn-outline-primary btn-lg" id="loadMoreBtn" onclick="loadMoreClasses()">
                                    <i class="bx bx-down-arrow-alt me-2"></i>
                                    Afficher {{ min(8, $classes->count() - 8) }} classes supplémentaires
                                    <span class="badge bg-primary ms-2">{{ $classes->count() - 8 }} restantes</span>
                                </button>
                                <div class="text-muted mt-2 small">
                                    <i class="bx bx-info-circle me-1"></i>
                                    Cliquez pour voir plus de classes

                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ URL::asset('assets/js/pages/select2.min.js') }}"></script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ URL::asset('assets/js/pages/select2.min.js') }}"></script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ URL::asset('assets/js/pages/select2.min.js') }}"></script>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ URL::asset('assets/js/pages/select2.min.js') }}"></script>

    <script>
        let classesLoaded = 8; // Nombre initial de classes chargées
        const totalClasses = {{ $classes->count() }};

        $(document).ready(function() {
            console.log('Script initialisé - Classes totales:', totalClasses);
            console.log('Classes initialement chargées:', classesLoaded);

            // Fonction de recherche
            $('#searchClasse').on('input', function() {
                const searchTerm = $(this).val().toLowerCase().trim();
                filterClasses(searchTerm);
            });

            // Recherche en temps réel avec délai
            let searchTimeout;
            $('#searchClasse').on('keyup', function() {
                clearTimeout(searchTimeout);
                const searchTerm = $(this).val().toLowerCase().trim();

                searchTimeout = setTimeout(function() {
                    filterClasses(searchTerm);
                }, 300);
            });
        });

        function loadMoreClasses() {
            console.log('Fonction loadMoreClasses() appelée');
            const $hiddenClasses = $('#hiddenClasses');
            const $loadMoreSection = $('#loadMoreSection');
            const $classesContainer = $('#classesContainer');

            console.log('Classes cachées trouvées:', $hiddenClasses.children().length);

            // Animation de chargement
            $('#loadMoreBtn').html('<i class="spinner-border spinner-border-sm me-2"></i>Chargement...');

            setTimeout(() => {
                let classesAdded = 0;

                // Déplacer les classes cachées vers le conteneur principal
                $hiddenClasses.children().each(function(index) {
                    if (index < 8 && classesAdded < 8) { // Charger 8 classes à la fois
                        console.log('Déplacement de la classe:', index);
                        const $classe = $(this);

                        // Copier le contenu complet de la classe
                        $classe.removeClass('hidden-initially')
                            .hide()
                            .appendTo($classesContainer)
                            .fadeIn(500);

                        classesLoaded++;
                        classesAdded++;
                    }
                });

                console.log('Classes ajoutées:', classesAdded);
                console.log('Total classes chargées:', classesLoaded);

                // Mettre à jour le bouton
                const remaining = totalClasses - classesLoaded;
                console.log('Classes restantes:', remaining);

                if (remaining > 0) {
                    $('#loadMoreBtn').html(`
                        <i class="bx bx-down-arrow-alt me-2"></i>
                        Afficher ${Math.min(8, remaining)} classes supplémentaires
                        <span class="badge bg-primary ms-2">${remaining} restantes</span>
                    `);
                } else {
                    // Toutes les classes sont chargées
                    $('#loadMoreBtn').html(`
                        <i class="bx bx-check-circle me-2"></i>
                        Toutes les classes sont affichées
                    `).prop('disabled', true).removeClass('btn-outline-primary').addClass('btn-success');
                    
                    setTimeout(() => {
                        $loadMoreSection.fadeOut();
                    }, 2000);
                }
            }, 500);
        }

        function filterClasses(searchTerm) {
            const $classesContainer = $('#classesContainer');
            const $hiddenClasses = $('#hiddenClasses');
            const $noResults = $('#noResults');
            const $loadMoreSection = $('#loadMoreSection');
            let visibleCount = 0;

            $('#searchTermDisplay').text(searchTerm);

            if (searchTerm === '') {
                // Rétablir l'état initial au lieu de tout afficher
                resetToInitialState();
                return;
            }

            // Masquer le bouton "Charger plus" pendant la recherche
            $loadMoreSection.hide();

            // Rechercher dans TOUTES les classes (visibles et cachées)
            const allClasses = $classesContainer.find('[data-nom]').add($hiddenClasses.find('[data-nom]'));
            
            allClasses.each(function() {
                const $item = $(this);
                const nom = $item.data('nom') || '';
                const filiere = $item.data('filiere') || '';
                const departement = $item.data('departement') || '';
                const cycle = $item.data('cycle') || '';

                const isMatch = nom.includes(searchTerm) ||
                               filiere.includes(searchTerm) ||
                               departement.includes(searchTerm) ||
                               cycle.includes(searchTerm);

                if (isMatch) {
                    // Si la classe est dans la section cachée, la déplacer temporairement
                    if ($item.parent().is('#hiddenClasses')) {
                        $item.appendTo($classesContainer).addClass('temp-visible');
                    }
                    $item.show();
                    visibleCount++;
                } else {
                    $item.hide();
                }
            });

            // Afficher/masquer le message "aucun résultat"
            if (visibleCount === 0) {
                $noResults.fadeIn();
            } else {
                $noResults.hide();
            }
        }

        function clearSearch() {
            // Remettre les classes temporairement visibles dans leur section cachée
            $('.temp-visible').each(function() {
                $(this).removeClass('temp-visible').hide().appendTo($('#hiddenClasses'));
            });
            
            // Réinitialiser le champ de recherche
            $('#searchClasse').val('');
            
            // Rétablir l'affichage initial avec seulement les classes chargées
            resetToInitialState();
        }

        // Nouvelle fonction pour rétablir l'état initial
        function resetToInitialState() {
            const $classesContainer = $('#classesContainer');
            const $hiddenClasses = $('#hiddenClasses');
            const $noResults = $('#noResults');
            const $loadMoreSection = $('#loadMoreSection');
            
            // Masquer le message "aucun résultat"
            $noResults.hide();
            
            // Compter les classes actuellement dans le conteneur principal
            const currentVisible = $classesContainer.find('[data-nom]').length;
            
            // Si on a plus de classes que prévu, remettre les excédentaires dans la section cachée
            if (currentVisible > classesLoaded) {
                $classesContainer.find('[data-nom]').each(function(index) {
                    if (index >= classesLoaded) {
                        $(this).hide().appendTo($hiddenClasses);
                    }
                });
            }
            
            // Afficher seulement les classes qui devraient être visibles
            $classesContainer.find('[data-nom]').each(function(index) {
                if (index < classesLoaded) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            
            // Réafficher le bouton "Charger plus" si nécessaire
            if (totalClasses > classesLoaded) {
                $loadMoreSection.show();
                
                // Mettre à jour le texte du bouton
                const remaining = totalClasses - classesLoaded;
                $('#loadMoreBtn').html(`
                    <i class="bx bx-down-arrow-alt me-2"></i>
                    Afficher ${Math.min(8, remaining)} classes supplémentaires
                    <span class="badge bg-primary ms-2">${remaining} restantes</span>
                `).prop('disabled', false).removeClass('btn-success').addClass('btn-outline-primary');
            } else {
                $loadMoreSection.hide();
            }
        }

        // Navigation clavier
        $('#searchClasse').on('keydown', function(e) {
            if (e.key === 'Escape') {
                clearSearch();
                $(this).blur();
            }
        });
    </script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>





@endsection