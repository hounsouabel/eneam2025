@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

{{-- Ajoutez dans la section CSS --}}
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection

@section('title')
    Gestion des années académiques
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? 'Gestion des années académiques' }}
        @endslot
        @slot('li_1')
            {{ $title ?? 'Années académiques' }}
        @endslot
        @slot('route')
            {{ route('annees.index') }}
        @endslot
        @slot('subtitle')
            {{ $titlepage ?? 'Création' }}
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Créer une année académique
                    </div>
                </div>
                <div class="card-body">
                    {{-- Formulaire de création --}}
                    <form id="annee-form" action="{{ route('annees.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="nom" class="form-label">Nom de l'année académique <span class="text-danger">*</span></label>
                                <input type="text" id="nom" name="nom" class="form-control" required
                                    placeholder="Ex: 2024-2025" value="{{ old('nom') }}">
                                @error('nom')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="debut" class="form-label">Date de début <span class="text-danger">*</span></label>
                                <input type="date" id="debut" name="debut" placeholder="Sélectionnez une date" class="form-control flatpickr" required
                                    value="{{ old('debut') }}">
                                @error('debut')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="fin" class="form-label">Date de fin <span class="text-danger">*</span></label>
                                <input type="date" id="fin" name="fin" placeholder="Sélectionnez une date" class="form-control flatpickr" required
                                    value="{{ old('fin') }}">
                                @error('fin')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Boutons hors du form --}}
                <div class="card-footer">
                    <div class="row">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('annees.index') }}" type="button"
                                class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                style="height: 40px;">
                                <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                            </a>

                            <button type="submit" form="annee-form"
                                class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2"
                                style="height: 40px;">
                                <i class="ri-save-line label-icon align-middle fs-2"></i>
                                <span class="text-btn">Enregistrer</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Ajoutez dans la section Script --}}
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr(".flatpickr", {
            dateFormat: "d/m/Y",
            allowInput: true,
            altInput: true,
            altFormat: "d/m/Y",
        });
    </script>
@endsection