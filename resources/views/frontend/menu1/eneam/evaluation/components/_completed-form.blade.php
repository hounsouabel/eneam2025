@props(['categories' => null, 'questionsByCategory' => null, 'reponsesByQuestion' => null])

<!-- Display submitted answers grouped by category -->
<div class="space-y-8">
    @php $globalIndex = 0; @endphp

    @foreach ($categories as $category)
        @php
            $categoryQuestions = $questionsByCategory->get($category, collect());
        @endphp

        @if ($categoryQuestions->isNotEmpty())
            <!-- Category Header -->
            <div
                class="rounded-xl p-6 border shadow-sm mb-6">
                <div class="flex items-center mb-2">
                    <div
                        class="w-10 h-10 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-green-900">{{ $category }}</h3>
                    </div>
                </div>
            </div>

            <!-- Questions in this category -->
            <div class="space-y-6 ml-4">
                @foreach ($categoryQuestions as $question)
                    @php
                        $response = $reponsesByQuestion->get($question->id);
                    @endphp

                    <div class="py-2">
                        <div
                            class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm border-l-4 border-l-green-500">
                            <div class="mb-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    Question {{ $globalIndex + 1 }}
                                    @if ($question['obligatoire'])
                                        <span class="text-red-500 text-sm">*</span>
                                    @endif
                                </h4>
                                <p class="text-gray-700 text-base">{{ $question['intitule'] }}</p>
                            </div>

                            <div class="mt-6">
                                <p class="text-gray-900 font-medium mb-2">Votre réponse :</p>
                                <div class="p-4 bg-blue-50 rounded-lg border">
                                    @if ($response)
                                        @if ($question['type']['nom'] == 'checkbox' && $response->choice)
                                            <p class="text-gray-800">{{ $response->choice->valeur }}
                                            </p>
                                        @else
                                            @if ($response->valeur)
                                                <p class="text-gray-800">{{ $response->valeur }}</p>
                                            @else
                                                <p class="text-gray-500 font-bold">Aucune réponse fournie</p>
                                            @endif
                                        @endif
                                    @else
                                        <p class="text-gray-500 italic">Aucune réponse fournie</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @php $globalIndex++; @endphp
                @endforeach
            </div>
        @endif
    @endforeach

    <div class="text-center mt-8">
        <a href="{{ route('front-evaluations') }}"
            class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-gray-700 hover:bg-gray-50 transition-colors font-medium">
            {{-- SVG de fichier --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Voir toutes mes évaluations
        </a>
    </div>
</div>
