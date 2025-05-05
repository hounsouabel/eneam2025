@extends('layouts.master')

@section('title')
    Gestion des programmations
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
            {{ $titlepage ?? 'Gestion des programmations' }}
        @endslot
        @slot('li_1')
            {{ $title ?? 'Programmations' }}
        @endslot
        @slot('route')
            {{ route('programmations.index') }}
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
                        Liste des programmations
                    </div>
                    <div class="">
                        <a href="{{ route('programmations.create') }}" class="btn btn-secondary">
                            Créer une programmation
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                        style="width:100%;">
                        <thead>
                            <tr>
                                {{-- <th>UFR</th> --}}
                                <th>Enseignant 1</th>
                                <th>Année</th>
                                <th>Classe</th>
                                {{-- <th>UE</th> --}}
                                <th>ECUE</th>
                                <th>Crédit</th>
                                <th>Semestre</th>
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($programmations as $programmation)
                                <tr>
                                    {{-- <td>{{ $programmation->ufr->nom ?? 'N/A' }}</td> --}}
                                    <td>{{ $programmation->user1->nom ?? 'N/A' }} {{ $programmation->user1->prenom ?? 'N/A' }}</td>
                                    <td>{{ $programmation->annee->nom ?? 'N/A' }}</td>
                                    <td>{{ $programmation->class->nom ?? 'N/A' }}</td>
                                    {{-- <td>{{ $programmation->ue->nom ?? 'N/A' }}</td> --}}
                                    <td>{{ $programmation->_ecue1->nom ?? 'N/A' }}</td>
                                    <td>{{ $programmation->credit ?? 'N/A' }}</td>
                                    <td>{{ $programmation->semestre ?? 'N/A' }}</td>
            
                                    <td>
                                        <div class="btn-group rounded-0" role="group">
                                            <div style="margin-right: 5px;">
                                                <a href="{{ route('programmations.edit', $programmation->id) }}"
                                                    class="btn rounded-0 btn-sm btn-warning" title="Modifier">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                            </div>
                                            <button type="button" class="btn rounded-0 btn-sm btn-danger" title="Supprimer"
                                                data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                data-id="{{ $programmation->id }}">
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
                        Voulez-vous vraiment supprimer cette programmation ?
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
        $(document).ready(function() {
            $('#confirmDeleteModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var form = $('#deleteForm');
                form.attr('action', '/admin/programmations/' + id);
            });
        });
    </script>
@endsection