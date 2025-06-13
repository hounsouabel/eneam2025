@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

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
                <h4 class="card-title mb-0">Générer un QR Code pour la vérification de présence</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="alert alert-info">
                            <i class="ri-information-line me-2"></i>
                            Ce QR code servira à déclencher le processus de vérification de présence pour la période spécifiée.
                        </div>
                        
                        <form action="{{ route('qrCode.generer') }}" method="POST" class="form-horizontal" id="qrForm">
                            @csrf
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre du QR Code</label>
                                <input type="text" class="form-control" id="titre" name="titre" placeholder="Ex: Présences Semestre 1" required>
                            </div>
                        
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="date_debut" class="form-label">Date de début</label>
                                        <input type="text" class="form-control flatpickr-date" id="date_debut" name="date_debut" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="date_fin" class="form-label">Date de fin</label>
                                        <input type="text" class="form-control flatpickr-date" id="date_fin" name="date_fin" required>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="mb-3">
                                <label for="description" class="form-label">Description (optionnel)</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Informations complémentaires sur cette session de présence"></textarea>
                            </div>
                        
                            <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="enable_export" name="enable_export" value="1" checked>
                                        <input type="hidden" name="enable_export" value="0">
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
    
    // Gestion de la soumission du formulaire
    const form = document.getElementById('qrForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            // Vérifier que les dates sont valides
            const dateDebut = document.getElementById('date_debut').value;
            const dateFin = document.getElementById('date_fin').value;
            
            if (!dateDebut || !dateFin) {
                event.preventDefault();
                alert('Veuillez sélectionner des dates valides');
                return false;
            }
            
            // Si tout est OK, le formulaire sera soumis normalement
        });
    }
});
</script>
@endsection