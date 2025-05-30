@extends('layouts.master')

@section('title')
    Gestion des formulaires
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des formulaires" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "formulaires" }}
    @endslot
    @slot('route')
        {{ route('reclamations.formulaires.index') }}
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
                    Liste des formulaires
                    @if(isset($classe) && $classe)
                        <span class="badge bg-primary ms-2">{{ $classe }}</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                       style="width:100%;">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Matricule</th>
                            <th>Classe</th>
                            <th>Date de délibération</th>
                            <th>Date de la demande</th>
                            <th>Type de réclamation</th>
                            <th>Matière</th>
                            <th>Problème</th>
                            <th>Semestre concerné</th>
                            <th>Quittance</th>
                            <th width="20px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $reclamationTypes = [
                                '1' => "L'effort fourni ne reflète pas la note obtenue",
                                '2' => "Ma note de TP n'a pas été prise en compte",
                                '3' => "Ma note de contrôle continu n'a pas été prise en compte",
                                '4' => "Certaines évaluations n'ont pas été prises en compte",
                                '5' => "La matière n'a pas été prise en compte",
                                '6' => "J'avais déjà validé cette matière",
                                '7' => "Mon nom est sur la liste mais mes résultats sont voilés",
                                '8' => "Mon nom n'est pas sur la liste",
                                '9' => "",
                            ];
                        @endphp
                        @foreach($formulaires as $formulaire)
                            <tr>
                                <td>{{ $formulaire->nom }}</td>
                                <td>{{ $formulaire->prenom }}</td>
                                <td>{{ $formulaire->matricule }}</td>
                                <td>{{ $formulaire->classe }}</td>
                                <td>{{ $formulaire->date_delibaration }}</td>
                                <td>{{ $formulaire->date_demande }}</td>
                                <td>
                                    @php
                                        $types = explode(',', $formulaire->type_reclamation);
                                        $labels = [];
                                        foreach ($types as $type) {
                                            $type = trim($type);
                                            if (str_starts_with($type, 'Autres:')) {
                                                $labels[] = 'Autres : ' . trim(substr($type, strlen('Autres:')));
                                            } elseif (isset($reclamationTypes[$type])) {
                                                $labels[] = $reclamationTypes[$type];
                                            } else {
                                                $labels[] = $type;
                                            }
                                        }
                                        echo implode(' ', $labels);
                                    @endphp
                                </td>
                                <td>{{ $formulaire->matiere }}</td>
                                <td>{{ $formulaire->probleme }}</td>
                                <td>{{ $formulaire->semestre_concerne }}</td>
                                <td>
                                    @if($formulaire->quittance_id && $formulaire->quittance)
                                        <a href="{{ asset('storage/' . $formulaire->quittance->file_path) }}" target="_blank">Voir PDF</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
    <div class="btn-group rounded-0" role="group">
        <div style="margin-right: 5px;">
            <a href="{{ route('reclamations.formulaires.show', $formulaire->id) }}"
               class="btn rounded-0 btn-sm btn-info" title="Voir les détails">
                <i class="mdi mdi-eye"></i>
            </a>
        </div>
        <div style="margin-right: 5px;">
            <a href="{{ route('reclamations.formulaires.download', $formulaire->id) }}"
               class="btn rounded-0 btn-sm btn-success" title="Télécharger en PDF">
                <i class="mdi mdi-download"></i>
            </a>
        </div>
        <button type="button"
                class="btn rounded-0 btn-sm btn-danger"
                title="Supprimer"
                data-bs-toggle="modal"
                data-bs-target="#confirmDeleteModal"
                data-id="{{ $formulaire->id }}">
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
          Voulez-vous vraiment supprimer ce formulaire ?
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
    $('#confirmDeleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button qui a déclenché le modal
        var id = button.data('id'); // Récupérer l'id depuis data-id

        // Modifier l'action du formulaire pour pointer sur la bonne route
        var form = $('#deleteForm');
        form.attr('action', '/admin/formulaires/' + id); // adapte l'URL ici si besoin
    });
});
</script>
<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>
@endsection