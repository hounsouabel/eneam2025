
@extends('layouts.master')

@section('title')
    Gestion des stages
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
    {{ $titlepage ?? "Gestion des stages" }}
    @endslot
    @slot('li_1')
    {{ $title ?? "stages" }}
    @endslot
    @slot('route')
    {{ route('stages.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? "Liste" }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">

                        Liste des stages
                    </div>
                    {{-- <div class="">
                        <a href="{{ route('stages.create') }}" class="btn btn-secondary">
                            Créer un stage
                        </a>
                    </div> --}}
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"

                        style="width:100%;">
                        <thead>
                            <tr>
                                <th>Etudiant</th>
                                <th>Entreprise</th>
                                                                <th>Service</th>

                                <th>Maitre Stage</th>
                                
                                <th>Date_debut</th>
                                <th>Date_fin</th>
                                <th >Filière</th>
                                <th >Cycle</th>
                                {{-- <th>Contact</th> --}}
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stages as $stages)
                                <tr>
                                    <td>{{ $stages->etudiant->nom }} {{ $stages->etudiant->prenom }}</td>
                                    <td class="text-uppercase">{{ $stages->entreprise->nom }}</td>
                                                                        <td>{{ $stages->service }}</td>
                                    <td width="70px">{{ $stages->maitre_stage }}</td>
                                    <td>{{ $stages->date_debut->format('d-m-y') }}</td>
                                    <td>{{ $stages->date_fin->format('d-m-y') }}</td>
                                    {{-- <td>{{ $stages->contact_maitre_stage }}</td> --}}
                                                                        <td >{{ $stages->etudiant->classe->nom }}</td>
                                                                        <td >{{ $stages->etudiant->classe->cycle->nom }}</td>

                                    <td>
                                        <div class="btn-group rounded-0" role="group">
                                            <div style="margin-right: 5px;">
                                                <a href="{{ route('stages.edit', $stages->id) }}"
                                                    class="btn rounded-0 btn-sm btn-primary" title="Modifier">
                                                    <i class="mdi mdi-eye"></i>
                                                </a>
                                            </div>
                                            <button type="button" class="btn rounded-0 btn-sm btn-danger" title="Supprimer"
                                                data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                data-id="{{ $stages->id }}">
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
                        Voulez-vous vraiment supprimer ce stage ?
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
                form.attr('action', '/admin/stages/' + id); // adapte l'URL ici si besoin
            });
        });
    </script>
@endsection
