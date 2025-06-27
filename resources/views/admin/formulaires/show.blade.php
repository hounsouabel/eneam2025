{{-- Formulaire de détails --}}
@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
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
                <span class="ms-1">
                    @foreach($matieres as $matiere)
                        {{ $matiere }}@if(!$loop->last), @endif
                    @endforeach
                </span>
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
                    @php
                        $matieres = is_array($formulaire->matieres ?? null) ? $formulaire->matieres : array_map('trim', explode(',', $formulaire->matiere));
                        $types = is_array($formulaire->types ?? null) ? $formulaire->types : array_map('trim', explode(',', $formulaire->type_reclamation));
                        $problemes = is_array($formulaire->problemes ?? null) ? $formulaire->problemes : array_map('trim', explode(',', $formulaire->probleme));
                        $notes = is_array($notes ?? null) ? $notes : (isset($notes) ? $notes : []);
                        $count = max(count($matieres), count($types), count($problemes));
                    @endphp
                    @for($i = 0; $i < $count; $i++)
                        <tr>
                            <td>{{ $notes[$i] ?? '-' }}</td>
                            <td>{{ $types[$i] ?? '' }}</td>
                            <td>{{ $problemes[$i] ?? '' }}</td>
                        </tr>
                    @endfor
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
                    <input type="text" name="note_apres" id="note_apres" class="form-control" value="{{ old('note_apres', $formulaire->note_apres) }}">
                </div>
                <div class="mb-3">
                <label for="decision_jury" class="form-label mb-1">Décision du jury</label>
                <select name="decision_jury[]" id="decision_jury" class="form-select w-100" multiple required>
                    <option value="Note validée" {{ (collect(old('decision_jury', explode(';', $formulaire->decision_jury ?? '')))->contains('Note validée')) ? 'selected' : '' }}>Note validée</option>
                    <option value="Erreur de saisie corrigée" {{ (collect(old('decision_jury', explode(';', $formulaire->decision_jury ?? '')))->contains('Erreur de saisie corrigée')) ? 'selected' : '' }}>Erreur de saisie corrigée</option>
                    <option value="Réclamation non fondée" {{ (collect(old('decision_jury', explode(';', $formulaire->decision_jury ?? '')))->contains('Réclamation non fondée')) ? 'selected' : '' }}>Réclamation non fondée</option>
                    <option value="Absence de pièce justificative" {{ (collect(old('decision_jury', explode(';', $formulaire->decision_jury ?? '')))->contains('Absence de pièce justificative')) ? 'selected' : '' }}>Absence de pièce justificative</option>
                    <option value="Autres" {{ (collect(old('decision_jury', explode(';', $formulaire->decision_jury ?? '')))->contains('Autres')) ? 'selected' : '' }}>Autres</option>
                </select>
                <input type="text" name="decision_jury_autre" id="decision_jury_autre" class="form-control mt-2" placeholder="Précisez la décision" style="display: none;" value="{{ old('decision_jury_autre') }}">
            </div>
            <style>
            /* Harmonise la largeur du select2 et du input */
            #decision_jury.select2-hidden-accessible + .select2-container {
                width: 100% !important;
            }
            </style>
            <button type="submit" class="btn btn-primary">Enregistrer le traitement</button>
        </form>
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