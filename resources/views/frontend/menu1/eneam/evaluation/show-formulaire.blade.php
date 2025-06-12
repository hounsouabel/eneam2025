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

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        .category-header {
            scroll-margin-top: 100px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .step-indicator {
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            background-color: #4f46e5;
            color: white;
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8 px-4 sm:px-6 lg:px-8">
        <div class="wrapper max-w-2xl mx-auto"> <!-- Header Section -->
            @include('frontend.menu1.eneam.evaluation.components._header', [
                'hasSubmitted' => $hasSubmitted,
                'etudiant' => $etudiant,
                'cours' => $cours,
            ])

            <!-- Status Section -->
            @if ($errors->any())
                @include('frontend.menu1.eneam.evaluation.components._errors-list', [
                    'errors' => $errors,
                ])
            @endif

            <!-- Questions Section -->
            <div class="rounded-xl py-8">
                <div class="flex items-center mb-6">
                    {{-- SVG de point d'interrogation --}}
                    <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                    <h2 id="questions-top" class="text-2xl font-bold text-blue-900">Questions d'Évaluation</h2>
                </div>

                @if (!$hasSubmitted)
                    <form action="{{ route('create-soumission') }}" method="POST" class="space-y-8" id="evaluation-form">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $etudiant->id }}">
                        <input type="hidden" name="cour_id" value="{{ $cours->id }}">

                        <!-- Stepper Progress -->
                        <div class="mb-8">
                            <div class="flex justify-between mb-6">
                                @foreach ($categories as $index => $category)
                                    <div class="flex flex-col items-center">
                                        <div class="step-indicator w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold bg-gray-200 {{ $index === 0 ? 'active' : '' }}"
                                            data-step="{{ $index }}">
                                            {{ $index + 1 }}
                                        </div>
                                        <span class="mt-2 text-xs text-center text-gray-600">{{ $category }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="relative pt-1">
                                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-gray-200">
                                    <div id="progress-bar"
                                        class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-600 transition-all duration-300"
                                        style="width: {{ count($categories) > 0 ? 100 / count($categories) : 0 }}%"></div>
                                </div>
                            </div>
                        </div>

                        @php $globalIndex = 0; @endphp

                        @foreach ($categories as $categoryIndex => $category)
                            @php
                                $categoryQuestions = $questionsByCategory->get($category, collect());
                            @endphp

                            @if ($categoryQuestions->isNotEmpty())
                                <div class="step-content {{ $categoryIndex === 0 ? 'active' : '' }}"
                                    id="step-{{ $categoryIndex }}">
                                    <!-- Category Header -->
                                    <div id="category-{{ $categoryIndex }}"
                                        class="category-header bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-6 border border-indigo-200 shadow-sm mb-6">
                                        <div class="flex items-center mb-2">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center mr-4">
                                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-xl font-bold text-indigo-900">{{ $category }}</h3>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Questions in this category -->
                                    <div class="space-y-6 ml-4">
                                        @foreach ($categoryQuestions as $question)
                                            @php
                                                $hasError =
                                                    $errors->has("reponses.$globalIndex") ||
                                                    $errors->has("reponses.$globalIndex.valeur") ||
                                                    $errors->has("reponses.$globalIndex.choice_id");
                                            @endphp

                                            <div class="p-2">
                                                <div
                                                    class="bg-white hover:shadow-md rounded-lg p-6 border {{ $hasError ? 'border-red-300 bg-red-50' : 'border-gray-200' }} border-l-4 {{ $hasError ? 'border-l-red-500' : 'border-l-indigo-500' }}">
                                                    <input type="hidden" value="{{ $question->id }}"
                                                        name="reponses[{{ $globalIndex }}][question_id]">

                                                    <div class="mb-4">
                                                        <h4
                                                            class="text-lg font-semibold {{ $hasError ? 'text-red-800' : 'text-gray-900' }} mb-2">
                                                            Question {{ $globalIndex + 1 }}
                                                            @if ($question['obligatoire'])
                                                                <span class="text-red-500 text-sm">*</span>
                                                            @endif
                                                        </h4>
                                                        <p class="text-gray-700 text-base">{{ $question['intitule'] }}</p>
                                                    </div>

                                                    @if ($hasError)
                                                        <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded-md">
                                                            <div class="flex items-start">
                                                                <svg class="w-4 h-4 text-red-500 mr-2 flex-shrink-0 mt-0.5"
                                                                    fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                    </path>
                                                                </svg>
                                                                <div class="text-sm text-red-700">
                                                                    @if ($errors->has("reponses.$globalIndex"))
                                                                        <p>{{ $errors->first("reponses.$globalIndex") }}
                                                                        </p>
                                                                    @endif
                                                                    @if ($errors->has("reponses.$globalIndex.valeur"))
                                                                        <p>{{ $errors->first("reponses.$globalIndex.valeur") }}
                                                                        </p>
                                                                    @endif
                                                                    @if ($errors->has("reponses.$globalIndex.choice_id"))
                                                                        <p>{{ $errors->first("reponses.$globalIndex.choice_id") }}
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="space-y-3">
                                                        @if ($question['type']['nom'] == 'checkbox')
                                                            @foreach ($question['choices'] as $choice)
                                                                <label
                                                                    class="flex items-center space-x-3 p-3 bg-white rounded-md border {{ $hasError ? 'border-red-200 hover:border-red-300' : 'border-gray-200 hover:border-indigo-300' }} hover:bg-indigo-50 transition-colors cursor-pointer">
                                                                    <input {{ $question['obligatoire'] ? 'required' : '' }}
                                                                        type="radio"
                                                                        name="reponses[{{ $globalIndex }}][choice_id]"
                                                                        value="{{ $choice['id'] }}"
                                                                        {{ old("reponses.$globalIndex.choice_id") == $choice['id'] ? 'checked' : '' }}
                                                                        class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 focus:ring-indigo-500 focus:ring-2">
                                                                    <span
                                                                        class="text-gray-700 select-none">{{ $choice['valeur'] }}</span>
                                                                </label>
                                                            @endforeach
                                                        @elseif($question['type']['nom'] == 'normal')
                                                            <textarea name="reponses[{{ $globalIndex }}][valeur]" rows="4"
                                                                class="w-full p-3 border {{ $hasError ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }} rounded-md resize-vertical"
                                                                placeholder="Votre réponse...">{{ old("reponses.$globalIndex.valeur") }}</textarea>
                                                        @endif
                                                    </div>

                                                    @if ($question['obligatoire'])
                                                        <p class="text-sm text-red-600 mt-2">* Cette question est
                                                            obligatoire
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>

                                            @php $globalIndex++; @endphp
                                        @endforeach
                                    </div>

                                    <!-- Navigation buttons -->
                                    <div class="flex justify-between mt-8">
                                        @if ($categoryIndex > 0)
                                            <button type="button" onclick="changeStep({{ $categoryIndex - 1 }})"
                                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg transition-colors">
                                                Précédent
                                            </button>
                                        @elseif ($categoryIndex == 0)
                                            <a href="{{ route('front-evaluations') }}"
                                                class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-gray-700 hover:bg-gray-50 transition-colors font-medium">
                                                {{-- SVG de fichier --}}
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                Revenir en arrière
                                            </a>
                                        @else
                                            <div></div> {{-- Empty spacer for alignment --}}
                                        @endif

                                        @if ($categoryIndex < count($categories) - 1)
                                            <button type="button" onclick="changeStep({{ $categoryIndex + 1 }})"
                                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                                                Suivant
                                            </button>
                                        @else
                                            <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                                                Soumettre l'Évaluation
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </form>
                @else
                    @include('frontend.menu1.eneam.evaluation.components._completed-form', [
                        'categories' => $categories,
                        'questionsByCategory' => $questionsByCategory,
                        'reponsesByQuestion' => $reponsesByQuestion,
                    ])
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize stepper
            updateProgressBar();
        });

        // In the scripts section
        function changeStep(stepIndex) {
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(step => {
                step.classList.remove('active');
            });

            // Show selected step
            const stepElement = document.getElementById(`step-${stepIndex}`);
            stepElement.classList.add('active');

            // Update indicators
            document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
                if (index === stepIndex) {
                    indicator.classList.add('active', 'bg-indigo-600');
                    indicator.classList.remove('bg-gray-200');
                } else {
                    indicator.classList.remove('active', 'bg-indigo-600');
                    indicator.classList.add('bg-gray-200');
                }
            });

            // Update progress bar
            updateProgressBar();

            // Scroll to category header with offset
            setTimeout(() => {
                const categoryHeader = document.getElementById("questions-top");
                if (categoryHeader) {
                    const headerOffset = 100;
                    const elementPosition = categoryHeader.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }, 50); // Small delay to allow DOM update
        }

        function updateProgressBar() {
            const activeStep = document.querySelector('.step-indicator.active');
            if (!activeStep) return;

            const stepIndex = parseInt(activeStep.dataset.step);
            const totalSteps = document.querySelectorAll('.step-indicator').length;

            // Calculate progress percentage
            const progressPercentage = ((stepIndex + 1) / totalSteps) * 100;

            // Update progress bar
            const progressBar = document.getElementById('progress-bar');
            if (progressBar) {
                progressBar.style.width = `${progressPercentage}%`;
            }
        }

        // Handle form validation errors
        @if ($errors->any())
            // Find first step with error
            let firstErrorStep = -1;
            const stepContents = document.querySelectorAll('.step-content');

            stepContents.forEach((step, index) => {
                if (step.querySelector('.border-red-500, .border-red-300') && firstErrorStep === -1) {
                    firstErrorStep = index;
                }
            });

            // Show first step with error
            if (firstErrorStep !== -1) {
                changeStep(firstErrorStep);
            }
        @endif
    </script>
@endsection
