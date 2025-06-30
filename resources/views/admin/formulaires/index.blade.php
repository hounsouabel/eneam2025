@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des réclamations étudiantes
@endsection

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <style>
    /* Switch (Publié) */
    .switch {
      --switch-width: 46px;
      --switch-height: 24px;
      --switch-bg: rgb(244, 89, 89);
      --switch-checked-bg: rgb(0, 218, 80);
      --switch-offset: calc((var(--switch-height) - var(--circle-diameter)) / 2);
      --switch-transition: all .2s cubic-bezier(0.27, 0.2, 0.25, 1.51);
      --circle-diameter: 18px;
      --circle-bg: #fff;
      --circle-shadow: 1px 1px 2px rgba(146, 146, 146, 0.45);
      --circle-checked-shadow: -1px 1px 2px rgba(163, 163, 163, 0.45);
      --circle-transition: var(--switch-transition);
      --icon-transition: all .2s cubic-bezier(0.27, 0.2, 0.25, 1.51);
      --icon-cross-color: var(--switch-bg);
      --icon-cross-size: 6px;
      --icon-checkmark-color: var(--switch-checked-bg);
      --icon-checkmark-size: 10px;
      --effect-width: calc(var(--circle-diameter) / 2);
      --effect-height: calc(var(--effect-width) / 2 - 1px);
      --effect-bg: var(--circle-bg);
      --effect-border-radius: 1px;
      --effect-transition: all .2s ease-in-out;
    }
    .switch input { display: none; }
    .switch { display: inline-block; }
    .switch svg { transition: var(--icon-transition); position: absolute; height: auto; }
    .switch .checkmark { width: var(--icon-checkmark-size); color: var(--icon-checkmark-color); transform: scale(0);}
    .switch .cross { width: var(--icon-cross-size); color: var(--icon-cross-color);}
    .slider {
      box-sizing: border-box;
      width: var(--switch-width);
      height: var(--switch-height);
      background: var(--switch-bg);
      border-radius: 999px;
      display: flex;
      align-items: center;
      position: relative;
      transition: var(--switch-transition);
      cursor: pointer;
    }
    .circle {
      width: var(--circle-diameter);
      height: var(--circle-diameter);
      background: var(--circle-bg);
      border-radius: inherit;
      box-shadow: var(--circle-shadow);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--circle-transition);
      z-index: 1;
      position: absolute;
      left: var(--switch-offset);
    }
    .slider::before {
      content: "";
      position: absolute;
      width: var(--effect-width);
      height: var(--effect-height);
      left: calc(var(--switch-offset) + (var(--effect-width) / 2));
      background: var(--effect-bg);
      border-radius: var(--effect-border-radius);
      transition: var(--effect-transition);
    }
    .switch input:checked+.slider { background: var(--switch-checked-bg);}
    .switch input:checked+.slider .checkmark { transform: scale(1);}
    .switch input:checked+.slider .cross { transform: scale(0);}
    .switch input:checked+.slider::before {
      left: calc(100% - var(--effect-width) - (var(--effect-width) / 2) - var(--switch-offset));
    }
    .switch input:checked+.slider .circle {
      left: calc(100% - var(--circle-diameter) - var(--switch-offset));
      box-shadow: var(--circle-checked-shadow);
    }
    .switch .slider {
        border: none !important;
        box-shadow: none !important;
    }
    .switch {
        border: none !important;
        box-shadow: none !important;
    }

    .no-border-right {
        border-right: none !important;
    }

    #example td:nth-child(10),
    #example th:nth-child(10) {
        border-right: none !important;
        border-left: none !important;
    }

    #example td.no-border-right,
#example th.no-border-right {
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
}

#example td.no-border-right {
    width: 60px;
    min-width: 60px;
    max-width: 70px;
    padding-left: 0;
    padding-right: 0;
    text-align: center;
}

#example,
#example tr,
#example th,
#example td {
    border-right: none !important;
    border-left: none !important;
    border: none !important;
    box-shadow: none !important;
    background-clip: padding-box !important;
}

#example td.no-border-right,
#example th.no-border-right {
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    position: relative;
    z-index: 2;
}

