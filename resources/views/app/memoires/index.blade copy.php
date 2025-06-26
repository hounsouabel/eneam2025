@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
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
            /* Rend le bouton légèrement transparent */
            cursor: not-allowed;
            /* Change le curseur en un symbole "interdit" */
            /* Vous pouvez aussi changer la couleur de fond, la couleur du texte, etc. */
            background-color: #cccccc;
            /* Exemple de couleur de fond grise */
            color: #666666;
            /* Exemple de couleur de texte grise */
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
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des mémoires
                    </div>
                    <div>
                        <a href="{{ route('memoires.create') }}" class="btn btn-primary">
                            <i class="ri-add-line align-middle me-1"></i> Ajouter un mémoire
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive wrap table-striped align-middle"
                        style="width:100%">
                        <thead>
                            <tr>
                                
                                <th width="120px">Thème</th>
                                <th width="120px">Binôme</th>
                                <th width="120px">Encadreur</th>
                                <th width="120px">Jury</th>
                                <th width="30px">Note</th>
                                {{-- <th>Mots-clés</th> --}}
                                <th width="100px">Statut</th>
                                <th width="12%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($memoires as $memoire)
                                <tr>
                                    <td>{{ $memoire->theme }}</td>
                                    <td>
                                        @if($memoire->binome)
                                            <span class="text-bold text-muted "> 👤 {{ $memoire->binome->etudiant1->nom }}
                                                {{ $memoire->binome->etudiant1->prenoms }}</span> <br>
                                            <span class="text-bold text-muted "> 👤 {{ $memoire->binome->etudiant2->nom }}
                                                {{ $memoire->binome->etudiant2->prenoms }}</span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if($memoire->binome)
                                            <span class="text-bold text-muted ">
                                                {{ $memoire->binome->maitre_memoire_attribue->nom ?? 'N/A'}}
                                                {{ $memoire->binome->maitre_memoire_attribue->prenom ?? ""}}</span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if($memoire->jury)
                                            <span class="badge text-primary px-3 py-3 fs-14">{{ $memoire->jury }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($memoire->note_finale)
                                            <span class="badge text-primary px-3 py-3 fs-14">{{ $memoire->note_finale }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    {{-- <td>
                                        @foreach(explode(',', $memoire->mots_cles) as $mot)
                                        <span class="badge bg-primary fs-12">{{ trim($mot) }}</span>
                                        @endforeach
                                    </td> --}}

                                    <td class="mx-auto">
                                        @php
                                            $badgeClass = [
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
                                        @if($memoire->fichier)
                                        <a href="{{ route('fichiers.download', $memoire->fichier->id) }}"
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
                                            @if($memoire->fichier)
                                                <a href="{{ route('fichiers.download', $memoire->fichier->id) }}"
                                                    class="btn btn-sm btn-success" title="Télécharger">
                                                    <i class="ri-download-line"></i>
                                                </a>
                                            @else
                                                <button class="btn btn-sm download-button " title="Télécharger" disabled>
                                                    <i class="ri-download-line"></i>
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="popover"
                                                title="Résumé" data-bs-content="{{ $memoire->resume }}">
                                                <i class="ri-eye-line"></i>
                                            </button>
                                            
                                            <a href="{{ route('memoires.edit', $memoire->id) }}" class="btn btn-sm btn-warning"
                                                title="Modifier">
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
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer ce mémoire ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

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

    <!-- Script pour gérer la suppression avec modal -->
    <script>
        $(document).ready(function () {


            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); // Button qui a déclenché le modal
                var id = button.data('id'); // Récupérer l'id depuis data-id

                // Modifier l'action du formulaire pour pointer sur la bonne route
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