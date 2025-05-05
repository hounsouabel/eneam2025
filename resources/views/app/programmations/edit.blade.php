@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection

@section('title')
    Gestion des programmations
@endsection

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Gestion des programmations' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Programmations' }}
    @endslot
    @slot('route')
    {{ route('programmations.index') }}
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
                        Modifier une programmation
                    </div>
                </div>

                <form action="{{ route('programmations.update', $programmation->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="annee_id" class="form-label">Année académique <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="annee_id" name="annee_id" required>
                                    <option value="">Sélectionnez une année</option>
                                    @foreach($annees as $annee)
                                        <option value="{{ $annee->id }}" {{ old('annee_id', $programmation->annee_id) == $annee->id ? 'selected' : '' }}>
                                            {{ $annee->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('annee_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div class="col-lg-4">
                                <label for="ufr_id" class="form-label">UFR <span class="text-danger">*</span></label>
                                <select class="form-select" id="ufr_id" name="ufr_id" required>
                                    <option value="">Sélectionnez une UFR</option>
                                    @foreach($ufrs as $ufr)
                                    <option value="{{ $ufr->id }}" {{ old('ufr_id', $programmation->ufr_id) == $ufr->id ?
                                        'selected' : '' }}>
                                        {{ $ufr->nom }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('ufr_id')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div> --}}

                            <div class="col-lg-4">
                                <label for="classe_id" class="form-label">Classe <span class="text-danger">*</span></label>
                                <select class="form-select" id="classe_id" name="classe_id" required>
                                    <option value="">Sélectionnez une classe</option>
                                    @foreach($classes as $classe)
                                        <option value="{{ $classe->id }}" {{ old('classe_id', $programmation->classe_id) == $classe->id ? 'selected' : '' }}>
                                            {{ $classe->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('classe_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="semestre" class="form-label">Semestre</label>
                                <input type="number" id="semestre" name="semestre" class="form-control"
                                    value="{{ old('semestre', $programmation->semestre) }}">
                                @error('semestre')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="credit" class="form-label">Crédit</label>
                                <input type="number" id="credit" name="credit" class="form-control"
                                    value="{{ old('credit', $programmation->credit) }}">
                                @error('credit')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="montant" class="form-label">Montant</label>
                                <input type="number" id="montant" name="montant" class="form-control"
                                    value="{{ old('montant', $programmation->montant) }}">
                                @error('montant')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div class="col-lg-4">
                                <label for="code_ue" class="form-label">Code UE</label>
                                <input type="text" height="10px" id="code_ue" name="code_ue" class="form-control"
                                    value="{{ old('code_ue', $programmation->code_ue) }}">
                                @error('code_ue')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div> --}}

                            <div class="col-lg-4">
                                <label for="ue_id" class="form-label">UE <span class="text-danger">*</span></label>
                                <select class="form-select" id="ue_id" name="ue_id" required>
                                    <option value="">Sélectionnez une UE</option>
                                    @foreach($ues as $ue)
                                        <option value="{{ $ue->id }}" {{ old('ue_id', $programmation->ue_id) == $ue->id ? 'selected' : '' }}>
                                            {{ $ue->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ue_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="contrat_id" class="form-label">Contrat 1 <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="contrat_id" name="contrat_id" required>
                                    <option value="">Sélectionnez un contrat</option>
                                    @foreach($contrats as $contrat)
                                        <option value="{{ $contrat->id }}" {{ old('contrat_id', $programmation->contrat1_id) == $contrat->id ? 'selected' : '' }}>
                                            {{ $contrat->fichier }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ue_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="ecue1" class="form-label">ECUE 1</label>
                                <select class="form-select" id="ecue1" name="ecue1">
                                    <option value="">Sélectionnez un ECUE</option>
                                    @foreach($ecues as $ecue)
                                        <option value="{{ $ecue->id }}" {{ old('ecue1', $programmation->ecue1) == $ecue->id ? 'selected' : '' }}>
                                            {{ $ecue->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ecue1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="enseignant1" class="form-label">Enseignant 1</label>
                                <select class="form-select" id="enseignant1" name="enseignant1">
                                    <option value="">Sélectionnez un enseignant</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}" {{ old('enseignant1', $programmation->enseignant1) == $enseignant->id ? 'selected' : '' }}>
                                            {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('enseignant1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="heure_theorique1" class="form-label">Heures théoriques 1</label>
                                <input type="number" id="heure_theorique1" name="heure_theorique1" class="form-control"
                                    value="{{ old('heure_theorique1', $programmation->heure_theorique1) }}">
                                @error('heure_theorique1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="heure_execute1" class="form-label">Heures exécutées 1</label>
                                <input type="number" id="heure_execute1" name="heure_execute1" class="form-control"
                                    value="{{ old('heure_execute1', $programmation->heure_execute1) }}">
                                @error('heure_execute1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="etat1" class="form-label">État 1 <span class="text-danger">*</span></label>
                                <select class="form-select" id="etat1" name="etat1" required>
                                    <option value="0" {{ old('etat1', $programmation->etat1) == 0 ? 'selected' : '' }}>Non
                                        démarré</option>
                                    <option value="1" {{ old('etat1', $programmation->etat1) == 1 ? 'selected' : '' }}>En
                                        cours</option>
                                    <option value="2" {{ old('etat1', $programmation->etat1) == 2 ? 'selected' : '' }}>Terminé
                                    </option>
                                </select>
                                @error('etat1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="plage_debut1" class="form-label">Plage horaire début 1</label>
                                <input type="time" id="plage_debut1" name="plage_debut1" class="form-control timepicker"
                                    value="{{ old('plage_debut1', $programmation->plage_debut1 ? \Carbon\Carbon::parse($programmation->plage_debut1)->format('H:i') : '') }}"
                                    placeholder="Sélectionnez une heure">
                                @error('plage_debut1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="plage_fin1" class="form-label">Plage horaire fin 1</label>
                                <input type="time" id="plage_fin1" name="plage_fin1" class="form-control timepicker"
                                    value="{{ old('plage_fin1', $programmation->plage_fin1 ? \Carbon\Carbon::parse($programmation->plage_fin1)->format('H:i') : '') }}"
                                    placeholder="Sélectionnez une heure">
                                @error('plage_fin1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="date_composition1" class="form-label">Date de composition 1</label>
                                <input type="text" id="date_composition1" name="date_composition1"
                                    class="form-control flatpickr-date"
                                    value="{{ old('date_composition1', $programmation->date_composition1 ? \Carbon\Carbon::parse($programmation->date_composition1)->format('d/m/Y') : '') }}"
                                    placeholder="Sélectionnez une date">
                                @error('date_composition1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <!-- ECUE 1 Section -->
                            {{-- <h5 class="mb-3">ECUE 1</h5> --}}
                            {{-- <div class="col-lg-4">
                                <label for="code_ecue1" class="form-label">Code ECUE 1</label>
                                <input type="text" id="code_ecue1" name="code_ecue1" class="form-control"
                                    value="{{ old('code_ecue1', $programmation->code_ecue1) }}">
                                @error('code_ecue1')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div> --}}

                            <div class="col-lg-4">
                                <label for="date_debut1" class="form-label">Date de début 1</label>
                                <input type="text" id="date_debut1" name="date_debut1" class="form-control flatpickr"
                                    value="{{ old('date_debut1', $programmation->date_debut1 ? \Carbon\Carbon::parse($programmation->date_debut1)->format('d/m/Y') : '') }}"
                                    placeholder="Sélectionnez une date">
                                @error('date_debut1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="date_fin1" class="form-label">Date de fin 1</label>
                                <input type="text" id="date_fin1" name="date_fin1" class="form-control flatpickr"
                                    value="{{ old('date_fin1', $programmation->date_fin1 ? \Carbon\Carbon::parse($programmation->date_fin1)->format('d/m/Y') : '') }}"
                                    placeholder="Sélectionnez une date">
                                @error('date_fin1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-lg-4">
                                <label for="salle1" class="form-label">Salle 1</label>
                                <input type="text" id="salle1" name="salle1" class="form-control"
                                    value="{{ old('salle1', $programmation->salle1) }}">
                                @error('salle1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Section pour Contrat 2, ECUE 2 et Enseignant 2 -->
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="contrat2_id" class="form-label">Contrat 2 <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="contrat2_id" name="contrat2_id">
                                    <option value="">Sélectionnez un contrat</option>
                                    @foreach($contrats as $contrat)
                                        <option value="{{ $contrat->id }}" {{ old('contrat2_id', $programmation->contrat2_id) == $contrat->id ? 'selected' : '' }}>
                                            {{ $contrat->fichier }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('contrat2_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="ecue2" class="form-label">ECUE 2</label>
                                <select class="form-select" id="ecue2" name="ecue2">
                                    <option value="">Sélectionnez un ECUE</option>
                                    @foreach($ecues as $ecue)
                                        <option value="{{ $ecue->id }}" {{ old('ecue2', $programmation->ecue2) == $ecue->id ? 'selected' : '' }}>
                                            {{ $ecue->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ecue2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="enseignant2" class="form-label">Enseignant 2</label>
                                <select class="form-select" id="enseignant2" name="enseignant2">
                                    <option value="">Sélectionnez un enseignant</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}" {{ old('enseignant2', $programmation->enseignant2) == $enseignant->id ? 'selected' : '' }}>
                                            {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('enseignant2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Section pour les heures et état 2 -->
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="heure_theorique2" class="form-label">Heures théoriques 2</label>
                                <input type="number" id="heure_theorique2" name="heure_theorique2" class="form-control"
                                    value="{{ old('heure_theorique2', $programmation->heure_theorique2) }}">
                                @error('heure_theorique2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="heure_execute2" class="form-label">Heures exécutées 2</label>
                                <input type="number" id="heure_execute2" name="heure_execute2" class="form-control"
                                    value="{{ old('heure_execute2', $programmation->heure_execute2) }}">
                                @error('heure_execute2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="etat2" class="form-label">État 2 <span class="text-danger">*</span></label>
                                <select class="form-select" id="etat2" name="etat2">
                                    <option value="0" {{ old('etat2', $programmation->etat2) == 0 ? 'selected' : '' }}>Non
                                        démarré</option>
                                    <option value="1" {{ old('etat2', $programmation->etat2) == 1 ? 'selected' : '' }}>En
                                        cours</option>
                                    <option value="2" {{ old('etat2', $programmation->etat2) == 2 ? 'selected' : '' }}>Terminé
                                    </option>
                                </select>
                                @error('etat2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Section pour les plages horaires et date de composition 2 -->
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="plage_debut2" class="form-label">Plage horaire début 2</label>
                                <input type="time" id="plage_debut2" name="plage_debut2" class="form-control timepicker"
                                    value="{{ old('plage_debut2', $programmation->plage_debut2 ? \Carbon\Carbon::parse($programmation->plage_debut2)->format('H:i') : '') }}"
                                    placeholder="Sélectionnez une heure">
                                @error('plage_debut2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="plage_fin2" class="form-label">Plage horaire fin 2</label>
                                <input type="time" id="plage_fin2" name="plage_fin2" class="form-control timepicker"
                                    value="{{ old('plage_fin2', $programmation->plage_fin2 ? \Carbon\Carbon::parse($programmation->plage_fin2)->format('H:i') : '') }}"
                                    placeholder="Sélectionnez une heure">
                                @error('plage_fin2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="date_composition2" class="form-label">Date de composition 2</label>
                                <input type="text" id="date_composition2" name="date_composition2"
                                    class="form-control flatpickr-date"
                                    value="{{ old('date_composition2', $programmation->date_composition2 ? \Carbon\Carbon::parse($programmation->date_composition2)->format('d/m/Y') : '') }}"
                                    placeholder="Sélectionnez une date">
                                @error('date_composition2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Section pour les dates et salle 2 -->
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="date_debut2" class="form-label">Date de début 2</label>
                                <input type="text" id="date_debut2" name="date_debut2" class="form-control flatpickr"
                                    value="{{ old('date_debut2', $programmation->date_debut2 ? \Carbon\Carbon::parse($programmation->date_debut2)->format('d/m/Y') : '') }}"
                                    placeholder="Sélectionnez une date">
                                @error('date_debut2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="date_fin2" class="form-label">Date de fin 2</label>
                                <input type="text" id="date_fin2" name="date_fin2" class="form-control flatpickr"
                                    value="{{ old('date_fin2', $programmation->date_fin2 ? \Carbon\Carbon::parse($programmation->date_fin2)->format('d/m/Y') : '') }}"
                                    placeholder="Sélectionnez une date">
                                @error('date_fin2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="salle2" class="form-label">Salle 2</label>
                                <input type="text" id="salle2" name="salle2" class="form-control"
                                    value="{{ old('salle2', $programmation->salle2) }}">
                                @error('salle2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('programmations.index') }}" type="button"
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

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr(".flatpickr", {
            dateFormat: "d/m/Y",
            allowInput: true,
            altInput: true,
            altFormat: "d/m/Y",
        });

        // Configuration pour les dates de composition
        flatpickr(".flatpickr-date", {
            dateFormat: "d/m/Y",
            allowInput: true,
            altInput: true,
            altFormat: "d/m/Y",
            locale: "fr",
        });

        // Configuration pour les heures
        flatpickr(".timepicker", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,
            defaultHour: 7,
            defaultMinute: 0,
            minuteIncrement: 15,
        });
    </script>
@endsection