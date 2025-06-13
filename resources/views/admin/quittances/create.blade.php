@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des quittances
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des quittances" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Quittances" }}
    @endslot
    @slot('route')
        {{ route('quittances.index') }}
    @endslot
    @slot('subtitle')
        {{ $titlepage ?? "Importation" }}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Importer une quittance
                </div>
            </div>
            <div class="card-body">

                {{-- Formulaire d'importation --}}
                <form id="quittance-form" action="{{ route('quittances.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.quittances.form')
                </form>

            </div>

            {{-- Boutons hors du form --}}
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('quittances.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>

                        <button type="submit" form="quittance-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
                            <i class="ri-save-line label-icon align-middle fs-2"></i>
                            <span class="text-btn">Importer</span>
                        </button>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('file').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file && file.type === 'application/pdf') {
            const pdfUrl = URL.createObjectURL(file);
            const pdfFrame = document.getElementById('pdf-frame');
            pdfFrame.src = pdfUrl;
            document.getElementById('pdf-preview').style.display = 'block';
        } else {
            alert('Veuillez sélectionner un fichier PDF valide.');
            document.getElementById('pdf-preview').style.display = 'none';
        }
    });
</script>
@endsection