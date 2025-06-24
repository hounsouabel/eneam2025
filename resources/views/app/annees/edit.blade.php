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
    {{ $titlepage ?? 'Édition' }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Modifier une année académique
                    </div>
                </div>

                <form action="{{ route('annees.update', $annee->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="nom" class="form-label">Nom de l'année académique <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="nom" name="nom" class="form-control" required
                                    placeholder="Ex: 2024-2025" value="{{ old('nom', $annee->nom) }}">
                                @error('nom')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="debut" class="form-label">Date de début <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="debut" name="debut" class="form-control flatpickr" required
                                    value="{{ old('debut', $annee->debut ? \Carbon\Carbon::parse($annee->debut)->format('d/m/Y') : '') }}"
                                    placeholder="Sélectionnez une date">
                                @error('debut')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="fin" class="form-label">Date de fin <span class="text-danger">*</span></label>
                                <input type="text" id="fin" name="fin" class="form-control flatpickr" required
                                    value="{{ old('fin', $annee->fin ? \Carbon\Carbon::parse($annee->fin)->format('d/m/Y') : '') }}">
                                @error('fin')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('annees.index') }}" type="button"
                                    class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                    style="height: 40px;">
                                    <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                                </a>

                                <button type="submit"
                                    class="btn btn-warning d-flex justify-content-center align-items-center gap-2"
                                    style="height: 40px;">
                                    <i class="ri-edit-2-line label-icon align-middle fs-2"></i>
                                    <span class="text-btn">Mettre à jour</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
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