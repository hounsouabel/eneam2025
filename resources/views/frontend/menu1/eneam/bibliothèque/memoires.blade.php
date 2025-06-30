@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
    Archive de Mémoires
@endsection

@section('top-image')
    <style>
        .haut {
            background-image: url("{{ asset('images/bibliothèque/archive.jpg') }}");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: bottom;
            height: 400px;
            width: 100%;
        }
    </style>
@endsection

@section('title')
    Archive de Mémoires
@endsection

@section('links')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
@endsection

@section('styles')
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --accent: #f59e0b;
            --light: #f8fafc;
            --dark: #1e293b;
            --gray: #64748b;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Base Styles */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }

        /* Card Styles */
        .memoire-card {
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease forwards;
            opacity: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            background: white;
            position: relative;
        }

        .memoire-card:hover {
            scale: 1.05;
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .memoire-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        }

        /* Tag Styles */
        .tag {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .tag-primary {
            background-color: #dbeafe;
            color: var(--primary-dark);
        }

        .tag-accent {
            background-color: #fef3c7;
            color: #92400e;
        }

        /* Search & Filter */
        .search-box {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .filter-section {
            transition: all 0.3s ease;
        }

        .filter-toggle {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-toggle:hover {
            color: var(--primary);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .memoire-card {
                margin-bottom: 1.5rem;
            }
        }

        /* Loading Animation */
        .loading-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Rating Stars */
        .rating-stars {
            color: var(--accent);
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-gray-50">
        {{-- <!-- Hero Section -->
        <div class="haut flex items-center justify-center relative">
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
            <div class="relative z-10 text-center px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Bibliothèque des Mémoires</h1>
                <p class="text-xl text-gray-200 max-w-2xl mx-auto">Explorez les travaux de recherche de nos étudiants et
                    trouvez l'inspiration pour vos propres projets</p>
            </div>
        </div> --}}

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search and Filter Bar -->
            <div class="mb-8">
                <div class="search-box bg-transparent rounded-xl p-4 shadow-md">
                    <form action="{{ route('bibliothèque-memoires') }}" method="GET">
                        <div class="flex flex-col md:flex-row gap-4">
                            <!-- Search Input -->
                            <div class="flex-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg focus:ring-0 focus:ring-blue focus:border-transparent"
                                    placeholder="Rechercher par thème, mots-clés, auteur...">
                            </div>

                            <!-- Search Button -->
                            <button type="submit"
                                class="px-6 py-3 bg-bleu text-white font-medium rounded-lg hover:bg-bleu/80 transition duration-200 flex items-center justify-center">
                                <i class="fas fa-search mr-2"></i> Rechercher
                            </button>

                            <!-- Filter Toggle (Mobile) -->
                            <button type="button" id="filterToggle"
                                class="md:hidden px-4 py-3 border border-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-filter mr-2"></i> Filtres
                            </button>
                        </div>

                        <!-- Advanced Filters -->
                        <div id="filterSection" class="filter-section mt-4 hidden md:block">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Filière Filter -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Filière</label>
                                    <select name="filiere"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 focus:ring-0 focus:ring-primary focus:border-transparent">
                                        <option value="">Toutes les filières</option>
                                        @foreach ($filieres as $filiere)
                                            <option value="{{ $filiere->id }}" {{ request('filiere') == $filiere->id ? 'selected' : '' }}>
                                                {{ $filiere->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Département Filter -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Départements</label>
                                    <select name="departement"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 focus:ring-0 focus:ring-primary focus:border-transparent">
                                        <option value="">Tous les départements</option>
                                        @foreach ($departements as $departement)
                                            <option value="{{ $departement->id }}" {{ request('departement') == $departement->id ? 'selected' : '' }}>
                                                {{ $departement->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Cycle Filter -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Cycle</label>
                                    <select name="cycle"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 focus:ring-0 focus:ring-primary focus:border-transparent">
                                        <option value="">Tous les cycles</option>
                                        @foreach ($cycles as $cycle)
                                            <option value="{{ $cycle->id }}" {{ request('cycle') == $cycle->id ? 'selected' : '' }}>
                                                {{ $cycle->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Année Filter -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Année</label>
                                    <select name="annee"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 focus:ring-0 focus:ring-primary focus:border-transparent">
                                        <option value="">Toutes les années</option>
                                        @for ($i = date('Y'); $i >= date('Y') - 10; $i--)
                                            <option value="{{ $i }}" {{ request('annee') == $i ? 'selected' : '' }}>{{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-end mt-4 gap-4">
                                <button type="submit"
                                    class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:shadow-lg hover:bg-green-700 transition duration-200">
                                    Filtrer
                                </button>
                                <a href="{{ route('bibliothèque-memoires') }}"
                                    class="flex-1 px-4 py-2 bg-gray-300 text-gray-300 rounded-lg hover:bg-gray-200  transition duration-200 text-center">
                                    Réinitialiser
                                </a>
                            </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Results Info -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div class="mb-4 md:mb-0">
                <h2 class="text-2xl font-semibold text-gray-800">
                    @if(request()->hasAny(['search', 'filiere', 'cycle', 'annee', 'mention']))
                        Résultats de recherche
                    @else
                        Mémoires récents
                    @endif
                </h2>
                <p class="text-gray-600">{{ $memoires->total() }} résultat(s) trouvé(s)</p>
            </div>

            <!-- Sort Options -->
            <div class="flex items-center">
                <span class="mr-2 text-gray-600">Trier par :</span>
                <select id="sortSelect"
                    class="border border-gray-200 rounded-lg px-3 py-2 focus:ring-0 focus:ring-primary focus:border-transparent">
                    <option value="recent">Plus récent</option>
                    <option value="ancien">Plus ancien</option>
                    <option value="popular">Plus téléchargés</option>
                </select>
            </div>
        </div>

        <!-- Memoires Grid -->
        @if ($memoires->isEmpty())
            <div class="bg-white rounded-xl shadow-md p-8 text-center">
                <i class="fas fa-book-open text-5xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-medium text-gray-700 mb-2">Aucun mémoire trouvé</h3>
                <p class="text-gray-500 mb-4">Essayez de modifier vos critères de recherche ou vos filtres.</p>
                <a href="{{ route('bibliothèque-memoires') }}"
                    class="inline-block px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition duration-200">
                    Réinitialiser les filtres
                </a>
            </div>
        @else

            <div class="memoires-container">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($memoires as $memoire)
                        <!--Mémoire Card -->
                        <div class="memoire-card" style="animation-delay: {{ $loop->index * 0.1 }}s">
                            <div class="p-6">
                                <!-- Header with Title and Year -->
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-lg font-bold text-gray-800">{{ Str::limit($memoire->theme, 50) }}</h3>
                                    <span class="text-sm text-gray-500">{{ $memoire->binome->etudiant1->annee ?? date('Y') }}</span>
                                </div>

                                <!-- Authors -->
                                <div class="flex items-center mb-4">
                                    <div
                                        class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->etudiant1->nom ?? '' }}
                                            {{ $memoire->binome->etudiant1->prenom ?? '' }}
                                            @if($memoire->binome && $memoire->binome->etudiant2)
                                                & {{ $memoire->binome->etudiant2->nom ?? '' }}
                                                {{ $memoire->binome->etudiant2->prenom ?? '' }}
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $memoire->binome->etudiant1->departement->code ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Supervisor -->
                                <div class="flex items-center mb-4">
                                    <div
                                        class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->maitre_memoire_attribue->nom ?? 'N/A' }}
                                            {{ $memoire->binome->maitre_memoire_attribue->prenom ?? '' }}
                                        </p>
                                        <p class="text-xs text-gray-500">Encadreur</p>
                                    </div>
                                </div>

                                <!-- Metadata -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span class="tag tag-primary">
                                        <i class="fas fa-graduation-cap mr-1"></i>
                                        {{ $memoire->binome->etudiant1->classe->cycle->nom ?? 'N/A' }}
                                    </span>
                                    {{-- @if ($memoire->note_finale)
                                    <span class="tag tag-accent">
                                        <i class="fas fa-star mr-1"></i>
                                        @php
                                        $mention = 'N/A';
                                        if ($memoire->note_finale !== null) {
                                        if ($memoire->note_finale >= 16) {
                                        $mention = 'Très Bien';
                                        } elseif ($memoire->note_finale >= 14) {
                                        $mention = 'Bien';
                                        } elseif ($memoire->note_finale >= 12) {
                                        $mention = 'Assez Bien';
                                        } elseif ($memoire->note_finale >= 10) {
                                        $mention = 'Passable';
                                        }
                                        }
                                        @endphp
                                        {{ $mention }}
                                    </span>
                                    @endif --}}

                                </div>

                                <!-- Abstract Preview -->
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600 mb-2">
                                        <strong>Résumé :</strong> {{ Str::limit($memoire->resume, 120) }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <strong>Mots-clés :</strong> {{ $memoire->mots_cles }}
                                    </p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex justify-between items-center">
                                    <a href="{{ route('bibliothèque-details-memoire', encryptid($memoire->fichier_id)) }}"
                                        class="text-sm font-medium  hover:text-gray-600 flex items-center" style="color: #2563eb">
                                        <i class="fas fa-eye mr-1"></i> Voir détails
                                    </a>

                                    @if($memoire->fichier)
                                        <a href="{{ route('memoires.download', encryptid($memoire->fichier_id)) }}"
                                            class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-lg hover:bg-green-200 transition duration-200 flex items-center">
                                            <i class="fas fa-download mr-1"></i> PDF
                                        </a>
                                    @else
                                        <span class="px-3 py-1 bg-gray-100 text-gray-500 text-sm rounded-lg">
                                            PDF non disponible
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->

                <div class="flex flex-col md:flex-row items-center justify-between gap-4 my-4">
                    <!-- Affichage des informations -->
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        Affichage de {{ $memoires->firstItem() }} à {{ $memoires->lastItem() }} sur {{ $memoires->total() }}
                        entrées
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center md:justify-end">
                        <nav class="inline-flex rounded-md shadow-sm -space-x-px">
                            <!-- Bouton Précédent -->
                            <a href="{{ $memoires->previousPageUrl() }}"
                                class="px-3 py-2 rounded-l-md text-sm font-medium text-gray-500 hover:text-bleu {{ $memoires->onFirstPage() ? 'cursor-not-allowed opacity-50' : '' }}"
                                @if($memoires->onFirstPage()) aria-disabled="true" @endif>
                                Précédente
                            </a>

                            <!-- Numéros de page -->
                            @php
                                // Calcul des pages à afficher (max 5)
                                $start = max(1, $memoires->currentPage() - 2);
                                $end = min($memoires->lastPage(), $start + 4);
                                $start = max(1, $end - 4); // Ajustement si on est près de la fin
                            @endphp

                            @if($start > 1)
                                <a href="{{ $memoires->url(1) }}"
                                    class="px-3 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-200 hover:bg-gray-50">
                                    1
                                </a>
                                @if($start > 2)
                                    <span class="px-3 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500">...</span>
                                @endif
                            @endif

                            @for($i = $start; $i <= $end; $i++)
                                <a href="{{ $memoires->url($i) }}"
                                    class="px-3 py-2 text-sm font-medium {{ $i == $memoires->currentPage() ? 'bg-bleu text-white' : 'bg-white text-gray-500 hover:bg-bleu/80 hover:text-white' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            @if($end < $memoires->lastPage())
                                @if($end < $memoires->lastPage() - 1)
                                    <span class="px-3 py-2 bg-white text-sm font-medium text-gray-500">...</span>
                                @endif
                                <a href="{{ $memoires->url($memoires->lastPage()) }}"
                                    class="px-3 py-2 border border-gray-300 bg-white text-sm font-medium  hover:bg-gray-50">
                                    {{ $memoires->lastPage() }}
                                </a>
                            @endif

                            <!-- Bouton Suivant -->
                            <a href="{{ $memoires->nextPageUrl() }}"
                                class="px-3 py-2 rounded-r-md  text-sm font-medium text-gray-500 hover:bg-gray-50 {{ !$memoires->hasMorePages() ? 'cursor-not-allowed opacity-50' : '' }}"
                                @if(!$memoires->hasMorePages()) aria-disabled="true" @endif>
                                Suivante
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        @endif
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Toggle filters on mobile
        document.getElementById('filterToggle').addEventListener('click', function () {
            const filterSection = document.getElementById('filterSection');
            filterSection.classList.toggle('hidden');

            // Change icon based on state
            const icon = this.querySelector('i');
            if (filterSection.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-filter');
            } else {
                icon.classList.remove('fa-filter');
                icon.classList.add('fa-times');
            }
        });

        // Sort functionality
        document.getElementById('sortSelect').addEventListener('change', function () {
            const sortValue = this.value;
            const url = new URL(window.location.href);

            // Update URL with sort parameter
            url.searchParams.set('sort', sortValue);
            window.location.href = url.toString();
        });

        // Set initial sort value from URL
        const urlParams = new URLSearchParams(window.location.search);
        const sortParam = urlParams.get('sort');
        if (sortParam) {
            document.getElementById('sortSelect').value = sortParam;
        }

        // Smooth scroll to top when paginating
        document.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                setTimeout(() => {
                    window.location.href = this.href;
                }, 500);
            });
        });
    </script>
    {{--
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {
            const $form = $('form'); // Ton formulaire principal

            // Intercepter la soumission
            $form.on('submit', function (e) {
                e.preventDefault();
                fetchMemoires($(this).serialize());
            });

            // Intercepter le clic sur pagination
            $(document).on('click', '#memoires-container .pagination a', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');
                const queryString = url.split('?')[1];
                fetchMemoires(queryString);
            });

            function fetchMemoires(queryString) {
                $.ajax({
                    url: "{{ route('bibliothèque-memoires') }}?" + queryString,
                    type: 'GET',
                    beforeSend: function () {
                        $('#memoires-container').html('<p class="text-center text-gray-500">Chargement...</p>');
                    },
                    success: function (data) {
                        $('#memoires-container').html($(data).find('#memoires-container').html());
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    },
                    error: function () {
                        $('#memoires-container').html('<p class="text-red-500">Une erreur est survenue.</p>');
                    }
                });
            }
        });
    </script> --}}
    {{--
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.querySelector('form');

            // Intercepter la soumission du formulaire
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(form);
                const queryString = new URLSearchParams(formData).toString();
                fetchMemoires(queryString);
            });

            // Intercepter les clics sur les liens de pagination
            document.addEventListener('click', function (e) {
                if (e.target.closest('#memoires-container .pagination a')) {
                    e.preventDefault();
                    const link = e.target.closest('a');
                    const url = new URL(link.href);
                    fetchMemoires(url.searchParams.toString());
                }
            });

            function fetchMemoires(queryString) {
                const container = document.getElementById('memoires-container');
                container.innerHTML = '<p class="text-center text-gray-500">Chargement...</p>';

                fetch(`{{ route('bibliothèque-memoires') }}?${queryString}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Erreur réseau');
                        return response.text();
                    })
                    .then(html => {
                        // Remplace uniquement le bloc de résultats
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newContent = doc.querySelector('#memoires-container');
                        container.innerHTML = newContent.innerHTML;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    })
                    .catch(() => {
                        container.innerHTML = '<p class="text-red-500">Une erreur est survenue.</p>';
                    });
            }
        });
    </script> --}}

@endsection