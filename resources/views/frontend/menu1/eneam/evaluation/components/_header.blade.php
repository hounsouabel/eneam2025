@props(['etudiant' => null, 'hasSubmitted' => false, 'programmation' => null])

<div
    class="haut relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50 rounded-2xl border border-blue-100 shadow-sm">
    <!-- Background decoration -->

    <div class="relative z-10 p-6 sm:p-8">
        <!-- Back button -->
        <div class="mb-8">
            <a href="{{ route('front-evaluations') }}"
                class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 transition-all duration-200 text-sm font-medium group hover:bg-blue-50 px-3 py-2 rounded-lg -ml-3">
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour aux évaluations
            </a>
        </div>

        <!-- Status badge -->
        @if ($hasSubmitted)
            <div class="mb-6">
                <div
                    class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm font-medium px-4 py-2 rounded-full border border-green-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Évaluation terminée
                </div>
            </div>
        @endif

        <!-- Main header -->
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-3 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Évaluation d'Enseignement</h1>
                </div>
            </div>
        </div>

        <!-- Student and course information grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Student info -->
            <div
                class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center gap-4">
                    <div class="bg-emerald-100 p-3 rounded-xl">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span
                                class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">ÉTUDIANT</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 truncate">
                            {{ $etudiant->nom ?? 'Étudiant' }} {{ $etudiant->prenoms ?? '' }}
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $etudiant->classe->code ?? 'Classe non renseignée' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Course info -->
            <div
                class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="bg-blue-100 p-3 rounded-xl">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">ECUE</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 leading-tight">
                            {{ $programmation->ecueRelation->nom }}
                        </h3>

                        <!-- Course details -->
                        <div class="space-y-2 text-sm">
                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                    {{ $programmation->code_ecue ?? 'N/A' }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $programmation->heure_theorique }}h
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                        </path>
                                    </svg>
                                    {{ $programmation->credit ?? 'N/A' }}
                                    crédit{{ ($programmation->credit ?? 0) > 1 ? 's' : '' }}
                                </span>
                            </div>

                            <div class="pt-2 border-t border-gray-100">
                                <p class="text-xs text-gray-500 mb-1">UE</p>
                                <p class="font-medium text-gray-700">{{ $programmation->ue->nom ?? 'Non renseignée' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teacher info -->
        <div
            class="mt-6 bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center gap-4">
                <div class="bg-purple-100 p-3 rounded-xl">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                        </path>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <span
                            class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-full">ENSEIGNANT</span>
                    </div>
                    <h3 class="font-semibold text-gray-900">
                        {{ $programmation->enseignantRelation?->nom ?? 'Non renseigné' }}
                        {{ $programmation->enseignantRelation?->prenom ?? '' }}
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>
