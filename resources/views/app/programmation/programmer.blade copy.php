@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Programmation - {{ $cours->classe->nom }} - Semestre {{ $cours->semestre }}
@endsection
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('build/css/flatpickr.min.css')}}">
    <link href="{{ URL::asset('build/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Programmation des cours' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Programmations' }}
    @endslot
    @slot('route')
    {{ route('programmation.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Liste' }}
    @endslot
    @endcomponent

    {{-- @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}

    <form action="{{ route('programmation.update') }}" method="post">
        @csrf
        <input type="hidden" name="cours" value="{{ $cours->id }}">
        <div class="border card rounded-0">
            <div class="card-header">
                <h2 class="card-title">{{ $cours->ue->nom }}</h2>
            </div>
            <div class="card-body">
                <div class="live-preview">
                    @foreach($ecues as $ecue)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">{{ $ecue->ecue ? rechercherEcue($ecue->ecue)->nom : '' }}
                                    ({{ $ecue->heure_theorique }}H)</h6>
                            </div>
                            <div class="card-body">
                                <div class="py-2 row">
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label">Enseignant <span class="text-danger">*</span></label>
                                        <select class="form-select select2-enseignant" required name="enseignant[{{ $ecue->id }}]">
                                            <option value="">Sélectionner un enseignant</option>
                                            @foreach(getEnseignantsByUfr(getUfr()->id) as $enseignant)
                                                <option value="{{ $enseignant->id }}" {{ $ecue->enseignant == $enseignant->id ? 'selected' : '' }}>
                                                    {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Date de démarrage <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="date_debut[{{ $ecue->id }}]"
                                            value="{{ \Carbon\Carbon::parse($ecue->date_debut)->format('d/m/Y') }}"
                                            class="@error('date_fin.' . $ecue->id) is-invalid @enderror form-control" data-provider="flatpickr" data-date-format="d/m/Y">
                                            @error('date_debut.' . $ecue->id)
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="date_fin[{{ $ecue->id }}]"
                                            value="{{ \Carbon\Carbon::parse($ecue->date_fin)->format('d/m/Y') }}"
                                            class="@error('date_fin.' . $ecue->id) is-invalid @enderror form-control" data-provider="flatpickr" data-date-format="d/m/Y">
                                            @error('date_fin.' . $ecue->id)
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-md-2">
                                        <label class="form-label">Heure début <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="plage_debut[{{ $ecue->id }}]"
                                            value="{{ \Carbon\Carbon::parse($ecue->plage_debut)->format('H:i') }}"
                                            class="form-control" data-provider="flatpickr" data-enable-time="true"
                                            data-no-calendar="true" data-date-format="H:i">
                                    </div>

                                    <div class="mb-3 col-md-2">
                                        <label class="form-label">Heure fin <span class="text-danger">*</span></label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="plage_fin[{{ $ecue->id }}]"
                                            value="{{ \Carbon\Carbon::parse($ecue->plage_fin)->format('H:i') }}"
                                            class="form-control" data-provider="flatpickr" data-enable-time="true"
                                            data-no-calendar="true" data-date-format="H:i">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Date de composition</label>
                                        <input required style="height: 40px; font-size: small;" type="text"
                                            name="date_composition[{{ $ecue->id }}]"
                                            value="{{ \Carbon\Carbon::parse($ecue->date_composition)->format('d/m/Y H:i') }}"
                                            class="form-control datetimepicker" data-provider="flatpickr"
                                            data-date-format="d/m/Y H:i">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Salle(s) de composition</label>
                                        <input required style="height: 40px; font-size: small;" type="text" name="salle[{{ $ecue->id }}]"
                                            value="{{ $ecue->salle }}" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('programmation.index') }}" type="button"
                        class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                    <button type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-check-line label-icon fs-16 me-2"></i> Enregistrer</button>

                </div>
            </div>
        </div>


    </form>

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="{{ URL::asset('build/js/pages/select2.min.js') }}"></script>

    <script>
        $('.select2-enseignant').select2({
            tags: false,
            placeholder: "Sélectionner un enseignant",
        });
    </script>
    <script src="{{ URL::asset('build/js/pages/flatpickr.min.js')}}"></script>
    <script src="{{ URL::asset('build/js/pages/flatpickr_fr.js')}}"></script>

    <script>
        // Initialize Flatpickr with DateTime functionality
        flatpickr(".datetimepicker", {
            enableTime: true, // Enable time selection
            dateFormat: "d/m/Y H:i",
            time_24hr: true,
            enableSeconds: false,
            locale: "fr",
        });

        flatpickr(".datepicker", {
            enableTime: false, // Enable time selection
            dateFormat: "d/m/Y", // Customize the date and time format as needed
            locale: "fr",
        });

        flatpickr(".timepicker", {
            enableTime: true, // Enable time selection
            noCalendar: true,
            enableSeconds: false,
            dateFormat: "H:i", // Customize the date and time format as needed
            locale: "fr",
        });
    </script>

@endsection