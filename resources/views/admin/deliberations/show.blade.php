@extends('layouts.master')

@push('styles')
<style>
    .table-responsive {
        max-height: 70vh; /* Adjust as needed */
    }
    .table th, .table td {
        white-space: nowrap; /* Prevent text wrapping */
        vertical-align: middle;
    }
    .sticky-header th {
        position: sticky;
        top: 0;
        background-color: #f8f9fa; /* Match with card-header or table background */
        z-index: 1;
    }
    .card-title {
        margin-bottom: 0;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Bouton Retour -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('deliberations.index') }}" class="btn btn-info">
                <i class="ri-arrow-left-line"></i> Retour à la liste
            </a>
            <a href="{{ route('deliberations.edit', $deliberation->id) }}" class="btn btn-warning">
                <i class="ri-pencil-line"></i> Modifier
            </a>
            @if(!$deliberation->is_final)
            <form action="{{ route('deliberations.publish', $deliberation->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success">
                    <i class="ri-check-line"></i> Publier la Délibération
                </button>
            </form>
            @endif
            <a href="{{ route('deliberations.download', $deliberation->id) }}" class="btn btn-primary">
                <i class="ri-download-2-line"></i> Télécharger le PV (Excel)
            </a>
        </div>
    </div>

    <!-- Informations sur la Délibération -->
    <div class="card shadow-sm border-primary mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="card-title text-white">Détails de la Délibération</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Type:</strong> {{ $deliberation->type ?? 'N/A' }}</p>
                    <p><strong>Date:</strong> {{ $deliberation->date_deliberation ? $deliberation->date_deliberation->format('d/m/Y') : 'N/A' }}</p>
                    <p><strong>Année Académique:</strong> {{ $deliberation->anneeScolaire->nom ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">                    <p><strong>Département:</strong> {{ $deliberation->departement ?? ($deliberation->class && $deliberation->class->filiere && $deliberation->class->filiere->departement ? $deliberation->class->filiere->departement->nom : 'N/A') }}</p>
                    <p><strong>Option/Filière:</strong> {{ $deliberation->option ?? ($deliberation->class && $deliberation->class->filiere ? $deliberation->class->filiere->nom : 'N/A') }}</p>
                    <p><strong>Niveau:</strong> {{ $deliberation->niveau ?? ($deliberation->class && $deliberation->class->niveau ? $deliberation->class->niveau->nom : 'N/A') }}</p>
                    <p><strong>Classe:</strong> {{ $deliberation->class->nom ?? 'N/A' }}</p>
                    <p><strong>Statut:</strong> <span class="badge bg-{{ $deliberation->is_final ? 'success' : 'warning' }}">{{ $deliberation->is_final ? 'Publiée' : 'Non Publiée' }}</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats des Étudiants -->
    <div class="card shadow-sm border-success">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="card-title text-white">Résultats des Étudiants</h5>
        </div>
        <div class="card-body p-0">
            @if($deliberation->resultats && $deliberation->resultats->count() > 0)
                @php
                    $ues = $deliberation->deliberationUes->sortBy('nom_ue');
                @endphp
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-bordered mb-0">
                        <thead class="sticky-header">
                            <tr>
                                <th>#</th>
                                <th>Matricule</th>
                                <th>Nom & Prénoms</th>
                                @foreach($ues as $ue)
                                    @foreach($ue->deliberationEcues->sortBy('nom_ecue') as $ecue)
                                        <th title="{{ $ue->nom_ue }} - {{ $ecue->nom_ecue }}">ECUE: {{ Str::limit($ecue->nom_ecue, 15) }}</th>
                                    @endforeach
                                    <th title="Moyenne {{ $ue->nom_ue }}">Moy. UE: {{ Str::limit($ue->nom_ue, 15) }}</th>
                                @endforeach
                                <!-- Colonnes de résultats globaux -->
                                <th title="Nombre d'UE Validées (Semestriel)">UE Val. (S)</th>
                                <th title="Total Crédits Validés (Semestriel)">Crédits Val. (S)</th>
                                <th title="Moyenne Générale (Semestrielle)">Moy. Gén. (S)</th>
                                <th title="Décision (Semestrielle)">Décision (S)</th>
                                <th title="Session (Semestrielle)">Session (S)</th>
                                <th title="Mention (Semestrielle)">Mention (S)</th>
                                
                                <th title="Nombre d'UE Validées (Annuel)">UE Val. (A)</th>
                                <th title="Total Crédits Validés (Annuel)">Crédits Val. (A)</th>
                                <th title="Moyenne Générale (Annuelle)">Moy. Gén. (A)</th>
                                <th title="Décision (Annuelle)">Décision (A)</th>
                                <th title="Session (Annuelle)">Session (A)</th>
                                <th title="Mention (Annuelle)">Mention (A)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deliberation->resultats as $index => $resultat)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $resultat->matricule_etudiant ?? 'N/A' }}</td>
                                    <td>{{ $resultat->nom_etudiant ?? 'N/A' }}</td>
                                    @foreach($ues as $ue)
                                        @foreach($ue->deliberationEcues->sortBy('nom_ecue') as $ecue)
                                            @php
                                                $noteEcue = $resultat->deliberationStudentNotes->where('deliberation_ecue_id', $ecue->id)->first();
                                            @endphp
                                            <td>{{ $noteEcue ? (is_numeric($noteEcue->note) ? number_format($noteEcue->note, 2, ',', ' ') : $noteEcue->note) : '-' }}</td>
                                        @endforeach
                                        @php
                                            $moyenneUe = $resultat->deliberationStudentUeMoyennes->where('deliberation_ue_id', $ue->id)->first();
                                        @endphp
                                        <td><strong>{{ $moyenneUe ? number_format($moyenneUe->moyenne, 2, ',', ' ') : '-' }}</strong></td>
                                    @endforeach
                                    <!-- Affichage des résultats globaux -->
                                    <td>{{ $resultat->nombre_ue_valide_semestriel ?? '-' }}</td>
                                    <td>{{ $resultat->total_credits_valides_semestriel ?? '-' }}</td>
                                    <td>{{ is_numeric($resultat->moyenne_generale_semestrielle) ? number_format($resultat->moyenne_generale_semestrielle, 2, ',', ' ') : ($resultat->moyenne_generale_semestrielle ?? '-') }}</td>
                                    <td>{{ $resultat->decision_semestrielle ?? '-' }}</td>
                                    <td>{{ $resultat->session_semestrielle ?? '-' }}</td>
                                    <td>{{ $resultat->mention_semestrielle ?? '-' }}</td>

                                    <td>{{ $resultat->nombre_ue_valide_annuel ?? '-' }}</td>
                                    <td>{{ $resultat->total_credits_valides_annuel ?? '-' }}</td>
                                    <td>{{ is_numeric($resultat->moyenne_generale_annuelle) ? number_format($resultat->moyenne_generale_annuelle, 2, ',', ' ') : ($resultat->moyenne_generale_annuelle ?? '-') }}</td>
                                    <td>{{ $resultat->decision_annuelle ?? '-' }}</td>
                                    <td>{{ $resultat->session_annuelle ?? '-' }}</td>
                                    <td>{{ $resultat->mention_annuelle ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info m-3">Aucun résultat étudiant trouvé pour cette délibération.</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Vous pouvez ajouter du JS spécifique ici si nécessaire
</script>
@endpush
