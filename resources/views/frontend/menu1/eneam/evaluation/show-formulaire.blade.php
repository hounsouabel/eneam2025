@extends('frontend.front-layout')

@section('top-title', 'Évaluation d\'enseignements')

@section('title', 'Évaluation Enseignements')

@section('styles')
    <style>
        .haut {
            margin-block-start: 6rem;
        }

        .wrapper {
            max-width: 95ch;
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8 px-4 sm:px-6 lg:px-8">
        <div class="wrapper max-w-2xl mx-auto">

            <!-- Header Section -->
            <div
                class="haut bg-white rounded-2xl  border-t-4 border-gradient-to-r from-blue-600 to-indigo-600 py-10 mb-8 overflow-hidden relative">
                <!-- Decorative background elements -->
                <div
                    class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -translate-y-16 translate-x-16 opacity-50">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-24 h-24 bg-indigo-50 rounded-full translate-y-12 -translate-x-12 opacity-30">
                </div>

                <!-- Header Section -->
                <div class="text-center mb-8 relative z-10">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full mb-4 ">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <h1
                        class="text-4xl font-bold bg-gradient-to-r from-blue-900 to-indigo-800 bg-clip-text text-transparent mb-3">
                        Évaluation d'Enseignement
                    </h1>
                    <div
                        class="w-32 h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 mx-auto rounded-full shadow-md">
                    </div>
                </div>

                <!-- Student Information Card -->
                <div
                    class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl p-6 mb-6 border border-emerald-100 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-5 space-x-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-500 flex items-center justify-center">
                                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $etudiant->nom ?? 'Étudiant' }} {{ $etudiant->prenom ?? '' }}</h3>
                                <p class="text-sm text-gray-600">{{ $etudiant->classe->code ?? 'Classe non renseignée' }}
                                </p>
                            </div>
                        </div>
                        <div class="hidden sm:flex items-center space-x-2">
                            <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-medium">
                                Évaluation en cours
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Course Information Card -->
                <div
                    class="bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 rounded-xl p-6 shadow-sm border border-blue-100">
                    <div class="flex items-start mb-6">
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-3 rounded-xl mr-5">
                            <svg class="w-7 h-7 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-blue-900 mb-2">{{ $cours->ue->nom }}</h2>
                            <p class="text-blue-700 opacity-80 text-sm">Unité d'Enseignement</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-blue-50">
                        <!-- Course Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a.997.997 0 01-1.414 0l-7-7A1.997 1.997 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide font-medium">Code UE</p>
                                    <p class="text-sm font-semibold text-gray-800">{{ $cours->ue->code ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide font-medium">Crédits</p>
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $cours->credit ?? 'N/A' }} crédit{{ ($cours->credit ?? 0) > 1 ? 's' : '' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Teacher Information -->
                        <div class="border-t border-gray-100 pt-6">
                            <div class="flex items-center space-x-4">
                                <div
                                    class="w-12 h-12 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center shadow-sm">
                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide font-medium mb-1">Enseignant</p>
                                    <p class="text-lg font-semibold text-gray-800">
                                        {{ $cours->enseignant?->nom ?? 'Non renseigné' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Section -->
            @if ($hasSubmitted)
                <div class="bg-green-50 border-l-4 border-green-400 p-6 rounded-r-lg shadow-md mb-8">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-green-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-lg font-semibold text-green-800">Évaluation Soumise</h3>
                            <p class="text-green-700">Votre évaluation a été enregistrée avec succès. Merci pour votre
                                participation!</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-amber-50 border-l-4 border-amber-400 p-6 rounded-r-lg shadow-md mb-8">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-amber-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z">
                            </path>
                        </svg>
                        <div>
                            <h3 class="text-lg font-semibold text-amber-800">Évaluation en Attente</h3>
                            <p class="text-amber-700">Veuillez compléter votre évaluation pour ce cours.</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Questions Section -->
            <div class="rounded-xl py-8">
                <div class="flex items-center mb-6">
                    <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                    <h2 class="text-2xl font-bold text-blue-900">Questions d'Évaluation</h2>
                </div>

                @if (!$hasSubmitted)
                    <form action="{{ route('create-soumission') }}" method="POST" class="space-y-8">
                        @csrf
                        @foreach ($questions as $index => $question)
                            <input type="hidden" name="user_id" value="{{ $etudiant->id }}">
                            <input type="hidden" name="cour_id" value="{{ $cours->id }}">

                            <div class="bg-white hover:shadow-lg rounded-lg p-6 border border-gray-900 border-l-4">
                                <input type="hidden" value="{{ $question->id }}"
                                    name="reponses[{{ $index }}][question_id]">
                                <div class="mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        Question {{ $index + 1 }}
                                        @if ($question['obligatoire'])
                                            <span class="text-red-500 text-sm">*</span>
                                        @endif
                                    </h3>
                                    <p class="text-gray-700 text-base">{{ $question['intitule'] }}</p>
                                </div>

                                <div class="space-y-3">
                                    @if ($question['type']['nom'] == 'checkbox')
                                        @foreach ($question['choices'] as $choice)
                                            <label
                                                class="flex items-center space-x-3 p-3 bg-white rounded-md border border-gray-200 hover:bg-blue-50 hover:border-blue-300 transition-colors cursor-pointer">
                                                <input {{ $question['obligatoire'] ? 'required' : '' }} type="radio"
                                                    name="reponses[{{ $index }}][choice_id]"
                                                    value="{{ $choice['id'] }}"
                                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                                <span class="text-gray-700 select-none">{{ $choice['valeur'] }}</span>
                                            </label>
                                        @endforeach
                                    @elseif($question['type']['nom'] == 'normal')
                                        <textarea name="reponses[{{ $index }}][valeur]" rows="4"
                                            class="w-full p-3 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 resize-vertical"
                                            placeholder="Votre réponse..."></textarea>
                                    @endif
                                </div>

                                @if ($question['obligatoire'])
                                    <p class="text-sm text-red-600 mt-2">* Cette question est obligatoire</p>
                                @endif
                            </div>
                        @endforeach

                        <div class="mt-8 text-center">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                Soumettre l'Évaluation
                            </button>
                        </div>
                    </form>
                @else
                    <!-- Display submitted answers -->
                    <div class="space-y-8">
                        @foreach ($questions as $index => $question)
                            @php
                                // Find the response for this question
                                $response = $reponsesByQuestion->get($question->id);
                            @endphp

                            <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                                <div class="mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        Question {{ $index + 1 }}
                                        @if ($question['obligatoire'])
                                            <span class="text-red-500 text-sm">*</span>
                                        @endif
                                    </h3>
                                    <p class="text-gray-700 text-base">{{ $question['intitule'] }}</p>
                                </div>

                                <div class="mt-6">
                                    <p class="text-gray-900 font-medium mb-2">Votre réponse :</p>
                                    <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                                        @if ($response)
                                            @if ($question['type']['nom'] == 'checkbox' && $response->choice)
                                                <p class="text-gray-800">{{ $response->choice->valeur }}</p>
                                            @else
                                                <p class="text-gray-800 whitespace-pre-wrap">{{ $response->valeur }}</p>
                                            @endif
                                        @else
                                            <p class="text-gray-500 italic">Aucune réponse fournie</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="text-center mt-8">
                            <a href="{{ route('front-evaluations') }}"
                                class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-gray-700 hover:bg-gray-50 transition-colors font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Voir toutes mes évaluations
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
