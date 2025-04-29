@extends('layouts.master')

@section('title')
    Génération de QR Code de présence
@endsection

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('title')
        Génération de QR Code
    @endslot
    @slot('li_1')
        Présences
    @endslot
    @slot('route')
        {{ route('presences.index') }}
    @endslot
    @slot('subtitle')
        QR Code
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Générer un QR Code de vérification de présence</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="alert alert-info">
                            <i class="ri-information-line me-2"></i>
                            Ce QR code unique à l'établissement servira à déclencher le processus de vérification de présence par géolocalisation.
                        </div>
                        
                        <form action="{{ route('qrCode.generer') }}" method="POST" class="form-horizontal">
                            @csrf
                            <div class="mb-3">
                                <label for="nom_etablissement" class="form-label">Nom de l'établissement</label>
                                <input type="text" class="form-control" id="nom_etablissement" name="nom_etablissement" value="{{ config('app.etablissement_nom', 'Établissement') }}" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="date_debut" class="form-label">Date de début de validité</label>
                                        <input type="text" class="form-control flatpickr-date" id="date_debut" name="date_debut" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="date_fin" class="form-label">Date de fin de validité</label>
                                        <input type="text" class="form-control flatpickr-date" id="date_fin" name="date_fin" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="precision_geo" class="form-label">Précision géographique requise (mètres)</label>
                                <input type="number" class="form-control" id="precision_geo" name="precision_geo" min="10" max="500" value="100">
                                <small class="form-text text-muted">Distance maximale autorisée par rapport au point central de l'établissement</small>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="enable_export" name="enable_export" checked>
                                    <label class="form-check-label" for="enable_export">
                                        Activer l'export CSV des données de présence
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('presences.index') }}" class="btn btn-light">Annuler</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-qr-code-line me-1"></i> Générer le QR Code
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser Flatpickr pour les sélecteurs de date
        flatpickr('.flatpickr-date', {
            dateFormat: 'Y-m-d H:i',
            enableTime: true,
            time_24hr: true,
            minDate: 'today'
        });
    });
</script>
@endsection