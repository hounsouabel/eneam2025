{{-- resources/views/admin/formulaires/show.blade.php --}}
@extends('layouts.master')

@section('title')
    Détail de la réclamation
@endsection

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <div class="rounded shadow" style="background: linear-gradient(90deg, #0a3d62 0%, #3c6382 100%); color: #fff; padding: 32px 24px 16px 24px; position: relative;">
    <h2 class="mb-2" style="font-weight: bold; color: #fff">Fiche de réclamation académique</h2>
    <div style="position: absolute; top: 24px; right: 32px; font-size: 1.2rem;">
        <span style="font-weight: bold;">N°</span> {{ $formulaire->id }}
    </div>
    <div class="row mt-3">
        <div class="col-md-6 mb-2">
            <strong>Classe :</strong> {{ $formulaire->classe }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Date de délibération :</strong> {{ $formulaire->date_delibaration }}
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 mb-2">
            <strong>Date de la demande :</strong> {{ $formulaire->date_demande }}
        </div>
    </div>
    {{-- Ajout des infos Nom, Prénom, Matricule, Matière --}}
    @php
        $matieres = is_array($formulaire->matieres ?? null) ? $formulaire->matieres : array_map('trim', explode(',', $formulaire->matiere));
    @endphp
    <div class="row mb-2">
        <div class="col-md-6 mb-2">
            <strong>Nom :</strong> {{ $formulaire->nom }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Prénom :</strong> {{ $formulaire->prenom }}
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-6 mb-2">
            <strong>Matricule :</strong> {{ $formulaire->matricule }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Matière :</strong>
            @foreach($matieres as $matiere)
                {{ $matiere }}@if(!$loop->last), @endif
            @endforeach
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
                <label for="decision_jury" class="form-label">Décision du jury</label>
                <textarea name="decision_jury" id="decision_jury" class="form-control" required>{{ old('decision_jury', $formulaire->decision_jury) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer le traitement</button>
        </form>
    </div>
</div>
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('reclamations.formulaires.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
@endsection