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
            <div class="haut bg-white rounded-xl shadow-lg border-t-4 border-blue-600 py-8 mb-8">
                <div class="text-center mb-6">
                    <h1 class="text-3xl font-bold text-blue-900 mb-2">Évaluation d'Enseignement</h1>
                    <div class="w-24 h-1 bg-blue-600 mx-auto rounded-full"></div>
                </div>

                <!-- Course Information -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg px-6 py-2 mb-2 ">
                    <div class="flex items-center mb-6">
                        <div class="bg-blue-600 p-2 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-blue-800">{{ $cours->ue->nom }}</h2>
                    </div>

                    <div class="bg-white rounded-lg p-5 shadow-sm border border-blue-100">
                        <!-- Course Title -->
                        <div class="mb-4">
                            <div class="flex items-center text-sm text-blue-600">
                                <span class="bg-blue-100 px-2 py-1 rounded-md font-medium mr-3">
                                    {{ $cours->ue->code ?? 'N/A' }}
                                </span>
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-md font-medium">
                                    {{ $cours->credit ?? 'N/A' }} crédit{{ ($cours->credit ?? 0) > 1 ? 's' : '' }}
                                </span>
                            </div>
                        </div>

                        <!-- Teacher Information -->
                        <div class="flex items-center pt-3 border-t border-gray-100">
                            <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-gray-600 text-sm font-medium">Enseignant:</span>
                            <span class="text-gray-800 font-semibold ml-2">
                                {{ $cours->enseignant?->nom ?? 'Non renseigné' }}
                            </span>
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
