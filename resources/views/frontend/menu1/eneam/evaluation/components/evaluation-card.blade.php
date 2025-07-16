@props(['programmation' => null, 'isSubmitted' => false])

<div class="p-3 flex">
    <div class="group flex-1">
        <a href="{{ route('show-formulaire', encryptid($programmation->id)) }}"
            class="h-full flex flex-col rounded-lg border border-gray-200 p-5 bg-white shadow-sm transition-all duration-300 hover:shadow-md hover:border-indigo-200">
            <div class="flex flex-1">
                <div class="mr-4 mt-1 flex-shrink-0">
                    <div class="bg-gray-100 text-gray-600 rounded-lg w-12 h-12 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <div class="flex flex-1 flex-col">
                    <div class="flex items-start justify-between mb-1">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2">{{ $programmation->ecueRelation->nom }}</h3>
                        @if ($isSubmitted)
                            <span
                                class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full ml-2 flex-shrink-0">
                                Évalué
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600 mb-3 flex-1">
                        {{ $programmation->enseignantRelation?->nom ?? 'Enseignant non renseigné' }}
                        {{ $programmation->enseignantRelation?->prenom ?? '' }}
                    </p>
                    <div class="flex gap-4 text-xs font-medium mt-auto">
                        <span class="bg-gray-100 text-gray-700 rounded-full px-3 py-1">
                            {{ $programmation->ecueRelation->code ?? 'N/A' }}
                        </span>
                        <span class="bg-gray-100 text-gray-700 rounded-full px-3 py-1">
                            {{ $programmation->credit ?? 'N/A' }} crédit{{ $programmation->credit > 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
