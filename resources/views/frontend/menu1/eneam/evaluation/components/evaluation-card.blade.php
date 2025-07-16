@props(['programmation' => null, 'isSubmitted' => false])
<div class="w-full h-full">
    <div class="group w-full h-full">
        <a href="{{ route('show-formulaire', encryptid($programmation->id)) }}"
            class="flex flex-col w-full h-full min-h-[140px] sm:min-h-[160px] rounded-lg border border-gray-200 p-4 sm:p-5 bg-white shadow-sm transition-all duration-300 hover:shadow-md hover:border-indigo-200 active:bg-gray-50">

            {{-- Mobile-optimized layout --}}
            <div class="flex flex-col sm:flex-row sm:items-start gap-3 sm:gap-4 flex-1">
                {{-- Icon and status row for mobile --}}
                <div class="flex items-center justify-between sm:justify-start">
                    <div
                        class="bg-gray-100 text-gray-600 rounded-lg w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    @if ($isSubmitted)
                        <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full sm:hidden">
                            Évalué
                        </span>
                    @endif
                </div>

                {{-- Content section --}}
                <div class="flex-1 min-w-0 flex flex-col h-full">
                    {{-- Title and status for desktop --}}
                    <div class="flex items-start justify-between mb-2 gap-2">
                        <h3 class="text-base sm:text-lg font-bold text-gray-900 leading-tight pr-2 flex-1"
                            style="word-break: break-word;">
                            {{ $programmation->ecueRelation->nom }}
                        </h3>
                        @if ($isSubmitted)
                            <span
                                class="hidden sm:inline text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full flex-shrink-0">
                                Évalué
                            </span>
                        @endif
                    </div>

                    {{-- Teacher name --}}
                    <p class="text-sm text-gray-600 mb-3 leading-relaxed flex-1">
                        {{ $programmation->enseignantRelation?->nom ?? 'Enseignant non renseigné' }}
                        {{ $programmation->enseignantRelation?->prenom ?? '' }}
                    </p>

                    {{-- Course details - responsive layout --}}
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 text-xs font-medium mt-auto">
                        <span
                            class="bg-gray-100 text-gray-700 rounded-full px-3 py-1 text-center sm:text-left inline-block">
                            {{ $programmation->ecueRelation->code ?? 'N/A' }}
                        </span>
                        <span
                            class="bg-gray-100 text-gray-700 rounded-full px-3 py-1 text-center sm:text-left inline-block">
                            {{ $programmation->credit ?? 'N/A' }} crédit{{ $programmation->credit > 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Visual feedback for touch --}}
            <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-100 sm:hidden">
                <div class="flex items-center justify-center text-xs text-gray-500">
                    <span>Appuyez pour évaluer</span>
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </div>
        </a>
    </div>
</div>
