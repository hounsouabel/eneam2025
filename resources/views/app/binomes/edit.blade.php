@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des binômes
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des binômes" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Binômes" }}
    @endslot
    @slot('route')
        {{ route('binomes.index') }}
    @endslot
    @slot('subtitle')
        {{ $titlepage ?? "Édition" }}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Modifier un binôme
                </div>
            </div>
            <!-- Formulaire d'édition -->
            <form action="{{ route('binomes.update', $binome->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Méthode PUT pour l'édition -->

                <div class="card-body">

                    <!-- Formulaire pré-rempli avec le composant -->
                    @include('app.binomes.form', ['binome' => $binome, 'etudiants' => $etudiants, 'professeurs' => $professeurs])
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('binomes.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                                    <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                                </a>                                

                                <button type="submit" class="btn btn-warning d-flex justify-content-center align-items-center gap-2" style="height: 40px;">
                                    <i class="ri-edit-2-line label-icon align-middle fs-2"></i>
                                    <span class="text-btn"> Mettre à jour </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialisation de Select2
        $('.select2').select2({
            placeholder: "Sélectionnez un maître de mémoire",
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return "Aucun résultat trouvé";
                }
            }
        });
        
        // Pour conserver les anciennes valeurs en cas d'erreur de validation
        @if(old('maitre_memoire_attribue_id'))
            $('#maitre_memoire_attribue_id').val({{ old('maitre_memoire_attribue_id') }}).trigger('change');
        @endif
    });
</script>
@endsection