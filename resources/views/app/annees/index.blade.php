@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des années académiques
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
    {{ $titlepage ?? 'Gestion des années académiques' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Années académiques' }}
    @endslot
    @slot('route')
    {{ route('annees.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des années académiques
                    </div>
                    <div class="">
                        @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                            <a href="{{ route('annees.create') }}" class="btn btn-secondary">
                                Créer une année académique
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                        style="width:100%;">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Date début</th>
                                <th>Date fin</th>
                                @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                                    <th width="20px">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($annees as $annee)
                                <tr>
                                    <td>{{ $annee->nom }}</td>
                                    <td>{{ $annee->debut ? \Carbon\Carbon::parse($annee->debut)->format('d/m/Y') : 'Non renseigné' }}
                                    </td>
                                    <td>{{ $annee->fin ? \Carbon\Carbon::parse($annee->fin)->format('d/m/Y') : 'Non renseigné' }}
                                    </td>
                                    @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                                        <td>
                                            <div class="btn-group" role="group">
                                                <div style="margin-right: 5px;">
                                                    <a href="{{ route('annees.edit', $annee->id) }}"
                                                        class="btn btn-sm btn-warning btn-icon" title="Modifier">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                </div>
                                                @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR'))
                                                    <button type="button" class="btn btn-sm btn-danger rounded-1 mb-1 ms-1 btn-icon"
                                                        title="Supprimer" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                        data-id="{{ $annee->id }}">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                @endif

                                            </div>
                                        </td>
                                    @endif

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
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
                        Voulez-vous vraiment supprimer cette année académique ?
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
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var form = $('#deleteForm');
                form.attr('action', '/admin/annees/' + id);
            });
        });
    </script>
@endsection