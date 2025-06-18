@extends('layouts.master')
@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('Evaluation')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)


@extends($layout)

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
        Résultat
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">QR Code de présence généré</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow-none border">
                            <div class="card-body text-center">
                                <img src="{{ asset('storage/qrcodes/' . $filename) }}" alt="QR Code" class="img-fluid mb-3" style="max-width: 250px;">
                                <h5 class="mt-3">{{ $titre }}</h5>
                                <p class="mb-0">ID Session: {{ $session_id }}</p>
                            </div>
                        </div>
                        <div class="mt-3 text-center">
                            <a href="{{ route('qrCode.telecharger', $filename) }}" class="btn btn-primary">
                                <i class="ri-download-line me-1"></i> Télécharger le QR Code
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card shadow-none border h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Informations</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>Titre:</span>
                                        <span class="fw-medium">{{ $titre }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>Période de validité:</span>
                                        <span class="fw-medium">
                                            {{ \Carbon\Carbon::parse($date_debut)->format('d/m/Y H:i') }} - 
                                            {{ \Carbon\Carbon::parse($date_fin)->format('d/m/Y H:i') }}
                                        </span>
                                    </li>

                                    @if(isset($description) && !empty($description))
                                    <li class="list-group-item">
                                        <span>Description:</span>
                                        <div class="mt-2">{{ $description }}</div>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card shadow-none border">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Export des données</h5>
                            </div>
                            <div class="card-body">

                                    <a href="{{ route('presences.index') }}" class="btn btn-light">
                                        <i class="ri-arrow-left-line me-1"></i> Retour à la liste
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection