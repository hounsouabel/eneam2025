@php
    $layout = 'layouts.master-other';

    if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) {
        $layout = 'layouts.master';
    }
@endphp

@extends($layout)

@section('title', 'Gestion des évaluations d\'enseignements')

@section('css')
@endsection

@section('content')

    @include('components.breadcrumb', [
        'title' => $titlepage ?? "Gestion evaluations d'enseignements",
        'li_1' => $title ?? 'formulaires',
        'route' => route('evaluations.index'),
        'subtitle' => $titlepage ?? 'Liste',
    ])

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des evaluations d'enseignements
                    </div>
                    <div class="">
                        <a href="{{ route('evaluations.create') }}" class="btn btn-secondary">
                            Créer une evaluation
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {{ $evaluation }}
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
@endsection
