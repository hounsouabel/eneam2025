@extends('layouts.master')
@section('title')
    QR Code généré
@endsection
@section('content')
@component('components.breadcrumb')
    @slot('title')
        QR Code généré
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
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">QR Code pour la séance</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-success">
                    <p><i class="ri-check-double-line me-2"></i> Le QR Code a été généré avec succès !</p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="qrcode-details mb-4">
                            <h5>Détails de la séance</h5>
                            <p><strong>Module:</strong> {{ $module->name }}</p>
                            <p><strong>Classe:</strong> {{ $class->name }}</p>
                            <p><strong>Type:</strong> {{ $seance_type }}</p>
                            <p><strong>Date:</strong> {{ $date_seance }}</p>
                            <p><strong>Heure début:</strong> {{ $heure_debut }}</p>
                            <p><strong>Heure fin:</strong> {{ $heure_fin }}</p>
                            <p><strong>Code de séance:</strong> <code>{{ $code_seance }}</code></p>
                        </div>
                        <div class="mb-3">
                            <a href="{{ route('presences.index') }}" class="btn btn-primary me-2">
                                <i class="ri-arrow-left-line me-1"></i> Retour à la liste
                            </a>
                            <a href="{{ route('presences.print.qrcode', ['code' => $code_seance]) }}" class="btn btn-success" target="_blank">
                                <i class="ri-printer-line me-1"></i> Imprimer le QR Code
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="qrcode-container p-3 border rounded">
                            <img src="data:image/png;base64,{{ $qrcode }}" alt="QR Code" class="img-fluid">
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('presences.download.qrcode', ['code' => $code_seance]) }}" class="btn btn-info">
                                <i class="ri-download-2-line me-1"></i> Télécharger le QR Code
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection