@php
(Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
? $layout = 'layouts.master'
: $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des mémoires
@endsection

@section('css')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <style>
        .badge-en-cours {
            background-color: #ffc107;
            color: #000;
        }

        .badge-soumis {
            background-color: #17a2b8;
            color: #fff;
        }

        .badge-soutenu {
            background-color: #6610f2;
            color: #fff;
        }

        .badge-en-correction {
            background-color: #fd7e14;
            color: #000;
        }

        .badge-valide {
            background-color: #28a745;
            color: #fff;
        }

        .badge-publie {
            background-color: #20c997;
            color: #000;
        }

        .download-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            background-color: #cccccc;
            color: #666666;
        }

        /* Styles pour la vue en cards */
        .card-view {
            display: none;
        }

        #cardView {
            /* background-image: url('/images/bibliothèque/archive.jpg'); */
            background-color: #f2f2f7;
            background-size: contain;
        }

        .memoire-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 10px;
    overflow: hidden;
}

.memoire-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.card-body {
    border-radius: 10px;
}

.text-truncate {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

        .card-statut {
            position: absolute;
            top: 30px;
            right: 12px;
        }

        .active-view-btn {
            background-color: #0d6efd;
            color: white;
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            Gestion des mémoires
        @endslot
        @slot('li_1')
            Mémoires
        @endslot
        @slot('route')
            {{ route('memoires.index') }}
        @endslot
        @slot('subtitle')
            Liste des mémoires
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-sm-flex align-items-center justify-content-between py-3">
                    <div class="card-title mb-0">
                        Liste des mémoires
                    </div>
                    <div class="d-flex">
                        <div class="btn-group" role="group">
                            <button type="button" id="tableViewBtn" class="btn btn-outline-primary active-view-btn">
                                <i class="ri-table-line me-1 align-middle"></i> Tableau
                            </button>
                            <button type="button" id="cardViewBtn" class="btn btn-outline-primary">
                                <i class="ri-grid-line me-1 align-middle"></i> Cartes
                            </button>
                        </div>
                        @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                            <a href="{{ route('memoires.create') }}" class="btn btn-primary ms-2">
                                <i class="ri-add-line me-1 align-middle"></i> Ajouter
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Vue Tableau (Datatable) -->
                <div class="card-body table-view" id="tableView">
                    <table id="example" class="table-bordered dt-responsive wrap table-striped table align-middle"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th width="120px">Thème</th>
                                <th width="120px">Binôme</th>
                                <th width="120px">Encadreur</th>
                                <th width="120px">Jury</th>
                                <th width="30px">Note</th>
                                <th width="100px">Statut</th>
                                <th width="12%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($memoires as $memoire)
                        <tbody>
                            @foreach ($memoires as $memoire)
                                <tr>
                                    <td>{{ $memoire->theme }}</td>
                                    <td>
                                        @if ($memoire->binome)
                                            <span class="text-bold text-muted"> 👤 {{ $memoire->binome->etudiant1->nom }}
                                                {{ $memoire->binome->etudiant1->prenoms }}</span> <br>
                                            <span class="text-bold text-muted"> 👤 {{ $memoire->binome->etudiant2->nom }}
                                                {{ $memoire->binome->etudiant2->prenoms }}</span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if ($memoire->binome)
                                            <span class="text-bold text-muted">
                                                {{ $memoire->binome->maitre_memoire_attribue->nom ?? 'N/A' }}
                                                {{ $memoire->binome->maitre_memoire_attribue->prenom ?? '' }}</span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if ($memoire->jury)
                                            <span class="badge text-primary fs-14 px-3 py-3">{{ $memoire->jury }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($memoire->note_finale)
                                            <span
                                                class="badge text-primary fs-14 px-3 py-3">{{ $memoire->note_finale }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    {{-- <td>
                                                @foreach (explode(',', $memoire->mots_cles) as $mot)
                                                <span class="badge bg-primary fs-12">{{ trim($mot) }}</span>
                                                @endforeach
                                            </td> --}}

                                    <td class="mx-auto">
                                        @php
                                            $badgeClass =
                                                [
                                                    'En cours' => 'badge-en-cours',
                                                    'Soumis' => 'badge-soumis',
                                                    'Soutenu' => 'badge-soutenu',
                                                    'En correction' => 'badge-en-correction',
                                                    'Validé' => 'badge-valide',
                                                    'Publié' => 'badge-publie',
                                                ][$memoire->statut] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge fs-13 {{ $badgeClass }}">
                                            {{ $memoire->statut }}
                                        </span>
                                    </td>

                                    {{-- <td>
                                                @if ($memoire->fichier)
                                                <a href="{{ route('memoires.download', $memoire->fichier->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="ri-download-line"></i> Télécharger
                                                </a>
                                                @else
                                                <span class="text-muted">Aucun fichier</span>
                                                @endif
                                            </td> --}}
                                    <td>
                                        <div class="d-flex gap-2">
                                            {{-- <a href="{{ route('memoires.show', $memoire->id) }}"
                                                        class="btn btn-sm btn-info" title="Détails">
                                                        <i class="ri-eye-line"></i>
                                                    </a> --}}
                                            @if ($memoire->fichier)
                                                <a href="{{ route('memoires.download', $memoire->fichier->id) }}"
                                                    class="btn btn-sm btn-success" title="Télécharger">
                                                    <i class="ri-download-line"></i>
                                                </a>
                                            @else
                                                <button class="btn btn-sm download-button" title="Télécharger" disabled>
                                                    <i class="ri-download-line"></i>
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="popover"
                                                title="Résumé" data-bs-content="{{ $memoire->resume }}">
                                                <i class="ri-eye-line"></i>
                                            </button>

                                            <a href="{{ route('memoires.edit', $memoire->id) }}"
                                                class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                            <button type="button" class="btn rounded-0 btn-sm btn-danger" title="Supprimer"
                                                data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                data-id="{{ $memoire->id }}">
                                                <i class="ri-delete-bin-2-line"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Vue Cartes (Grid) -->
                <div class="card-body card-view" id="cardView">
                    <div class="row">
                        @foreach ($memoires as $memoire)
                            @php
                                $badgeClass =
                                    [
                                        'En cours' => 'badge-en-cours',
                                        'Soumis' => 'badge-soumis',
                                        'Soutenu' => 'badge-soutenu',
                                        'En correction' => 'badge-en-correction',
                                        'Validé' => 'badge-valide',
                                        'Publié' => 'badge-publie',
                                    ][$memoire->statut] ?? 'bg-secondary';
                            @endphp

                            <div class="col-xl-4 col-md-6 mb-4">
                                <div class="card memoire-card border-0 shadow-sm">
    <div class="card-body p-4" style="background-color: #f8f9fa; border-radius: 10px;">
        <!-- En-tête avec année -->
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h5 class="card-title mb-0 text-primary fw-bold" style="font-size: 1.1rem;">{{ $memoire->theme }}</h5>
            <span class="badge bg-light text-dark">{{ date('Y', strtotime($memoire->created_at)) }}</span>
        </div>
        
        <!-- Binôme -->
        <div class="mb-3">
            <div class="d-flex align-items-center text-muted mb-1">
                <i class="ri-user-2-line me-2"></i>
                <small>Binôme</small>
            </div>
            @if($memoire->binome)
                <p class="mb-1 fw-medium">{{ $memoire->binome->etudiant1->nom }} {{ $memoire->binome->etudiant1->prenoms }}</p>
                <p class="mb-0 fw-medium">{{ $memoire->binome->etudiant2->nom }} {{ $memoire->binome->etudiant2->prenoms }}</p>
            @else
                <p class="mb-0 text-muted">N/A</p>
            @endif
        </div>
        
        <!-- Encadreur -->
        <div class="mb-3">
            <div class="d-flex align-items-center text-muted mb-1">
                <i class="ri-user-star-line me-2"></i>
                <small>Encadreur</small>
            </div>
            <p class="mb-0 fw-medium">
                @if($memoire->binome && $memoire->binome->maitre_memoire_attribue)
                    {{ $memoire->binome->maitre_memoire_attribue->nom }} {{ $memoire->binome->maitre_memoire_attribue->prenom }}
                @else
                    <span class="text-muted">N/A</span>
                @endif
            </p>
        </div>
        
        <!-- Niveau -->
        <div class="mb-3">
            <div class="d-flex align-items-center text-muted mb-1">
                <i class="ri-graduation-cap-line me-2"></i>
                <small>Niveau</small>
            </div>
            <p class="mb-0 fw-medium">Licence</p> <!-- À adapter selon vos données -->
        </div>
        
        <!-- Résumé -->
        <div class="mb-3">
            <div class="d-flex align-items-center text-muted mb-1">
                <i class="ri-file-text-line me-2"></i>
                <small>Résumé</small>
            </div>
            <p class="mb-0 text-truncate" style="max-width: 100%;">{{ $memoire->resume }}</p>
        </div>
        
        <!-- Mots-clés -->
        <div class="mb-3">
            <div class="d-flex align-items-center text-muted mb-1">
                <i class="ri-price-tag-3-line me-2"></i>
                <small>Mots-clés</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach(explode(',', $memoire->mots_cles) as $mot)
                    <span class="badge bg-light text-dark">{{ trim($mot) }}</span>
                @endforeach
            </div>
        </div>
        
        <!-- Séparateur -->
        <hr class="my-3">
        
        <!-- Actions -->
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('memoires.show', $memoire->id) }}" class="btn btn-sm btn-outline-primary d-flex align-items-center">
                <i class="ri-eye-line me-1"></i> Détails
            </a>
            
            @if($memoire->fichier)
                <a href="{{ route('memoires.download', $memoire->fichier->id) }}" class="btn btn-sm btn-success d-flex align-items-center">
                    <i class="ri-download-line me-1"></i> PDF
                </a>
            @else
                <span class="text-muted small">PDF non disponible</span>
            @endif
        </div>
    </div>
</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression (inchangé) -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <!-- Contenu du modal existant -->
    </div>
@endsection

@section('script')
    <!-- Scripts DataTables existants -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <!-- Autres scripts DataTables -->

    <script>
        $(document).ready(function() {
            // Gestion de la vue tableau/cartes
            $('#tableViewBtn').click(function() {
                $('#tableView').show();
                $('#cardView').hide();
                $(this).addClass('active-view-btn');
                $('#cardViewBtn').removeClass('active-view-btn');
                localStorage.setItem('memoireViewPreference', 'table');
            });

            $('#cardViewBtn').click(function() {
                $('#tableView').hide();
                $('#cardView').show();
                $(this).addClass('active-view-btn');
                $('#tableViewBtn').removeClass('active-view-btn');
                localStorage.setItem('memoireViewPreference', 'card');
            });

            // Vérifier le stockage local pour la préférence de vue
            const savedView = localStorage.getItem('memoireViewPreference');
            if (savedView === 'card') {
                $('#cardViewBtn').click();
            } else {
                $('#tableViewBtn').click();
            }

            // Gestion de la suppression avec modal (existant)
            $('#confirmDeleteModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var form = $('#deleteForm');
                form.attr('action', '/admin/memoires/' + id);
            });

            // Initialiser les popovers
            $('[data-bs-toggle="popover"]').popover({
                trigger: 'hover',
                placement: 'top'
            });
        });
    </script>
@endsection
