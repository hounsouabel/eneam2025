@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection

@section('title')
    Gestion des contrats
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? 'Gestion des contrats' }}
        @endslot
        @slot('li_1')
            {{ $title ?? 'Contrats' }}
        @endslot
        @slot('route')
            {{ route('contrats.index') }}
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
                        Créer un contrat
                    </div>
                </div>

                <form action="{{ route('contrats.store') }}" method="POST">
                    @csrf

                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="numero" class="form-label">Numéro du contrat <span class="text-danger">*</span></label>
                                <input type="text" id="numero" name="numero" class="form-control" required
                                    value="{{ old('numero') }}">
                                @error('numero')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="date_contrat" class="form-label">Date du contrat <span class="text-danger">*</span></label>
                                <input type="text" id="date_contrat" name="date_contrat" class="form-control flatpickr" required
                                    value="{{ old('date_contrat') }}" placeholder="Sélectionnez une date">
                                @error('date_contrat')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="fichier" class="form-label">Fichier <span class="text-danger">*</span></label>
                                <input type="file" height="200px" id="fichier" name="fichier" class="form-control" required
                                    value="{{ old('fichier') }}">
                                @error('fichier')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="user_id" class="form-label">Enseignant <span class="text-danger">*</span></label>
                                <select class="form-select" id="user_id" name="user_id" required>
                                    <option value="">Sélectionnez un enseignant</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->nom }} {{ $user->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="cycle_id" class="form-label">Cycle <span class="text-danger">*</span></label>
                                <select class="form-select" id="cycle_id" name="cycle_id" required>
                                    <option value="">Sélectionnez un cycle</option>
                                    @foreach($cycles as $cycle)
                                        <option value="{{ $cycle->id }}" {{ old('cycle_id') == $cycle->id ? 'selected' : '' }}>
                                            {{ $cycle->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('cycle_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div class="col-lg-4">
                                <label for="ufr_id" class="form-label">UFR <span class="text-danger">*</span></label>
                                <select class="form-select" id="ufr_id" name="ufr_id" required>
                                    <option value="">Sélectionnez une UFR</option>
                                    @foreach($ufrs as $ufr)
                                        <option value="{{ $ufr->id }}" {{ old('ufr_id') == $ufr->id ? 'selected' : '' }}>
                                            {{ $ufr->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ufr_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div> --}}

                            <div class="col-lg-4">
                                <label for="annee_id" class="form-label">Année académique <span class="text-danger">*</span></label>
                                <select class="form-select" id="annee_id" name="annee_id" required>
                                    <option value="">Sélectionnez une année</option>
                                    @foreach($annees as $annee)
                                        <option value="{{ $annee->id }}" {{ old('annee_id') == $annee->id ? 'selected' : '' }}>
                                            {{ $annee->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('annee_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('contrats.index') }}" type="button"
                                    class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                    style="height: 40px;">
                                    <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                                </a>

                                <button type="submit"
                                    class="btn btn-success d-flex justify-content-center align-items-center gap-2"
                                    style="height: 40px;">
                                    <i class="ri-save-3-line label-icon align-middle fs-2"></i>
                                    <span class="text-btn">Enregistrer</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr(".flatpickr", {
            dateFormat: "d/m/Y",
            allowInput: true,
            altInput: true,
            altFormat: "d/m/Y",
            locale: "fr",
        });
    </script>
@endsection