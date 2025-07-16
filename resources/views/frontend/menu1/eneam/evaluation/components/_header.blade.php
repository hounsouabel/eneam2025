@props(['etudiant' => null, 'hasSubmitted' => false, 'programmation' => null])

<div class="haut bg-white rounded-xl border-t-4 border-blue-600 p-6">

    @if ($hasSubmitted)
        <div class="mb-4">
            <span class="inline-block bg-green-100 text-green-700 text-sm font-medium px-4 py-2 rounded-full">
                Évaluation déjà remplie
            </span>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-8">
        <div class="bg-blue-600 rounded-xl p-3">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Évaluation d'Enseignement</h1>
            <div class="h-1 w-24 bg-blue-600 rounded-full mt-2"></div>
        </div>
    </div>

    {{-- Informations de l'étudiant --}}
    <div class="bg-emerald-50 rounded-xl p-4 mb-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-emerald-500 p-2 rounded-lg">

                    {{-- SVG d'utilisateur --}}
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                        </path>
                    </svg>

                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900">
                        {{ $etudiant->nom ?? 'Étudiant' }} {{ $etudiant->prenoms ?? '' }}
                    </h3>
                    <p class="text-sm text-gray-600">{{ $etudiant->classe->code ?? 'Classe non renseignée' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations sur le cour --}}
    <div class="bg-blue-50 rounded-xl p-4">

        <div class="flex items-center gap-4 mb-4">
            <div class="bg-blue-600 p-2 rounded-lg">
                {{-- SVG de livre --}}
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $programmation->ecueRelation->nom }}</h2>
                <p class="text-sm text-gray-600 mb-1">
                    {{ $programmation->code_ecue ?? 'N/A' }} • {{ $programmation->credit ?? 'N/A' }}
                    crédit{{ ($programmation->credit ?? 0) > 1 ? 's' : '' }} • {{ $programmation->heure_theorique }} heures
                </p>
                <p class="text-sm text-blue-600 font-medium">
                    UE : {{ $programmation->ue->nom ?? 'Non renseignée' }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-3 border-t border-blue-100">
            <div class="bg-gray-100 p-2 rounded-lg">
                {{-- SVG de professeur --}}
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Enseignant</p>
                <p class="font-medium text-gray-800">
                    {{ $programmation->enseignantRelation?->nom ?? 'Non renseigné' }}
                    {{ $programmation->enseignantRelation?->prenom ?? '' }}
                </p>
            </div>
        </div>
    </div>
</div>
