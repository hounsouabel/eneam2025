@extends('layouts.master')

@section('title')
    Gestion des mémoires
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <style>
        .badge-en-cours { background-color: #ffc107; color: #000; }
        .badge-soumis { background-color: #17a2b8; color: #fff; }
        .badge-soutenu { background-color: #6610f2; color: #fff; }
        .badge-en-correction { background-color: #fd7e14; color: #000; }
        .badge-valide { background-color: #28a745; color: #fff; }
        .badge-publie { background-color: #20c997; color: #000; }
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
                    <table id="memoiresTable" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Thème</th>
                                <th>Résumé</th>
                                <th>Mots-clés</th>
                                <th>Binôme</th>
                                <th>Statut</th>
                                <th>Note finale</th>
                                <th>Fichier</th>
                                <th width="12%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($memoires as $memoire)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $memoire->theme }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="popover" title="Résumé" data-bs-content="{{ Str::limit($memoire->resume, 150) }}">
                                            Voir résumé
                                        </button>
                                    </td>
                                    <td>
                                        @foreach(explode(',', $memoire->mots_cles) as $mot)
                                            <span class="badge bg-secondary">{{ trim($mot) }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($memoire->binome)
                                            {{ $memoire->binome->etudiant1->name }} & {{ $memoire->binome->etudiant2->name }}
                                        @else
                                            Non assigné
                                        @endif
                                    </td>
                                    <td>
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
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $memoire->statut }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($memoire->note_finale)
                                            <span class="badge bg-primary">{{ $memoire->note_finale }}/20</span>
                                        @else
                                            <span class="text-muted">Non noté</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($memoire->fichier)
                                            <a href="{{ route('fichiers.download', $memoire->fichier->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-download-line"></i> Télécharger
                                            </a>
                                        @else
                                            <span class="text-muted">Aucun fichier</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('memoires.show', $memoire->id) }}" class="btn btn-sm btn-info" title="Détails">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                            <a href="{{ route('memoires.edit', $memoire->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger delete-btn" title="Supprimer"
                                                data-id="{{ $memoire->id }}">
                                                <i class="ri-delete-bin-line"></i>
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
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Êtes-vous sûr de vouloir supprimer ce mémoire ? Cette action est irréversible.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#memoiresTable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
                },
                columnDefs: [
                    { targets: [2, 7], orderable: false }
                ]
            });

            // Initialiser les popovers
            $('[data-bs-toggle="popover"]').popover({
                trigger: 'hover',
                placement: 'top'
            });

            // Gestion de la suppression
            $('.delete-btn').click(function() {
                var id = $(this).data('id');
                $('#deleteForm').attr('action', '/memoires/' + id);
                $('#deleteModal').modal('show');
            });
        });
    </script>
@endsection