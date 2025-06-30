{{-- Formulaire de détails --}}
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp

@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)

@section('title')
    Détail de la réclamation
@endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <div class="rounded shadow" style="background: linear-gradient(90deg, #0a3d62 0%, #3c6382 100%); color: #fff; padding: 32px 24px 16px 24px; position: relative;">
        <h2 class="mb-2" style="font-weight: bold; color: #fff">Informations de réclamations</h2>
        <div style="position: absolute; top: 24px; right: 32px; font-size: 1.2rem;">
            <span style="font-weight: bold;">N°</span> {{ $formulaire->id }}
        </div>
        <div class="row mt-3">
            <div class="col-md-4 mb-2">
                <strong>Nom :</strong>
                <span class="ms-1">{{ $formulaire->nom }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Prénom :</strong>
                <span class="ms-1">{{ $formulaire->prenom }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Matricule :</strong>
                <span class="ms-1">{{ $formulaire->matricule }}</span>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-4 mb-2">
                <strong>Classe :</strong>
                <span class="ms-1">{{ $formulaire->classe }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Date de la demande :</strong>
                <span class="ms-1">{{ $formulaire->date_demande }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Date de délibération :</strong>
                <span class="ms-1">{{ $formulaire->date_delibaration }}</span>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-12 mb-2">
                <strong>Matière :</strong>
                <span class="ms-1">{{ $matiere }}</span>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body p-4">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Note</th>
                        <th>Type de réclamation</th>
                        <th>Problème</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $note ?? '-' }}</td>
                        <td>{{ $type ?? '' }}</td>
                        <td>{{ $probleme ?? '' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
<div class="card shadow-sm mt-4">
    <div class="card-body">
        <form method="POST" action="{{ route('reclamations.formulaires.traiter', $formulaire->id) }}">
            @csrf
            <div class="mb-3">
                <label for="note_apres" class="form-label">Nouvelle note (si changement)</label>
                <input type="text" name="note_apres" id="note_apres" class="form-control"
                    value="{{ old('note_apres', $note_apres) }}">
            </div>
            <div class="mb-3">
                <label for="decision_jury" class="form-label mb-1">Décision du jury</label>
                <select name="decision_jury[]" id="decision_jury" class="form-select w-100" multiple required>
                    @php
                        $decisionValues = collect(old('decision_jury', $decision ? explode(',', $decision) : []));
                    @endphp
                    <option value="Note validée" {{ $decisionValues->contains('Note validée') ? 'selected' : '' }}>Note validée</option>
                    <option value="Erreur de saisie corrigée" {{ $decisionValues->contains('Erreur de saisie corrigée') ? 'selected' : '' }}>Erreur de saisie corrigée</option>
                    <option value="Note modifiée après vérification" {{ $decisionValues->contains('Note modifiée après vérification') ? 'selected' : '' }}>Note modifiée après vérification</option>
                    <option value="Réclamation acceptée" {{ $decisionValues->contains('Réclamation acceptée') ? 'selected' : '' }}>Réclamation acceptée</option>
                    <option value="Réclamation partiellement acceptée" {{ $decisionValues->contains('Réclamation partiellement acceptée') ? 'selected' : '' }}>Réclamation partiellement acceptée</option>
                    <option value="Réclamation non fondée" {{ $decisionValues->contains('Réclamation non fondée') ? 'selected' : '' }}>Réclamation non fondée</option>
                    <option value="Absence de pièce justificative" {{ $decisionValues->contains('Absence de pièce justificative') ? 'selected' : '' }}>Absence de pièce justificative</option>
                    <option value="Erreur non constatée" {{ $decisionValues->contains('Erreur non constatée') ? 'selected' : '' }}>Erreur non constatée</option>
                    <option value="Demande hors délai" {{ $decisionValues->contains('Demande hors délai') ? 'selected' : '' }}>Demande hors délai</option>
                    <option value="Dossier incomplet" {{ $decisionValues->contains('Dossier incomplet') ? 'selected' : '' }}>Dossier incomplet</option>
                    <option value="Absence non justifiée" {{ $decisionValues->contains('Absence non justifiée') ? 'selected' : '' }}>Absence non justifiée</option>
                    <option value="Erreur matérielle rectifiée" {{ $decisionValues->contains('Erreur matérielle rectifiée') ? 'selected' : '' }}>Erreur matérielle rectifiée</option>
                    <option value="Erreur d’anonymat corrigée" {{ $decisionValues->contains('Erreur d’anonymat corrigée') ? 'selected' : '' }}>Erreur d’anonymat corrigée</option>
                    <option value="Erreur de calcul corrigée" {{ $decisionValues->contains('Erreur de calcul corrigée') ? 'selected' : '' }}>Erreur de calcul corrigée</option>
                    <option value="Aucune modification apportée" {{ $decisionValues->contains('Aucune modification apportée') ? 'selected' : '' }}>Aucune modification apportée</option>
                    <option value="Autres" {{ $decisionValues->contains('Autres') ? 'selected' : '' }}>Autres</option>
                </select>
                <input type="text" name="decision_jury_autre" id="decision_jury_autre" class="form-control mt-2"
                    placeholder="Précisez la décision" style="display: none;" value="{{ old('decision_jury_autre') }}">
                <input type="hidden" name="matiere_index" value="{{ $matiereIndex }}">
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer le traitement</button>
        </form>
    </div>
</div>
</div>
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('reclamations.formulaires.index', ['classe' => $formulaire->classe]) }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
@endsection
@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#decision_jury').select2({
        placeholder: "Sélectionnez une ou plusieurs décisions",
        width: '100%',
        closeOnSelect: false
    });

    function toggleAutreDecision() {
        let values = $('#decision_jury').val() || [];
        if (values.includes('Autres')) {
            $('#decision_jury_autre').show();
        } else {
            $('#decision_jury_autre').hide();
        }
    }
    $('#decision_jury').on('change', toggleAutreDecision);
    toggleAutreDecision();
});
</script>
@endsection