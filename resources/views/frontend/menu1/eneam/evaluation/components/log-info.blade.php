@props(['etudiant' => null, 'titre' => 'ENEAM'])

<div class="haut border-b border-gray-200 bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-10 lg:gap-6">

            {{-- Titre de la page --}}
            <div class="flex-shrink-0">
                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-bleu leading-tight">
                    {{ $titre }}
                </h3>
                <div class="w-16 sm:w-20 h-1 sm:h-2 mt-2 bg-bleu rounded-full" data-aos="fade-down"
                    data-aos-duration="3000"></div>
            </div>

            {{-- Informations utilisateur --}}
            <div class="flex items-center justify-between lg:justify-end gap-4">

                <div class="flex items-center gap-3">
                    {{-- Logo d'utilisatuer --}}
                    <div
                        class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-black" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 mb-0.5">Connecté en tant que</p>
                        <p class="font-semibold text-gray-900 text-sm sm:text-base truncate">
                            {{ $etudiant->nom ?? 'Étudiant' }} {{ $etudiant->prenoms ?? '' }}
                        </p>
                        <p class="text-xs sm:text-sm text-indigo-600 font-medium">
                            {{ $etudiant->classe->code ?? '' }}</p>
                    </div>
                </div>

                {{-- Bouton de logout --}}
                <form method="POST" action="{{ route('etudiant.logout') }}" class="flex-shrink-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="Se déconnecter"
                        class="inline-flex items-center px-3 py-2 sm:px-4 sm:py-2 text-xs sm:text-sm font-medium text-red-600 hover:text-white border border-red-300 hover:border-red-500 rounded-lg transition-all duration-200 hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <svg class="w-4 h-4 sm:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span class="hidden sm:inline">Se déconnecter</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
