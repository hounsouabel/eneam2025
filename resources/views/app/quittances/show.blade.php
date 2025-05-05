@extends('layouts.master')

@section('title')
    Lecture de la quittance
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        Lecture de la quittance
    @endslot
    @slot('li_1')
        Quittances
    @endslot
    @slot('route')
        {{ route('quittances.index') }}
    @endslot
    @slot('subtitle')
        Lecture
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Lecture de la quittance</h4>
            </div>
            <div class="card-body">
                <div src="{{ $fileUrl }}" id="pdf-preview" style="margin-top: 20px; display: none;">
                    <iframe id="pdf-frame" style="width: 100%; height: 600px;" frameborder="0" allowfullscreen></iframe>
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