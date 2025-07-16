@extends('frontend.front-layout')

@section('top-title', 'Évaluation d\'enseignements')

@section('styles')
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .haut {
            margin-block-start: 5rem;
        }

        /* Ensure equal height cards */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            align-items: stretch;
        }

        @media (min-width: 640px) {
            .card-grid {
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                gap: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .card-grid {
                grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            }
        }

        /* Mobile-first responsive improvements */
        @media (max-width: 640px) {
            .mobile-card {
                margin: 0 !important;
                padding: 0.75rem !important;
            }

            .mobile-grid {
                gap: 0.75rem !important;
                padding: 0 1rem !important;
            }

            .mobile-title {
                font-size: 1.25rem !important;
                line-height: 1.75rem !important;
                padding: 0 1rem !important;
            }

            .mobile-button {
                margin: 0 1rem 1rem 1rem !important;
                font-size: 0.875rem !important;
            }
        }

        /* Ensure cards don't overflow on small screens */
        .card-content {
            min-width: 0;
        }

        /* Better touch targets for mobile */
        @media (max-width: 640px) {
            .touch-target {
                min-height: 44px;
                padding: 0.75rem 1rem;
            }
        }
    </style>
@endsection

@section('title', 'Évaluation Enseignements')

@section('content')
    <div class="min-h-screen bg-gray-50">

        @include('frontend.menu1.eneam.evaluation.components.log-info', [
            'titre' => 'Évaluation des Enseignements',
            'etudiant' => $etudiant,
        ])

        <div class="max-w-8xl mx-auto px-2 sm:px-12 py-4 sm:py-8">
            <h3 class="mobile-title text-xl sm:text-2xl font-semibold text-bleu text-center my-2 sm:my-4">
                Liste des évaluations déjà remplies.
            </h3>

            @if ($programmations->count() > 0)
                <a href="{{ route('front-evaluations') }}"
                    class="mobile-button mb-8 inline-flex items-center px-3 sm:px-4 py-2 sm:py-2.5 text-sm sm:text-base text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 font-medium rounded-lg transition-all duration-200 border border-indigo-200 hover:border-indigo-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 mr-2" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="hidden sm:inline">Revenir en arrière</span>
                    <span class="sm:hidden">Retour</span>
                </a>
            @endif

            {{-- Liste des évaluations soumises --}}
            @if ($programmations->count() > 0)
                <div class="card-grid mb-8 sm:mb-12">
                    @foreach ($programmations as $programmation)
                        @include('frontend.menu1.eneam.evaluation.components.evaluation-card', [
                            'programmation' => $programmation,
                            'isSubmitted' => true,
                        ])
                    @endforeach
                </div>
            @else
                <div class="col-span-full text-center py-12 sm:py-16 px-4">
                    <svg class="w-12 h-12 sm:w-16 sm:h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-medium text-gray-900 mb-2">Aucun formulaire déjà rempli</h3>
                    <p class="text-sm sm:text-base text-gray-600">Vous n'avez encore rempli aucun formulaire</p>
                </div>
            @endif
        </div>

        {{-- Bouton de retour en arrière --}}
        @if ($programmations->count() == 0)
            <div class="flex justify-center pt-4 pb-6 px-4">
                <a href="{{ route('front-evaluations') }}"
                    class="touch-target inline-flex items-center px-4 sm:px-5 py-2 sm:py-2.5 bg-white hover:bg-gray-50 text-gray-600 font-medium rounded-lg transition-colors duration-200 border border-gray-200 shadow-sm text-sm sm:text-base w-full sm:w-auto justify-center sm:justify-start max-w-xs">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18">
                        </path>
                    </svg>
                    Retour à l'accueil
                </a>
            </div>
        @endif

    </div>
@endsection
