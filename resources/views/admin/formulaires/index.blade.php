@extends('layouts.master')

@section('title')
    Gestion des réclamations étudiantes
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des réclamations" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Réclamations" }}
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
                    <form id="selectClasseForm" method="GET" action="{{ route('reclamations.formulaires.index') }}">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <label for="classeSelect" class="form-label mb-0">Choisissez une classe :</label>
                            </div>
                            <div class="col-auto">
                                <select name="classe" id="classeSelect" class="form-select form-select-sm" required>
                                    <option value="">Sélectionnez une classe</option>
                                    @foreach($classesMenu as $classeItem)
                                        <option value="{{ $classeItem->classe ?? $classeItem->nom }}"
                                            @if(isset($classe) && $classe == ($classeItem->classe ?? $classeItem->nom)) selected @endif>
                                            {{ $classeItem->classe ?? $classeItem->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                @if(isset($classe) && $classe && count($formulaires))
                <div class="table-responsive">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Matricules</th>
                                <th>Noms</th>
                                <th>Prénoms</th>
                                <th>Matières</th>
                                <th>Notes</th>
                                <th>Notes finales</th>
                                <th>Types de réclamations</th>
                                <th>Commentaires</th>
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($formulaires as $formulaire)
                                @php
                                    $count = max(count($formulaire['matieres']), count($formulaire['types']), count($formulaire['problemes']));
                                @endphp
                                @for($i = 0; $i < $count; $i++)
                                    <tr>
                                        @if($i === 0)
                                            <td rowspan="{{ $count }}">{{ $formulaire['matricule'] }}</td>
                                            <td rowspan="{{ $count }}">{{ $formulaire['nom'] }}</td>
                                            <td rowspan="{{ $count }}">{{ $formulaire['prenom'] }}</td>
                                        @endif
                                        <td>{{ $formulaire['matieres'][$i] ?? '' }}</td>
                                        <td>{{ $formulaire['notes'][$i] ?? '-' }}</td>
                                        <td>{{ $formulaire->note_apres ?? '-' }}</td>
                                        <td>{{ $formulaire['types'][$i] ?? '' }}</td>
                                        <td>{{ $formulaire['problemes'][$i] ?? '' }}</td>
                                        @if($i === 0)
                                            <td rowspan="{{ $count }}">
                                                <div class="btn-group rounded-0" role="group">
                                                    <a href="{{ route('reclamations.formulaires.show', $formulaire['id']) }}"
                                                        class="btn rounded-0 btn-sm btn-info me-2" title="Voir les détails">
                                                        <i class="mdi mdi-eye"></i>
                                                    </a>
                                                    <button type="button"
                                                        class="btn rounded-0 btn-sm btn-danger"
                                                        title="Supprimer"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal"
                                                        data-id="{{ $formulaire['id'] }}">
                                                        <i class="ri-delete-bin-2-line"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endfor
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @elseif(isset($classe) && $classe)
                    <div class="alert alert-info mb-0">Aucune réclamation trouvée pour cette classe.</div>
                @endif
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
          Voulez-vous vraiment supprimer cette réclamation ?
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    // Soumission automatique du formulaire au changement de classe
    $('#classeSelect').on('change', function() {
        $('#selectClasseForm').submit();
    });

    $('#confirmDeleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var form = $('#deleteForm');
        form.attr('action', '/admin/reclamations/formulaires/' + id);
    });

    @if(isset($classe) && $classe && count($formulaires))
        $('#example').DataTable();
    @endif
});
</script>
@endsection