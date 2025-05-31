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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @forelse ($cours as $cour)
                    <div class="p-3">
                        <div class="group">
                            <a href="{{ route('show-formulaire', $cour->id) }}"
                                class="block rounded-lg border border-gray-200 p-5 bg-white shadow-sm transition-all duration-300 hover:shadow-md hover:border-indigo-200">
                                <div class="flex">
                                    <div class="mr-4 mt-1 flex-shrink-0">
                                        <div
                                            class="bg-gray-100 text-gray-600 rounded-lg w-12 h-12 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $cour->ue->nom }}</h3>
                                        <p class="text-sm text-gray-600 mb-3">
                                            {{ $cour->enseignant?->nom ?? 'Enseignant non renseigné' }}
                                        </p>
                                        <div class="flex gap-4 text-xs font-medium">
                                            <span class="bg-gray-100 text-gray-700 rounded-full px-3 py-1">
                                                {{ $cour->ue->code ?? 'N/A' }}
                                            </span>
                                            <span class="bg-gray-100 text-gray-700 rounded-full px-3 py-1">
                                                {{ $cour->credit ?? 'N/A' }} crédit{{ $cour->credit > 1 ? 's' : '' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                @empty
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
                @endforelse
            </div>

            {{-- Bouton de retour en arrière --}}
            <div class="flex justify-center pt-4">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-600 font-medium rounded-lg transition-colors duration-200 border border-gray-200 shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour à l'accueil
                </a>
            </div>

        </div>
    </div>
@endsection
