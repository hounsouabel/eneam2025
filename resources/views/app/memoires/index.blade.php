@php
    $layout = Auth::check() && (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? 'layouts.master'
        : 'layouts.master-other';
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

        .cycle-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-weight: bold;
            color: #fff;
            text-align: center;
            font-size: 16px;
        }

        .cycle-licence {
            background-color: #cccccc; /* Bleu pour Licence */
        }

        .cycle-master {
            background-color: #cccccc; /* Vert pour Master */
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
                    {{-- <div class="mb-3">
                        <label for="circleSize">Taille du cercle (px):</label>
                        <input type="range" id="circleSize" min="20" max="60" value="40" class="form-range" style="width: 200px;">
                    </div> --}}
                    <table id="example" class="table table-bordered dt-responsive wrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th width=200px>Auteur(s)</th>
                                <th width=250px>Thème</th>
                                <th>Encadreur</th>
                                <th>Statut</th>
                                <th>Cycle</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($memoires as $memoire)
                                <tr>
                                    <td>
                                        {{ $memoire->binome->etudiant1 ? $memoire->binome->etudiant1->nom .' '. $memoire->binome->etudiant1->prenoms : 'Indisponible' }}
                                        {{ $memoire->binome->etudiant2 ? '& '. $memoire->binome->etudiant2->nom .' '. $memoire->binome->etudiant2->prenom : '' }}
                                    </td>
                                    <td>{{ $memoire->theme ?? 'Indisponible' }}</td>
                                    <td>{{ $memoire->binome->maitre_memoire_attribue ?? 'Indisponible' }}</td>
                                    <td style="text-align: center">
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
                                    <td style="text-align: center">
                                        @php
                                            $isValidCycle = in_array($memoire->cycle, ['Licence', 'Master']);
                                            $randomCycle = rand(0, 1) ? 'Licence' : 'Master'; // Choisir aléatoirement si cycle non valide
                                            $cycleClass = [
                                                'Licence' => 'cycle-licence',
                                                'Master' => 'cycle-master',
                                            ][$isValidCycle ? $memoire->cycle : $randomCycle];
                                            $cycleLabel = ($isValidCycle ? $memoire->cycle : $randomCycle) === 'Licence' ? 'L' : 'M';
                                        @endphp
                                        <span class="cycle-circle {{ $cycleClass }}">
                                            {{ $cycleLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            @if($memoire->fichier)
                                                <a href="{{ route('fichiers.download', $memoire->fichier->id) }}"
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

    <script>
        $(document).ready(function () {
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var form = $('#deleteForm');
                form.attr('action', '/admin/memoires/' + id);
            });

            $('[data-bs-toggle="popover"]').popover({
                trigger: 'hover',
                placement: 'top'
            });

            // Redimensionner les cercles en fonction du curseur
            $('#circleSize').on('input', function () {
                var size = $(this).val() + 'px';
                $('.cycle-circle').css({
                    'width': size,
                    'height': size,
                    'font-size': parseInt(size) * 0.4 + 'px'
                });
            });
        });
    </script>
@endsection