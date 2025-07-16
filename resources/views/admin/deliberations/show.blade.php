@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp
@extends($layout)

@section('title')
    Détails de la Délibération
@endsection

@push('styles')
<style>
    .student-card {
        transition: all 0.3s ease;
        border-left: 4px solid #17a2b8; /* Info color */
    }
    .student-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .student-card .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
    .decision-badge {
        font-size: 1.1rem;
        padding: 0.5em 0.8em;
    }
    .accordion-button:not(.collapsed) {
        color: #fff;
        background-color: #007bff;
    }
    .ue-table th, .ue-table td {
        padding: 0.5rem;
        vertical-align: middle;
    }
    .ue-name {
        font-weight: 600;
        color: #495057;
    }
    .note-final {
        font-weight: bold;
    }
    .note-admis {
        color: #28a745;
    }
    .note-ajourne {
        color: #dc3545;
    }
    .search-bar {
        position: sticky;
        top: 60px; /* Adjust based on your header's height */
        z-index: 1000;
        background-color: #ffffff;
        padding: 1rem 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
</style>
@endpush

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

    <!-- Informations sur la délibération -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ $deliberation->nom }}</h5>
                    <span class="badge {{ $deliberation->isPublier ? 'bg-success' : 'bg-warning' }} fs-6">
                        {{ $deliberation->isPublier ? 'Publiée' : 'Non Publiée' }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Classe:</strong> {{ $deliberation->classes->first()->nom ?? 'Non spécifiée' }}</p>
                            <p class="mb-0"><strong>Période de réclamation:</strong>
                                @if($deliberation->debut_reclamation && $deliberation->fin_reclamation)
                                    {{ \Carbon\Carbon::parse($deliberation->debut_reclamation)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($deliberation->fin_reclamation)->format('d/m/Y') }}
                                @else
                                    Non spécifiée
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 text-md-end">
                             <div class="d-flex gap-2 justify-content-md-end">
                                <a href="{{ route('deliberations.index') }}" class="btn btn-info">
                                    <i class="ri-arrow-left-line align-bottom me-1"></i> Retour
                                </a>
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
                </div>
            </div>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div class="row search-bar mb-3">
        <div class="col-12">
            <input type="text" id="student-search" class="form-control form-control-lg" placeholder="Rechercher un étudiant par nom ou matricule...">
        </div>
    </div>

    <!-- Résultats des Étudiants -->
    <div class="row" id="students-list">
        @php
            $notes = $deliberation->deliberation_notes;
        @endphp

        @if($notes->isEmpty())
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="ri-information-line me-2"></i>
                    Aucun résultat disponible pour cette délibération.
                </div>
            </div>
        @else
            @foreach($notes as $note)
                @php
                    $data = json_decode($note->notes, true);
                    $semestres = $data['semestres'] ?? [];
                    $global = $data['global'] ?? [];
                    $decision = $global['decision'] ?? 'N/A';
                    $decisionClass = str_contains(strtolower($decision), 'admis') ? 'success' : (str_contains(strtolower($decision), 'ajourn') ? 'danger' : 'secondary');
                @endphp
                <div class="col-xl-6 student-card-wrapper" data-name="{{ $note->full_name }}" data-matricule="{{ $note->matricule }}">
                    <div class="card student-card mb-4">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">{{ $note->full_name }}</h6>
                                    <small class="text-muted">{{ $note->matricule }}</small>
                                </div>
                                <span class="badge bg-{{ $decisionClass }} decision-badge">{{ $decision }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <strong>Moyenne Annuelle:</strong>
                                <span class="fs-5 fw-bold text-primary">{{ number_format($global['moyenne_annuelle'] ?? 0, 2) }}</span>
                            </div>

                            <div class="accordion" id="accordion-{{ $note->id }}">
                                @foreach($semestres as $semKey => $sem)
                                    @if(!empty($sem['ues']))
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-{{ $note->id }}-{{$semKey}}">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $note->id }}-{{$semKey}}" aria-expanded="false" aria-controls="collapse-{{ $note->id }}-{{$semKey}}">
                                                {{ $sem['nom'] }}
                                            </button>
                                        </h2>
                                        <div id="collapse-{{ $note->id }}-{{$semKey}}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $note->id }}-{{$semKey}}" data-bs-parent="#accordion-{{ $note->id }}">
                                            <div class="accordion-body p-0">
                                                <table class="table table-sm ue-table mb-0">
                                                    @foreach($sem['ues'] as $ueName => $ue)
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="2" class="ue-name bg-light">{{ $ueName }}</td>
                                                                <td class="text-end bg-light note-final {{ (is_numeric($ue['moy'] ?? null) && $ue['moy'] >= 10) ? 'note-admis' : 'note-ajourne' }}">
                                                                    Moy. UE: {{ is_numeric($ue['moy'] ?? null) ? number_format($ue['moy'], 2) : ($ue['moy'] ?? 'N/A') }}
                                                                </td>
                                                            </tr>
                                                            @foreach($ue['ecues'] as $ecueName => $ecueNote)
                                                            <tr>
                                                                <td style="width: 10px;"></td>
                                                                <td>{{ $ecueName }}</td>
                                                                <td class="text-end {{ ($ecueNote ?? 0) >= 10 ? 'note-admis' : 'note-ajourne' }}">
                                                                    {{ is_numeric($ecueNote) ? number_format($ecueNote, 2) : $ecueNote }}
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation pour publication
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

    // Logique de recherche
    const searchInput = document.getElementById('student-search');
    const studentCards = document.querySelectorAll('.student-card-wrapper');

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            studentCards.forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const matricule = card.dataset.matricule.toLowerCase();
                if (name.includes(searchTerm) || matricule.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});
</script>
@endpush