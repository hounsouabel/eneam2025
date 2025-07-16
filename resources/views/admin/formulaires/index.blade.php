@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other';
    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp
@extends($layout)

@section('title')
    Gestion des réclamations étudiantes
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* ... (tes styles existants, badge, switch, etc.) ... */
        .badge-statut {
            display: inline-block;
            padding: 3px 10px 2px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            min-width: 60px;
            text-align: center;
            background:rgb(241, 175, 53);
            color: #18181a;
            border: none;
            transition: none;
        }
        .badge-statut.traite {
            background: #00da50 !important;
            color: #fff !important;
            border-color: #00da50;
        }
    </style>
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
                                <label for="classeSelect" class="form-label fw-bold mb-0" style="font-size: 1.1rem;">
                                    <i class="mdi mdi-school-outline"></i> Choisissez une classe :
                                </label>
                            </div>
                            <div class="col-auto">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light">
                                        <i class="mdi mdi-format-list-bulleted"></i>
                                    </span>
                                    <select name="classe" id="classeSelect" class="form-select form-select-sm custom-select-classe" required>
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
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                @if(isset($classe) && $classe && isset($reclamationsGroupes) && count($reclamationsGroupes))
                <div class="table-responsive">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Matière</th>
                                <th>Note actuelle</th>
                                <th>Note finale</th>
                                <th>Motif</th>
                                <th>Commentaire</th>
                                <th>Statut</th>
                                <th>Publié</th>
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reclamationsGroupes as $matricule => $reclamations)
                                @php $rowspan = count($reclamations); $first = true; @endphp
                                @foreach($reclamations as $rec)
                                    <tr>
                                        @if($first)
                                            <td rowspan="{{ $rowspan }}">{{ $rec['matricule'] }}</td>
                                            <td rowspan="{{ $rowspan }}">{{ $rec['nom'] }}</td>
                                            <td rowspan="{{ $rowspan }}">{{ $rec['prenom'] }}</td>
                                            @php $first = false; @endphp
                                        @endif
                                        <td>{{ $rec['matiere'] }}</td>
                                        <td>{{ $rec['note_avant'] ?? '-' }}</td>
                                        <td>{{ $rec['note_apres'] ?? '-' }}</td>
                                        <td>{{ $rec['type'] }}</td>
                                        <td>{{ $rec['probleme'] }}</td>
                                        <td>
                                            @php
                                                $isTraite = in_array(strtolower(trim($rec['statut'])), ['traité', 'traite', 'traitée', 'traitee']);
                                            @endphp
                                            <span class="badge-statut{{ $isTraite ? ' traite' : '' }}">
                                                {{ ucfirst($isTraite ? 'Traitée' : $rec['statut']) }}
                                            </span>
                                        </td>
                                        <td>
                                            <input type="checkbox" {{ $rec['is_publie'] ? 'checked' : '' }} disabled>
                                        </td>
                                        <td>
                                            <div class="btn-group rounded-0" role="group">
                                                @if(!$rec['is_publie'])
                                                    <a href="{{ route('reclamations.formulaires.show', [$rec['id'], 'matiere' => $rec['index']]) }}" class="btn rounded-0 btn-sm btn-info me-2" title="Traiter la réclamation">
                                                        <i class="mdi mdi-clipboard-check-outline"></i>
                                                    </a>
                                                @else
                                                    <button class="btn rounded-0 btn-sm btn-info me-2" title="Déjà publié" disabled>
                                                        <i class="mdi mdi-clipboard-remove-outline"></i>
                                                    </button>
                                                @endif
                                                <a href="{{ route('reclamations.formulaires.recap', $rec['id']) }}" class="btn rounded-0 btn-sm btn-primary me-2" title="Voir le récapitulatif">
                                                    <i class="mdi mdi-file-document-outline"></i>
                                                </a>
                                                <button type="button"
                                                    class="btn rounded-0 btn-sm btn-danger"
                                                    title="Supprimer"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal"
                                                    data-id="{{ $rec['id'] }}">
                                                    <i class="ri-delete-bin-2-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- Vérifie s'il reste au moins une réclamation traitée mais non publiée --}}
@php
    $canPublish = false;
    if(isset($reclamationsGroupes)) {
        foreach($reclamationsGroupes as $group) {
            foreach($group as $rec) {
                $isTraite = in_array(strtolower(trim($rec['statut'])), ['traité', 'traite', 'traitée', 'traitee']);
                if($isTraite && !$rec['is_publie']) {
                    $canPublish = true;
                    break 2;
                }
            }
        }
    }
@endphp

@if($canPublish)
<div class="d-flex justify-content-end mt-3">
    <button type="button" id="publishAllBtn" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmPublishAllModal">
        <i class="mdi mdi-upload-multiple"></i> Publier toutes les réclamations traitées
    </button>
</div>
@endif
                <!-- Modal de confirmation de publication multiple -->
                <div class="modal fade" id="confirmPublishAllModal" tabindex="-1" aria-labelledby="confirmPublishAllModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form id="publishAllForm" method="POST" action="{{ route('reclamations.formulaires.publishAll', ['classe' => $classe]) }}">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="confirmPublishAllModalLabel">Confirmer la publication multiple</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                </div>
                                <div class="modal-body">
                                    <strong>Attention :</strong> Toutes les réclamations <b>traitées</b> de cette classe seront publiées et ne pourront plus être modifiées.<br>
                                    Voulez-vous vraiment publier toutes les réclamations traitées ?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-success">Publier tout</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @elseif(isset($classe) && $classe)
                    <div class="alert alert-info mb-0">Aucune réclamation trouvée pour cette classe.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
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
    $('#classeSelect').on('change', function() {
        $('#selectClasseForm').submit();
    });

    $('#confirmDeleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var form = $('#deleteForm');
        form.attr('action', '/admin/reclamations/formulaires/' + id);
    });

    @if(isset($classe) && $classe && isset($reclamationsGroupes) && count($reclamationsGroupes))
        $('#example').DataTable();
    @endif

    // Masquer le bouton après publication
    $('#publishAllForm').on('submit', function() {
        $('#publishAllBtn').hide();
    });
});
</script>
@endsection

@section('style')
<style>
    .custom-select-classe {
        border-radius: 20px !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        min-width: 180px;
        font-weight: 500;
        background-color: #f8f9fa;
        transition: border-color 0.2s;
    }
    .custom-select-classe:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.15rem rgba(0,123,255,.15);
    }
</style>
@endsection