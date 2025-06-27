@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp
@extends($layout)

@section('title')
    Détails de la Délibération
@endsection

@section('css')
    <style>
        .table-responsive {
            max-height: 70vh;
        }
        .table th, .table td {
            white-space: nowrap;
            vertical-align: middle;
            border: 1px solid #dee2e6 !important;   /* bordure visible sur toutes les cellules */
        }
        /* souligner nettement la ligne des UEs */
        .table thead tr:nth-child(2) th {
            border-bottom: 2px solid #343a40 !important;
        }
        .sticky-header th {
            position: sticky;
            top: 0;
            background-color: #f8f9fa;
            z-index: 1;
        }
        .card-title {
            margin-bottom: 0;
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            Détails de la Délibération
        @endslot
        @slot('li_1')
            Délibérations
        @endslot
        @slot('route')
            {{ route('deliberations.index') }}
        @endslot
        @slot('subtitle')
            Détails
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-12 mb-3">
            <div class="d-flex gap-2">
                <a href="{{ route('deliberations.index') }}" class="btn btn-info">
                    <i class="ri-arrow-left-line align-bottom me-1"></i> Retour à la liste
                </a>
              <!--  <a href="{{ route('deliberations.edit', $deliberation->id) }}" class="btn btn-warning">
                    <i class="ri-pencil-line align-bottom me-1"></i> Modifier
                </a> -->
                @if(!$deliberation->isPublier)
                <form action="{{ route('deliberations.publish', $deliberation) }}" method="POST" class="d-inline publish-form">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success">
                        <i class="ri-check-line align-bottom me-1"></i> Publier
                    </button>
                </form>
                @endif
                
            </div>
        </div>
    </div>

    <!-- Informations sur la délibération -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-soft-primary">
                    <h5 class="card-title mb-0">Détails de la Délibération</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="py-1">
                            <strong>Nom:</strong> {{ $deliberation->nom }}
                        </li>
                        <li class="py-1">
                            <strong>Classe:</strong> {{ $deliberation->classes->first()->nom ?? 'Non spécifiée' }}
                        </li>
                        <li class="py-1">
                            <strong>Statut:</strong>
                            <span class="badge {{ $deliberation->isPublier ? 'bg-success' : 'bg-warning' }}">
                                {{ $deliberation->isPublier ? 'Publiée' : 'Non Publiée' }}
                            </span>
                        </li>
                        <li class="py-1">
                            <strong>Période de réclamation:</strong>
                            @if($deliberation->debut_reclamation && $deliberation->fin_reclamation)
                                {{ $deliberation->debut_reclamation->format('d/m/Y') }} au {{ $deliberation->fin_reclamation->format('d/m/Y') }}
                            @else
                                Non spécifiée
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats des Étudiants -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-soft-success">
                    <h5 class="card-title mb-0">Résultats des Étudiants</h5>
                </div>
                <div class="card-body">
                    @php
                        $notes = $deliberation->deliberation_notes;
                    @endphp

                    @if($notes->isEmpty())
                        <div class="alert alert-info">
                            <i class="ri-information-line me-2"></i>
                            Aucun résultat disponible pour cette délibération.
                        </div>
                    @else
                        @php
                            // Décode une note pour bâtir les en-têtes
                            $firstData = json_decode($notes->first()->notes, true);
                            $semestres = $firstData['semestres'] ?? [];
                            $global = $firstData['global'] ?? [];
                        @endphp
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-0">
                                <thead class="table-light sticky-header">
                                    <tr>
                                        <th rowspan="3">#</th>
                                        <th rowspan="3">Matricule</th>
                                        <th rowspan="3">Nom &amp; Prénoms</th>
                                        @foreach($semestres as $sem)
                                            @php
                                                $colspan = 0;
                                                foreach($sem['ues'] as $ue) {
                                                    $colspan += count($ue['ecues']) + 1;
                                                }
                                            @endphp
                                            <th class="text-center" colspan="{{ $colspan }}">{{ $sem['nom'] }}</th>
                                        @endforeach
                                        <th class="text-center" colspan="{{ count($global) }}">Informations générales</th>
                                    </tr>
                                    <tr>
                                        @foreach($semestres as $sem)
                                            @foreach($sem['ues'] as $ueName => $ue)
                                                <th class="text-center" colspan="{{ count($ue['ecues']) + 1 }}">{{ $ueName }}</th>
                                            @endforeach
                                        @endforeach
                                        <th class="text-center" colspan="{{ count($global) }}"></th>
                                    </tr>
                                    <tr>
                                        @foreach($semestres as $sem)
                                            @foreach($sem['ues'] as $ue)
                                                @foreach(array_keys($ue['ecues']) as $ecueName)
                                                    <th>{{ $ecueName }}</th>
                                                @endforeach
                                                <th>Moy. UE</th>
                                            @endforeach
                                        @endforeach
                                        @foreach(array_keys($global) as $gKey)
                                            <th>{{ ucfirst(str_replace('_',' ',$gKey)) }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($notes as $idx => $note)
                                        @php $data = json_decode($note->notes, true); @endphp
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td>{{ $note->matricule }}</td>
                                            <td>
                                                {{ $note->full_name ?? (isset($data['nom_prenom']) && !empty($data['nom_prenom']) 
                                                     ? $data['nom_prenom'] 
                                                     : (($data['nom'] ?? '-') . ' ' . ($data['prenoms'] ?? '-'))) }}
                                            </td>
                                            @foreach($data['semestres'] as $sem)
                                                @foreach($sem['ues'] as $ue)
                                                    @foreach($ue['ecues'] as $val)
                                                        <td class="{{ $val >= 10 ? 'table-success':'table-danger' }}">
                                                            {{ $val !== null ? number_format($val,2) : '-' }}
                                                        </td>
                                                    @endforeach
                                                    <td class="{{ $ue['moy'] >= 10 ? 'table-success':'table-danger' }}">
                                                        {{ isset($ue['moy']) ? number_format($ue['moy'],2) : '-' }}
                                                    </td>
                                                @endforeach
                                            @endforeach
                                            @foreach($data['global'] as $val)
                                                <td>{{ is_numeric($val) ? number_format($val,2) : ($val ?: '-') }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Confirmation pour publication
        document.addEventListener('DOMContentLoaded', function() {
            const publishForm = document.querySelector('.publish-form');
            if (publishForm) {
                publishForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: "Publier cette délibération ?",
                        text: "Les résultats seront visibles par les étudiants.",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonColor: "#28a745",
                        cancelButtonColor: "#6c757d",
                        confirmButtonText: "Oui, publier",
                        cancelButtonText: "Annuler"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            }
        });
    </script>
@endsection
