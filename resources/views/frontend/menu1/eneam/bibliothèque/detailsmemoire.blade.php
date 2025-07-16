@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #021f74 !important;
            --primary-dark: #1e40af !important;
            --accent: #9c660963;
            --orange: #f59e0b;

        }

        .bg-primary {
            background-color: #2563eb !important;
        }

        .bg-accent {
            background-color: var(--accent);
        }

        .text-primary {
            color: var(--primary) !important;
        }

        .text-orange {
            color: var(--orange);
        }

        .border-primary {
            border-color: var(--primary) !important;
        }

        .focus\:ring-primary:focus {
            --tw-ring-color: var(--primary) !important;
        }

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

        .details {
            color: #2563eb;
            background-color: #f8fafc
        }

        :hover.details {
            color: white;
            background-color: #2563eb
        }

        .memoire-card:hover {
            scale: 1.05;
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

    </style>
@endsection

@section('top-title')
    Détails - Mémoire
@endsection

@section('top-image')
    <style>
        .haut {
            background-image: url("{{ asset('images/bibliothèque/archive.jpg') }}");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            height: 350px;
        }
    </style>
@endsection

@section('title')
    Détails
@endsection

@section('content')
    <div class="min-h-screen bg-gray-50 pb-12">
        <!-- Main Content -->
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-lg">
                <!-- Memoire Header -->
                <div class="border-b border-gray-200 p-6 md:p-8">
                    <div class="flex flex-col items-start justify-between md:flex-row md:items-center">
                        <div class="mb-4 md:mb-0">
                            <h2 class="text-2xl font-bold text-gray-800">{{ $memoire->theme }}</h2>
                            <div class="mt-2 flex items-center">
                                <span class="mr-4 text-sm text-gray-600">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ $memoire->binome->etudiant1->annee ?? date('Y') }}
                                </span>
                                <span class="text-sm text-gray-600">
                                    <i class="fas fa-download mr-1"></i>
                                    {{ $memoire->fichier->nombre_telechargements ?? 0 }} téléchargements
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-row gap-4 sm:flex-row">
                            @if ($memoire->fichier)
                                <a href="{{ route('memoires.download', encryptid($memoire->fichier_id)) }}"
                                            class="px-3 py-1 bg-green-100 hover:bg-green-700 hover:text-white text-green-700 text-sm rounded-lg transition duration-200 flex items-center">
                                            <i class="fas fa-download mr-1"></i> Télécharger le PDF
                                        </a>
                            @endif
                            <a href="{{ route('memoires.index') }}"
                                class="flex items-center justify-center rounded-lg px-4 py-2 text-gray-700 transition duration-200 hover:bg-gray-100">
                                </i> Retour
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Memoire Content -->
                <div class="grid grid-cols-1 gap-0 lg:grid-cols-3">
                    <!-- PDF Preview (if available) -->
                    @if ($memoire->fichier)
                        <div class="p-3 sm:p-6 md:order-2 md:p-8 lg:col-span-2">
                            <h3 class="mb-4 text-xl font-semibold text-gray-800">Aperçu du document</h3>
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                                @if (isset($imageUrl))
                                    {{-- <p>Première page :</p> --}}
                                    <img src="{{ asset($imageUrl) }}" alt="Aperçu de la première page du mémoire {{ $memoire->theme }}">
                                @else
                                    <p>Aucun aperçu disponible.</p>
                                @endif
                                {{-- <iframe src={{ route('memoires.download', encryptid($memoire->fichier_id)) }}
                                    class="w-full h-96 border-0"
                                    frameborder="0">
                                    Votre navigateur ne supporte pas les PDF. <a
                                        href="{{ route('memoires.download', encryptid($memoire->fichier_id)) }}"
                                        target="_blank">Téléchargez-le</a> à la place.
                                </iframe> --}}

                            </div>
                        </div>
                    @endif

                    <!-- Main Content - Abstract -->
                    <div class="p-6 md:order-1 md:p-8 lg:col-span-2">
                        <h3 class="mb-4 text-xl font-semibold text-gray-800">Résumé</h3>

                        <div class="text-gray-700">
                            {{ $memoire->resume }}
                        </div>
                    </div>


                    <!-- Left Sidebar - Metadata -->

                    <div class="bg-gray-50 p-6 md:order-3 lg:col-span-1">
                        <div class="space-y-6">
                            <!-- Authors Section -->
                            <div>
                                <h3 class="mb-3 flex items-center text-lg font-semibold text-gray-800">
                                    <i class="fas fa-user-graduate text-primary mr-2"></i>
                                    Auteurs
                                </h3>
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <div
                                            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gray-200">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-700">
                                                {{ $memoire->binome->etudiant1->nom ?? 'N/A' }}
                                                {{ $memoire->binome->etudiant1->prenoms ?? '' }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($memoire->binome && $memoire->binome->etudiant2)
                                        <div class="flex items-center">
                                            <div
                                                class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gray-200">
                                                <i class="fas fa-user text-gray-500"></i>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-gray-700">
                                                    {{ $memoire->binome->etudiant2->nom }}
                                                    {{ $memoire->binome->etudiant2->prenoms }}
                                                </p>

                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Supervisor Section -->
                            <div class="mt-4">
                                <h3 class="mb-3 flex items-center text-lg font-semibold text-gray-800">
                                    <i class="fas fa-chalkboard-teacher text-primary mr-2"></i>
                                    Encadreur
                                </h3>
                                <div class="flex items-center">
                                    <div
                                        class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gray-200">
                                        <i class="fas fa-user-tie text-gray-500"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->maitre_memoire_attribue->nom ?? 'N/A' }}
                                            {{ $memoire->binome->maitre_memoire_attribue->prenom ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Details Section -->
                            <div class="mt-4 ">
                                <div class="details">
                                    <h3 class="mb-3 flex items-center text-lg font-semibold text-gray-800">
                                        <i class="fas fa-info-circle text-primary mr-2"></i>
                                        Détails
                                    </h3>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Filière:</span>
                                        <span class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->etudiant1->classe->filiere->code ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Cycle:</span>
                                        <span class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->etudiant1->classe->cycle->nom ?? 'N/A' }}
                                        </span>
                                    </div>
                                    {{-- <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Mention:</span>
                                        <span class="text-sm font-medium text-gray-700">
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
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Statut:</span>
                                        <span class="text-sm font-medium text-gray-700 capitalize">
                                            {{ $memoire->statut ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Pages:</span>
                                        <span class="text-sm font-medium text-gray-700">
                                            {{ $memoire->nombre_pages ?? 'N/A' }}
                                        </span>
                                    </div> --}}
                                </div>
                            </div>

                            <!-- Keywords Section -->
                            <div class="mt-4">
                                <h3 class="mb-3 flex items-center text-lg font-semibold text-gray-800">
                                    <i class="fas fa-tags text-primary mr-2"></i>
                                    Mots-clés
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach (explode(',', $memoire->mots_cles) as $keyword)
                                        <span class="text-orange tag tag-accent rounded-full bg-gray-300 px-3 py-1 text-sm">
                                            {{ trim($keyword) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Memoires -->
            @if ($relatedMemoires->isNotEmpty())
                <div class="mt-10">
                    <h2 class="mb-6 text-2xl font-bold text-gray-800">Mémoires similaires</h2>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($relatedMemoires as $related)
                            <div
                                class="memoire-card overflow-hidden rounded-lg bg-white shadow-md transition-shadow duration-300 hover:shadow-lg">
                                <div class="p-6">
                                    <div class="mb-3 flex items-start justify-between">
                                        <h3 class="text-lg font-bold text-gray-800">{{ Str::limit($related->theme, 50) }}
                                        </h3>
                                        <span
                                            class="text-sm text-gray-500">{{ $related->binome->etudiant1->annee ?? date('Y') }}</span>
                                    </div>

                                    <div class="mb-4 flex items-center">
                                        <div
                                            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gray-200 text-gray-500">
                                            <i class="fas fa-user-graduate"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-700">
                                                {{ $related->binome->etudiant1->nom ?? 'N/A' }}
                                                {{ $related->binome->etudiant1->prenoms ?? '' }}
                                                @if ($related->binome && $related->binome->etudiant2)
                                                    & {{ $related->binome->etudiant2->nom ?? '' }}
                                                    {{ $related->binome->etudiant2->prenoms ?? '' }}
                                                @endif
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $related->binome->etudiant1->departement->code ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mb-4 flex flex-wrap gap-2">
                                        <span class="tag tag-primary">
                                            <i class="fas fa-graduation-cap mr-1"></i>
                                            {{ $related->binome->etudiant1->classe->cycle->nom ?? 'N/A' }}
                                        </span>
                                    </div>

                                    <div class="mb-4">
                                        <p class="mb-2 text-sm text-gray-600">
                                            <strong>Résumé :</strong> {{ Str::limit($related->resume, 100) }}
                                        </p>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex justify-between items-center">
                                        <a href="{{ route("bibliothèque-details-memoire", encryptid($memoire->id)) }}"
                                            class="text-sm font-medium   hover:text-white rounded-full py-1 px-3 flex items-center details">
                                            <i class="fas fa-eye mr-2"></i> Voir détails
                                        </a>

                                        @if($memoire->fichier)
                                            <a href="{{ route('memoires.download', encryptid($memoire->fichier_id)) }}"
                                                class="px-3 py-1 bg-green-100 hover:bg-green-700 hover:text-white text-green-700 text-sm rounded-lg transition duration-200 flex items-center">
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
                </div>
            @endif
        </div>
    </div>
@endsection