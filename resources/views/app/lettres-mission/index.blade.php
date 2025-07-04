@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp

@extends($layout)

@section('title')
    Lettres de mission
@endsection

@section('css')
    <style>
        

        /* Animation pour les cartes filtrées */
        .enseignant-card.hidden {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s ease;
        }

        .enseignant-card.visible {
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
    <style>
        /* Carte enseignant simple et propre */
        .enseignant-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-radius: 0.75rem !important;
        }
    
        .enseignant-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }
    
        /* Statistiques compactes */
        .bg-primary-subtle, .bg-success-subtle {
            border: 1px solid rgba(var(--bs-primary-rgb), 0.1);
        }
    
        /* Animation pour les cartes filtrées */
        .enseignant-card.hidden {
            opacity: 0;
            transform: scale(0.95);
            transition: all 0.3s ease;
        }
    
        .enseignant-card.visible {
            opacity: 1;
            transform: scale(1);
            transition: all 0.3s ease;
        }
    
        /* Responsive */
        @media (max-width: 768px) {
            .enseignant-card:hover {
                transform: none;
            }
        }
    </style>
@endsection

@section('content')
    <!-- En-tête avec breadcrumb -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between position-relative overflow-hidden rounded-4 p-4 mb-4" 
             style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 120px;">
            
            <!-- Éléments décoratifs en arrière-plan -->
            <div class="position-absolute top-0 end-0 opacity-10">
                <i class="ri-file-text-line" style="font-size: 7rem; transform: rotate(15deg); margin-top: -2rem; margin-right: -2rem;"></i>
            </div>
            
            
            <!-- Contenu principal -->
            <div class="d-flex align-items-center position-relative z-1">
                
                <div>
                    <h3 class="mb-2 text-white fw-bold d-flex align-items-center">
                        <span>Lettres de mission</span>
                        <span class="badge bg-white bg-opacity-20 text-primary ms-3 fs-12">
                            <i class="ri-user-line me-1"></i>
                            {{ $enseignants->count() }} enseignants
                        </span>
                    </h3>
                    <p class="text-white-50 mb-0 fs-15">
                        <i class="ri-building-line me-2"></i>
                        Générer et télécharger les lettres de mission officielles
                    </p>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-success bg-opacity-20 text-white me-2">
                            <i class="ri-check-line me-1"></i>
                            Documents officiels
                        </span>
                        <span class="badge bg-info bg-opacity-20 text-white">
                            <i class="ri-download-line me-1"></i>
                            Téléchargement PDF
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Breadcrumb modernisé -->
            <div class="page-title-right position-relative z-1">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 bg-white bg-opacity-10 backdrop-blur rounded-pill px-3 py-2">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" 
                               class="text-white text-decoration-none d-flex align-items-center hover-opacity-75 transition-all">
                                <i class="ri-dashboard-line me-1 fs-14"></i>
                                <span class="fs-13">Tableau de bord</span>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <i class="ri-arrow-right-s-line text-white-50 mx-1"></i>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <span class="text-white d-flex align-items-center fs-13">
                                <i class="ri-file-text-line me-1 fs-14"></i>
                                Lettres de mission
                            </span>
                        </li>
                    </ol>
                </nav>
                
                <!-- Actions rapides -->
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-sm btn-light btn-icon" 
                            data-bs-toggle="tooltip" 
                            data-bs-placement="bottom" 
                            title="Aide">
                        <i class="ri-question-line"></i>
                    </button>
                    <button class="btn btn-sm btn-light btn-icon" 
                            data-bs-toggle="tooltip" 
                            data-bs-placement="bottom" 
                            title="Paramètres">
                        <i class="ri-settings-3-line"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

    

    <!-- Liste des enseignants -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3">
                                <span class="avatar-title bg-primary rounded-circle fs-18">
                                    <i class="bx bx-user-check"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Sélectionner un enseignant</h5>
                                <p class="text-muted mb-0">Choisissez l'enseignant pour générer sa lettre de mission</p>
                            </div>
                        </div>
                        
                        <!-- Champ de recherche -->
                        <div class="search-box">
                            <div class="position-relative">
                                <input type="text" class="form-control" id="searchEnseignant" placeholder="Rechercher un enseignant..." autocomplete="off">
                                {{-- <i class="bx bx-search search-icon"></i> --}}
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    @if($enseignants->isEmpty())
                        <div class="text-center py-5">
                            <div class="avatar-lg mx-auto mb-4">
                                <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-2">
                                    <i class="bx bx-info-circle"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">Aucun enseignant disponible</h5>
                            <p class="text-muted">Vous n'avez accès à aucun enseignant pour le moment.</p>
                        </div>
                    @else
                        <!-- Message aucun résultat de recherche -->
                        <div class="no-results text-center py-5" id="noResults" style="display: none;">
                            <div class="avatar-lg mx-auto mb-4">
                                <span class="avatar-title bg-info-subtle text-info rounded-circle fs-2">
                                    <i class="bx bx-search-alt"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">Aucun enseignant trouvé</h5>
                            <p class="text-muted">Aucun enseignant ne correspond à votre recherche "<span id="searchTermDisplay"></span>".</p>
                            <button class="btn btn-outline-primary btn-sm" onclick="clearSearch()">
                                <i class="bx bx-x me-1"></i>
                                Effacer la recherche
                            </button>
                        </div>

                        <!-- Enseignants visibles initialement -->
                        <div class="row" id="enseignantsContainer">
                            @foreach($enseignants->take(6) as $enseignant)
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-4 enseignant-item" 
                                     data-nom="{{ strtolower($enseignant->nom) }}"
                                     data-prenom="{{ strtolower($enseignant->prenom) }}"
                                     data-email="{{ strtolower($enseignant->email) }}"
                                     data-profession="{{ strtolower($enseignant->profession ?? '') }}">
                                    
                                     <div class="card enseignant-card h-100 border-0 shadow-sm">
                                        <div class="card-body text-center p-4">
                                            <!-- Avatar -->
                                            <div class="avatar-lg mx-auto mb-3">
                                                @php
                                                    $nom_complet = trim(($enseignant->prenom ?? '') . ' ' . ($enseignant->nom ?? ''));
                                                    $nom_complet = $nom_complet ?: 'Enseignant';
                                                    $nom_encoded = urlencode($nom_complet);

                                                    // Variations de bleu basées sur l'ID de l'enseignant
                                                    $bleus_degrade = [
                                                        '667eea',    // Bleu violet original
                                                        '4f46e5',    // Indigo
                                                        '3b82f6',    // Bleu
                                                        '0ea5e9',    // Bleu ciel
                                                        '06b6d4',    // Cyan
                                                        '0891b2',    // Bleu canard
                                                        '0e7490',    // Bleu sarcelle
                                                        '155e75',    // Bleu pétrole
                                                        '164e63',    // Bleu profond
                                                        '1e3a8a',    // Bleu royal foncé
                                                        '581c87',    // Violet bleu
                                                    ];
                                                    
                                                    // Sélection basée sur la première lettre du nom pour plus de logique
                                                    $premiere_lettre = strtoupper(substr($enseignant->nom ?? 'A', 0, 1));
                                                    $index_couleur = (ord($premiere_lettre) - ord('A')) % count($bleus_degrade);
                                                    $couleur_avatar = $bleus_degrade[$index_couleur];
                                                @endphp
                                                <img class="rounded-circle shadow-sm" 
                                                src="{{ $enseignant->avatar ? asset('storage/' . $enseignant->avatar) : "https://ui-avatars.com/api/?name={$nom_encoded}&background={$couleur_avatar}&color=ffffff&size=85&font-size=0.4" }}"
                                                alt="Avatar de {{ $nom_complet }}" 
                                                style="width: 85px; height: 85px; object-fit: cover; border: 3px solid #f8f9fa;">
                                            </div>
                                    
                                            <!-- Informations enseignant -->
                                            <h5 class="card-title mb-1 fw-semibold text-dark">
                                                {{ $enseignant->prenom ?? '' }} {{ $enseignant->nom ?? '' }}
                                            </h5>
                                            
                                            @if($enseignant->profession)
                                                <p class="text-muted mb-2 fw-medium">{{ $enseignant->profession }}</p>
                                            @endif
                                            
                                            <p class="text-muted small mb-3">
                                                <i class="ri-mail-line me-1"></i>
                                                {{ $enseignant->email }}
                                            </p>
                                    
                                            <!-- Statistiques -->
                                            <div class="row g-2 mb-4">
                                                <div class="col-6">
                                                    <div class="bg-primary-subtle rounded-2 py-2">
                                                        <div class="fw-bold text-primary fs-14">{{ $enseignant->contrats_count }}</div>
                                                        <small class="text-muted">Contrats</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="bg-success-subtle rounded-2 py-2">
                                                        <div class="fw-bold text-success fs-14">{{ $enseignant->programmations_count }}</div>
                                                        <small class="text-muted">Cours</small>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <!-- Bouton d'action -->
                                            <div class="d-grid">
                                                <a href="{{ route('lettres-mission.generer', encryptid($enseignant->id)) }}" 
                                                   class="btn btn-primary btn-md fw-medium">
                                                    <i class="ri-download-line me-2"></i>
                                                    Télécharger lettre de mission
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Enseignants cachés (initialement) -->
                        <div class="row" id="hiddenEnseignants" style="display: none;">
                            @foreach($enseignants->skip(6) as $enseignant)
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-4 enseignant-item hidden-initially" 
                                     data-nom="{{ strtolower($enseignant->nom) }}"
                                     data-prenom="{{ strtolower($enseignant->prenom) }}"
                                     data-email="{{ strtolower($enseignant->email) }}"
                                     data-profession="{{ strtolower($enseignant->profession ?? '') }}">
                                    
                                     <div class="card enseignant-card h-100 border-0 shadow-sm">
                                        <div class="card-body text-center p-4">
                                            <!-- Avatar -->
                                            <div class="avatar-lg mx-auto mb-3">
                                                @php
                                                    $nom_complet = trim(($enseignant->prenom ?? '') . ' ' . ($enseignant->nom ?? ''));
                                                    $nom_complet = $nom_complet ?: 'Enseignant';
                                                    $nom_encoded = urlencode($nom_complet);

                                                    // Variations de bleu basées sur l'ID de l'enseignant
                                                    $bleus_degrade = [
                                                        '667eea',    // Bleu violet original
                                                        '4f46e5',    // Indigo
                                                        '3b82f6',    // Bleu
                                                        '0ea5e9',    // Bleu ciel
                                                        '06b6d4',    // Cyan
                                                        '0891b2',    // Bleu canard
                                                        '0e7490',    // Bleu sarcelle
                                                        '155e75',    // Bleu pétrole
                                                        '164e63',    // Bleu profond
                                                        '1e3a8a',    // Bleu royal foncé
                                                        '581c87',    // Violet bleu
                                                    ];
                                                    
                                                    // Sélection basée sur la première lettre du nom pour plus de logique
                                                    $premiere_lettre = strtoupper(substr($enseignant->nom ?? 'A', 0, 1));
                                                    $index_couleur = (ord($premiere_lettre) - ord('A')) % count($bleus_degrade);
                                                    $couleur_avatar = $bleus_degrade[$index_couleur];
                                                @endphp
                                                <img class="rounded-circle shadow-sm" 
                                                src="{{ $enseignant->avatar ? asset('storage/' . $enseignant->avatar) : "https://ui-avatars.com/api/?name={$nom_encoded}&background={$couleur_avatar}&color=ffffff&size=85&font-size=0.4" }}"
                                                alt="Avatar de {{ $nom_complet }}" 
                                                style="width: 85px; height: 85px; object-fit: cover; border: 3px solid #f8f9fa;">
                                            </div>
                                    
                                            <!-- Informations enseignant -->
                                            <h5 class="card-title mb-1 fw-semibold text-dark">
                                                {{ $enseignant->prenom ?? '' }} {{ $enseignant->nom ?? '' }}
                                            </h5>
                                            
                                            @if($enseignant->profession)
                                                <p class="text-muted mb-2 fw-medium">{{ $enseignant->profession }}</p>
                                            @endif
                                            
                                            <p class="text-muted small mb-3">
                                                <i class="ri-mail-line me-1"></i>
                                                {{ $enseignant->email }}
                                            </p>
                                    
                                            <!-- Statistiques -->
                                            <div class="row g-2 mb-4">
                                                <div class="col-6">
                                                    <div class="bg-primary-subtle rounded-2 py-2">
                                                        <div class="fw-bold text-primary fs-14">{{ $enseignant->contrats_count }}</div>
                                                        <small class="text-muted">Contrats</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="bg-success-subtle rounded-2 py-2">
                                                        <div class="fw-bold text-success fs-14">{{ $enseignant->programmations_count }}</div>
                                                        <small class="text-muted">Cours</small>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <!-- Bouton d'action -->
                                            <div class="d-grid">
                                                <a href="{{ route('lettres-mission.generer', encryptid($enseignant->id)) }}" 
                                                   class="btn btn-primary btn-md fw-medium">
                                                    <i class="ri-download-line me-2"></i>
                                                    Télécharger lettre de mission
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Bouton "Charger plus" -->
                        @if($enseignants->count() > 6)
                            <div class="text-center mt-4" id="loadMoreSection">
                                <button class="btn btn-outline-primary btn-lg" id="loadMoreBtn" onclick="loadMoreEnseignants()">
                                    <i class="bx bx-down-arrow-alt me-2"></i>
                                    Afficher {{ min(6, $enseignants->count() - 6) }} enseignants supplémentaires
                                    <span class="badge bg-primary ms-2">{{ $enseignants->count() - 6 }} restants</span>
                                </button>
                                <div class="text-muted mt-2 small">
                                    <i class="bx bx-info-circle me-1"></i>
                                    Cliquez pour voir plus d'enseignants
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

    <script>
        let enseignantsLoaded = 6; // Nombre initial d'enseignants chargés
        const totalEnseignants = {{ $enseignants->count() }};

        $(document).ready(function() {
            console.log('Script initialisé - Enseignants totaux:', totalEnseignants);
            console.log('Enseignants initialement chargés:', enseignantsLoaded);

            // Fonction de recherche
            $('#searchEnseignant').on('input', function() {
                const searchTerm = $(this).val().toLowerCase().trim();
                filterEnseignants(searchTerm);
            });

            // Recherche en temps réel avec délai
            let searchTimeout;
            $('#searchEnseignant').on('keyup', function() {
                clearTimeout(searchTimeout);
                const searchTerm = $(this).val().toLowerCase().trim();

                searchTimeout = setTimeout(function() {
                    filterEnseignants(searchTerm);
                }, 300);
            });
        });

        function loadMoreEnseignants() {
            console.log('Fonction loadMoreEnseignants() appelée');
            const $hiddenEnseignants = $('#hiddenEnseignants');
            const $loadMoreSection = $('#loadMoreSection');
            const $enseignantsContainer = $('#enseignantsContainer');

            console.log('Enseignants cachés trouvés:', $hiddenEnseignants.children().length);

            // Animation de chargement
            $('#loadMoreBtn').html('<i class="spinner-border spinner-border-sm me-2"></i>Chargement...');

            setTimeout(() => {
                let enseignantsAdded = 0;

                // Déplacer les enseignants cachés vers le conteneur principal
                $hiddenEnseignants.children().each(function(index) {
                    if (index < 6 && enseignantsAdded < 6) { // Charger 6 enseignants à la fois
                        console.log('Déplacement de l\'enseignant:', index);
                        const $enseignant = $(this);

                        // Copier le contenu complet de l'enseignant
                        $enseignant.removeClass('hidden-initially')
                            .hide()
                            .appendTo($enseignantsContainer)
                            .fadeIn(500);

                        enseignantsLoaded++;
                        enseignantsAdded++;
                    }
                });

                console.log('Enseignants ajoutés:', enseignantsAdded);
                console.log('Total enseignants chargés:', enseignantsLoaded);

                // Mettre à jour le bouton
                const remaining = totalEnseignants - enseignantsLoaded;
                console.log('Enseignants restants:', remaining);

                if (remaining > 0) {
                    $('#loadMoreBtn').html(`
                        <i class="bx bx-down-arrow-alt me-2"></i>
                        Afficher ${Math.min(6, remaining)} enseignants supplémentaires
                        <span class="badge bg-primary ms-2">${remaining} restants</span>
                    `);
                } else {
                    // Tous les enseignants sont chargés
                    $('#loadMoreBtn').html(`
                        <i class="bx bx-check-circle me-2"></i>
                        Tous les enseignants sont affichés
                    `).prop('disabled', true).removeClass('btn-outline-primary').addClass('btn-success');
                    
                    setTimeout(() => {
                        $loadMoreSection.fadeOut();
                    }, 2000);
                }
            }, 500);
        }

        function filterEnseignants(searchTerm) {
    const $enseignantsContainer = $('#enseignantsContainer');
    const $hiddenEnseignants = $('#hiddenEnseignants');
    const $noResults = $('#noResults');
    const $loadMoreSection = $('#loadMoreSection');
    let visibleCount = 0;

    $('#searchTermDisplay').text(searchTerm);

    if (searchTerm === '') {
        // Réinitialiser l'affichage
        $enseignantsContainer.find('.enseignant-item').show();
        $hiddenEnseignants.find('.enseignant-item').hide();
        $noResults.hide();

        // Réafficher le bouton si nécessaire
        if (totalEnseignants > enseignantsLoaded) {
            $loadMoreSection.show();
        }
        return;
    }

    // Masquer le bouton "Charger plus" pendant la recherche
    $loadMoreSection.hide();

    // Rechercher dans TOUS les enseignants (visibles et cachés)
    const allEnseignants = $enseignantsContainer.find('.enseignant-item').add($hiddenEnseignants.find('.enseignant-item'));
    
    allEnseignants.each(function() {
        const $item = $(this);
        const nom = $item.data('nom') || '';
        const prenom = $item.data('prenom') || '';
        const email = $item.data('email') || '';
        const profession = $item.data('profession') || '';

        const isMatch = nom.includes(searchTerm) ||
                       prenom.includes(searchTerm) ||
                       email.includes(searchTerm) ||
                       profession.includes(searchTerm);

        if (isMatch) {
            // Si l'enseignant est dans la section cachée, le déplacer temporairement
            if ($item.parent().is('#hiddenEnseignants')) {
                $item.appendTo($enseignantsContainer).addClass('temp-visible');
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
            // Remettre les enseignants temporairement visibles dans leur section cachée
            $('.temp-visible').each(function() {
                $(this).removeClass('temp-visible').hide().appendTo($('#hiddenEnseignants'));
            });
            
            // Réinitialiser le champ de recherche
            $('#searchEnseignant').val('');
            
            // Rétablir l'affichage initial avec seulement les enseignants chargés
            resetToInitialState();
        }

        // Nouvelle fonction pour rétablir l'état initial
        function resetToInitialState() {
            const $enseignantsContainer = $('#enseignantsContainer');
            const $hiddenEnseignants = $('#hiddenEnseignants');
            const $noResults = $('#noResults');
            const $loadMoreSection = $('#loadMoreSection');
            
            // Masquer le message "aucun résultat"
            $noResults.hide();
            
            // Compter les enseignants actuellement dans le conteneur principal
            const currentVisible = $enseignantsContainer.find('.enseignant-item').length;
            
            // Si on a plus d'enseignants que prévu, remettre les excédentaires dans la section cachée
            if (currentVisible > enseignantsLoaded) {
                $enseignantsContainer.find('.enseignant-item').each(function(index) {
                    if (index >= enseignantsLoaded) {
                        $(this).hide().appendTo($hiddenEnseignants);
                    }
                });
            }
            
            // Afficher seulement les enseignants qui devraient être visibles
            $enseignantsContainer.find('.enseignant-item').each(function(index) {
                if (index < enseignantsLoaded) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            
            // Réafficher le bouton "Charger plus" si nécessaire
            if (totalEnseignants > enseignantsLoaded) {
                $loadMoreSection.show();
                
                // Mettre à jour le texte du bouton
                const remaining = totalEnseignants - enseignantsLoaded;
                $('#loadMoreBtn').html(`
                    <i class="bx bx-down-arrow-alt me-2"></i>
                    Afficher ${Math.min(6, remaining)} enseignants supplémentaires
                    <span class="badge bg-primary ms-2">${remaining} restants</span>
                `).prop('disabled', false).removeClass('btn-success').addClass('btn-outline-primary');
            } else {
                $loadMoreSection.hide();
            }
        }

        // Modifier aussi la fonction filterEnseignants pour bien gérer le cas de recherche vide
        function filterEnseignants(searchTerm) {
            const $enseignantsContainer = $('#enseignantsContainer');
            const $hiddenEnseignants = $('#hiddenEnseignants');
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

            // Rechercher dans TOUS les enseignants (visibles et cachés)
            const allEnseignants = $enseignantsContainer.find('.enseignant-item').add($hiddenEnseignants.find('.enseignant-item'));
            
            allEnseignants.each(function() {
                const $item = $(this);
                const nom = $item.data('nom') || '';
                const prenom = $item.data('prenom') || '';
                const email = $item.data('email') || '';
                const profession = $item.data('profession') || '';

                const isMatch = nom.includes(searchTerm) ||
                            prenom.includes(searchTerm) ||
                            email.includes(searchTerm) ||
                            profession.includes(searchTerm);

                if (isMatch) {
                    // Si l'enseignant est dans la section cachée, le déplacer temporairement
                    if ($item.parent().is('#hiddenEnseignants')) {
                        $item.appendTo($enseignantsContainer).addClass('temp-visible');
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

        // Navigation clavier
        $('#searchEnseignant').on('keydown', function(e) {
            if (e.key === 'Escape') {
                clearSearch();
                $(this).blur();
            }
        });
    </script>
@endsection