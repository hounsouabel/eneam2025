@extends('frontend.front-layout')

@section('top-title', 'Évaluation d\'enseignements')

@section('styles')
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .haut {
            margin-block-start: 6rem;
        }
    </style>
@endsection

@section('title', 'Évaluation Enseignements')

@section('content')
    <div class="min-h-screen bg-gray-50">

        {{-- Titre --}}
        <div class="haut bg-white border-b border-gray-200 py-8">
            <div class="max-w-6xl mx-auto px-4">
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-gray-900 mb-3">
                        Évaluation des Enseignements
                    </h1>
                    <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                        Merci de prendre quelques instants pour évaluer les cours et enseignants.
                        Vos retours sont précieux pour améliorer la qualité de l'enseignement.
                    </p>
                </div>
            </div>
        </div>

        {{-- Contenu principal --}}
        <div class="max-w-6xl mx-auto px-4 py-8">

            {{-- Lien menant vers les évaluations déjà remplies --}}
            <div class="flex justify-end mb-6">
                <a href="{{ route('show-submitted-formulaire') }}"
                    class="flex items-center text-indigo-600 hover:text-indigo-800 font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Voir mes réponses
                </a>
            </div>

            {{-- Liste des évaluations disponibles --}}
            @if ($cours->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    @foreach ($cours as $cour)
                        @include('frontend.menu1.eneam.evaluation.components.evaluation-card', ['cour' => $cour])
                    @endforeach
                </div>
            @else
                <div class="col-span-full text-center py-16">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">Aucun cours à évaluer</h3>
                    <p class="text-gray-600">Il n'y a actuellement aucun cours disponible pour évaluation.</p>
                </div>
            @endif
        </div>

        {{-- Bouton de retour en arrière --}}
        <div class="flex justify-center pt-4 mb-6">
            <a href="{{ url('/') }}"
                class="inline-flex items-center px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-600 font-medium rounded-lg transition-colors duration-200 border border-gray-200 shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Retour à l'accueil
            </a>
        </div>

    </div>
@endsection
