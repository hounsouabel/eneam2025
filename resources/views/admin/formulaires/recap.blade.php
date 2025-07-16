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

@section('title', 'Récapitulatif du traitement')

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <div class="rounded shadow mb-4" style="background: linear-gradient(90deg, #0a3d62 0%, #3c6382 100%); color: #fff; padding: 32px 24px 16px 24px; position: relative;">
        <h2 class="mb-2" style="font-weight: bold; color: #fff">Récapitulatif du traitement</h2>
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
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3" style="color:#0a3d62;"><i class="mdi mdi-book-open-variant"></i> Notes</h5>
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Matière</th>
                        <th>Note avant</th>
                        <th>Note après</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($matieres as $i => $matiere)
                        <tr>
                            <td>{{ $matiere }}</td>
                            <td>{{ $notes_avant[$i] ?? '-' }}</td>
                            <td>
                                @if(($notes_apres[$i] ?? null) != ($notes_avant[$i] ?? null))
                                    <span class="badge bg-success">{{ $notes_apres[$i] ?? '-' }}</span>
                                @else
                                    {{ $notes_apres[$i] ?? '-' }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <hr>
            <h5 class="mb-2" style="color:#0a3d62;"><i class="mdi mdi-account-tie"></i> Décision du jury</h5>
            <ul>
                @forelse($decisions as $decision)
                    <li>{{ $decision }}</li>
                @empty
                    <li>Aucune décision enregistrée.</li>
                @endforelse
            </ul>
            <a href="{{ route('reclamations.formulaires.index', ['classe' => $formulaire->classe]) }}" class="btn btn-secondary mt-3">
                <i class="mdi mdi-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>
</div>
@endsection