#example td.no-border-right::before,
#example td.no-border-right::after {
    display: none !important;
    border: none !important;
    background: none !important;
    content: none !important;
}

    /* Badge Statut */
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
                                <th>Notes actuelles</th>
                                <th>Notes finales</th>
                                <th>Motifs</th>
                                <th>Commentaires</th>
                                <th>Statut</th>
                                <th class="no-border-right">Publié</th>
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                            <tbody>
                                @foreach($formulairesGroupes as $matricule => $reclamations)
                                    @php
                                        $rowspan = 0;
                                        foreach($reclamations as $rec) {
                                            $rowspan += count($rec['matieres']);
                                        }
                                        $first = true;
                                    @endphp
                                    @foreach($reclamations as $formulaire)
                                        @php
                                            $count = count($formulaire['matieres']);
                                        @endphp
                                        @for($i = 0; $i < $count; $i++)
                                            <tr>
                                                @if($first && $i === 0)
                                                    <td rowspan="{{ $rowspan }}">{{ $formulaire['matricule'] }}</td>
                                                    <td rowspan="{{ $rowspan }}">{{ $formulaire['nom'] }}</td>
                                                    <td rowspan="{{ $rowspan }}">{{ $formulaire['prenom'] }}</td>
                                                    @php $first = false; @endphp
                                                @endif
                                                <td>{{ $formulaire['matieres'][$i] ?? '' }}</td>
                                                <td>{{ $formulaire['notes'][$i] ?? '-' }}</td>
                                                <td>{{ $formulaire['note_apres'] ?? '-' }}</td>
                                                <td>{{ $formulaire['types'][$i] ?? '' }}</td>
                                                <td>{{ $formulaire['problemes'][$i] ?? '' }}</td>
                                                <td>
                                                    @php
                                                        $statut = $formulaire['statuts'][$i] ?? '-';
                                                        $isTraite = in_array(strtolower(trim($statut)), ['traité', 'traite', 'traitée', 'traitee']);
                                                    @endphp
                                                    <span class="badge-statut{{ $isTraite ? ' traite' : '' }}">
                                                        {{ ucfirst($isTraite ? 'Traitée' : $statut) }}
                                                    </span>
                                                </td>
                                                <td class="no-border-right">
                                                    @php $isPublie = !empty($formulaire['is_publies'][$i]) && $formulaire['is_publies'][$i]; @endphp
                                                    <button type="button"
                                                        class="switch"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmPublishModal"
                                                        data-action="{{ route('reclamations.formulaires.publish', [$formulaire['id'], $i]) }}"
                                                        {{ $isPublie ? 'disabled' : '' }}>
                                                        <input type="checkbox" {{ $isPublie ? 'checked' : '' }} disabled>
                                                        <div class="slider">
                                                            <div class="circle">
                                                                <!-- SVGs ici -->
                                                                <svg class="cross" ...></svg>
                                                                {{-- <svg class="checkmark" ...></svg> --}}
                                                            </div>
                                                        </div>
                                                    </button>
                                                </td>
                                                @if($i === 0)
                                                <td rowspan="{{ $count }}">
                                                    <div class="btn-group rounded-0" role="group">
                                                        @if(!$isPublie)
                                                            <a href="{{ route('reclamations.formulaires.show', $formulaire['id']) }}" class="btn rounded-0 btn-sm btn-info me-2" title="Traiter la réclamation">
                                                                <i class="mdi mdi-clipboard-check-outline"></i>
                                                            </a>
                                                        @else
                                                            <button class="btn rounded-0 btn-sm btn-info me-2" title="Déjà publié" disabled>
                                                                <i class="mdi mdi-clipboard-remove-outline"></i>
                                                            </button>
                                                        @endif
                                                        {{-- Icône pour accéder au récapitulatif --}}
                                                        <a href="{{ route('reclamations.formulaires.recap', $formulaire['id']) }}" class="btn rounded-0 btn-sm btn-primary me-2" title="Voir le récapitulatif">
                                                            <i class="mdi mdi-file-document-outline"></i>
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
                            @endforeach
                        </tbody>
                    </table>
                    @if(isset($classe) && $classe && count($formulaires))
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmPublishAllModal">
                        <i class="mdi mdi-upload-multiple"></i> Publier toutes les réclamations traitées
                    </button>
                </div>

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
            @endif
        </div>
                    @elseif(isset($classe) && $classe)
                        <div class="alert alert-info mb-0">Aucune réclamation trouvée pour cette classe.</div>
                    @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de publication -->
<div class="modal fade" id="confirmPublishModal" tabindex="-1" aria-labelledby="confirmPublishModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="publishForm" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="confirmPublishModalLabel">Confirmer la publication</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
            <strong>Attention :</strong> Après publication, il ne sera plus possible de traiter cette réclamation.<br>
            Voulez-vous vraiment publier cette réclamation ?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">Publier</button>
        </div>
      </form>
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

    $('#confirmPublishModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var action = button.data('action');
        $('#publishForm').attr('action', action);
    });

    @if(isset($classe) && $classe && count($formulaires))
        $('#example').DataTable();
    @endif
});
</script>
@endsection