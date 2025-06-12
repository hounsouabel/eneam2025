@props(['errors' => null])

<div class="bg-red-50 border-l-4 border-red-400 p-6 rounded-r-lg shadow-md mt-5 mb-8">
    <div class="flex items-start">
        <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div class="flex-1">
            <h3 class="text-lg font-semibold text-red-800 mb-2">Erreur{{ count($errors->keys()) > 1 ? 's' : '' }}</h3>
            <p class="text-red-700 mb-3">Veuillez corriger les erreurs suivantes avant de soumettre:</p>
            <ul class="text-red-700 space-y-1">
                @foreach ($errors->keys() as $errorKey)
                    @if (str_starts_with($errorKey, 'reponses.'))
                        @php
                            // Extract question index from error key like "reponses.0" or "reponses.0.valeur"
                            preg_match('/reponses\.(\d+)/', $errorKey, $matches);
                            $questionIndex = isset($matches[1]) ? (int) $matches[1] : null;

                            $questionNumber = $questionIndex !== null ? $questionIndex + 1 : '?';

                            $questionText =
                                $questionIndex !== null && isset($questions[$questionIndex])
                                    ? $questions[$questionIndex]['intitule']
                                    : 'Question inconnue';

                            // Truncate long question text
                            $shortQuestionText =
                                strlen($questionText) > 20 ? substr($questionText, 0, 20) . '...' : $questionText;
                        @endphp
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2 flex-shrink-0">•</span>
                            <span>
                                <strong>Question {{ $questionNumber }}</strong>
                                <em class="text-gray-600">("{{ $shortQuestionText }}")</em>
                                <strong>⇒</strong>
                                {{ $errors->first($errorKey) }}
                            </span>
                        </li>
                    @else
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2 flex-shrink-0">•</span>
                            <span>{{ $errors->first($errorKey) }}</span>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</div>
