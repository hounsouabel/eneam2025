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
            <div
                class="px-6 flex flex-col space-y-5 md:space-y-0 md:flex-row items-center justify-between mb-6 py-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div
                        class="flex items-center justify-center w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full mr-4">
                        <svg class="w-7 h-7 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Connecté en tant que</p>
                        <p class="font-semibold text-gray-900 text-lg">{{ $etudiant->nom ?? 'Étudiant' }}
                            {{ $etudiant->prenom ?? '' }}</p>
                        <p class="text-sm text-indigo-600 font-medium">{{ $etudiant->classe->code ?? '' }}</p>
                    </div>
                </div>

                <a href="{{ route('show-submitted-formulaire') }}"
                    class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium transition-colors duration-200 hover:underline">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Voir mes réponses
                </a>

                <form method="POST" action="{{ route('etudiant.logout') }}" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 hover:text-white border border-red-300 hover:border-red-400 rounded-lg transition-all duration-200 hover:bg-red-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        Se déconnecter
                    </button>
                </form>
            </div>

            {{-- Liste des évaluations disponibles --}}
            @if ($programmations->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    @foreach ($programmations as $programmation)
                        @include('frontend.menu1.eneam.evaluation.components.evaluation-card', [
                            'programmation' => $programmation,
                        ])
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
