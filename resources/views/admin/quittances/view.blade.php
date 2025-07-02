@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title', 'Visualiser la quittance')

@section('content')
<div class="container mt-5">
    <h1>Visualisation de la quittance</h1>
    <div class="mb-3">
        <a href="{{ route('quittances.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
    <div style="border: 1px solid #ddd; padding: 10px;">
        <iframe src="{{ $fileUrl }}" style="width: 100%; height: 600px;" frameborder="0"></iframe>
    </div>
</div>
@endsection