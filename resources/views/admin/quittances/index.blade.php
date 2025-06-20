@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des quittances
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des quittances" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Quittances" }}
    @endslot
    @slot('route')
        {{ route('quittances.index') }}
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
                    Liste des quittances
                </div>
                <div class="">
                    <a href="{{ route('quittances.create') }}" class="btn btn-secondary">
                        Importer une quittance
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                       style="width:100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom du fichier</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quittances as $quittance)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ basename($quittance->file_path) }}</td>
                                <td>
                                    <div class="btn-group rounded-0" role="group" >
                                        <div style="margin-right: 5px;">
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewQuittanceModal" data-url="{{ asset('storage/' . $quittance->file_path) }}">
                                            Voir
                                        </button>
                                        <div class="modal fade" id="viewQuittanceModal" tabindex="-1" aria-labelledby="viewQuittanceModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="viewQuittanceModalLabel">Visualisation de la quittance</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <iframe id="quittanceIframe" style="width: 100%; height: 600px;" frameborder="0"></iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                                       
                                        <button type="button" class="btn rounded-0 btn-sm btn-danger" title="Supprimer"
                                            data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                            data-id="{{ $quittance->id }}">
                                            <i class="ri-delete-bin-2-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Aucune quittance importée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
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
          Voulez-vous vraiment supprimer cette quittance ?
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
$(document).ready(function() {
    $('#confirmDeleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button qui a déclenché le modal
        var id = button.data('id'); // Récupérer l'id depuis data-id

        // Modifier l'action du quittance pour pointer sur la bonne route
        var form = $('#deleteForm');
        form.attr('action', '/admin/quittances/' + id); // adapte l'URL ici si besoin
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const viewModal = document.getElementById('viewQuittanceModal');
        viewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-url');
            const iframe = document.getElementById('quittanceIframe');
            iframe.src = url;
        });

        viewModal.addEventListener('hidden.bs.modal', function () {
            const iframe = document.getElementById('quittanceIframe');
            iframe.src = ''; // Réinitialiser l'iframe
        });
    });
</script>
@endsection