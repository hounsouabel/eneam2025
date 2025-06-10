@extends('frontend.front-layout')
@extends('frontend.components.top-page')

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
    
    .bg-primary { background-color: var(--primary); }
    .bg-primary-dark { background-color: var(--primary-dark); }
    .bg-accent { background-color: var(--accent); }
    
    .text-primary { color: var(--primary); }
    .text-primary-dark { color: var(--primary-dark); }
    .text-accent { color: var(--accent); }
    
    .border-primary { border-color: var(--primary); }
    .border-accent { border-color: var(--accent); }

    .hover\:bg-primary:hover { background-color: var(--primary-dark); }
    .focus\:ring-primary:focus { --tw-ring-color: var(--primary); }
    
    .tag {
        @apply inline-flex items-center px-3 py-1 rounded-full text-sm font-medium;
    }
    
    .tag-primary {
        @apply bg-blue-100 text-blue-800;
    }
    
    .tag-accent {
        @apply bg-yellow-100 text-yellow-800;
    }
</style>
@endsection

@section('top-title')
    Détails 
@endsection

@section('top-image')
    <style>
        .haut {
            background-image: url("{{ asset('images/bibliothèque/thesis.jpg') }}");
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Memoire Header -->
                <div class="p-6 md:p-8 border-b border-gray-200">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div class="mb-4 md:mb-0">
                            <h2 class="text-2xl font-bold text-gray-800">{{ $memoire->theme }}</h2>
                            <div class="flex items-center mt-2">
                                <span class="text-sm text-gray-600 mr-4">
                                    <i class="fas fa-calendar-alt mr-1"></i> {{ $memoire->binome->etudiant1->annee ?? date('Y') }}
                                </span>
                                <span class="text-sm text-gray-600">
                                    <i class="fas fa-download mr-1"></i> {{ $memoire->fichier->nombre_telechargements ?? 0 }} téléchargements
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            @if($memoire->fichier)
                                <a href="{{ asset('storage/' . $memoire->fichier->fil_chemin) }}" 
                                   target="_blank"
                                   class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition duration-200 flex items-center justify-center">
                                    <i class="fas fa-download mr-2"></i> Télécharger le PDF
                                </a>
                            @endif
                            <a href="{{ route('memoires.index') }}" 
                               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200 flex items-center justify-center">
                                <i class="fas fa-arrow-left mr-2"></i> Retour
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Memoire Content -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-0">
                    <!-- Left Sidebar - Metadata -->
                    <div class="lg:col-span-1 p-6 bg-gray-50">
                        <div class="space-y-6">
                            <!-- Authors Section -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-user-graduate mr-2 text-primary"></i>
                                    Auteurs
                                </h3>
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-700">
                                                {{ $memoire->binome->etudiant1->nom }} {{ $memoire->binome->etudiant1->prenom }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $memoire->binome->etudiant1->matricule ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    @if($memoire->binome->etudiant2)
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-700">
                                                {{ $memoire->binome->etudiant2->nom }} {{ $memoire->binome->etudiant2->prenom }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $memoire->binome->etudiant2->matricule ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Supervisor Section -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-chalkboard-teacher mr-2 text-primary"></i>
                                    Encadreur
                                </h3>
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-user-tie text-gray-500"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->maitre_memoire_attribue->nom ?? 'N/A' }} 
                                            {{ $memoire->binome->maitre_memoire_attribue->prenom ?? '' }}
                                        </p>
                                        <p class="text-xs text-gray-500">Maître de mémoire</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Details Section -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-info-circle mr-2 text-primary"></i>
                                    Détails
                                </h3>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Filière:</span>
                                        <span class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->etudiant1->departement->nom ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Cycle:</span>
                                        <span class="text-sm font-medium text-gray-700">
                                            {{ $memoire->binome->etudiant1->classe->cycle->nom ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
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
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Keywords Section -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-tags mr-2 text-primary"></i>
                                    Mots-clés
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(explode(',', $memoire->mots_cles) as $keyword)
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">
                                            {{ trim($keyword) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Main Content - Abstract -->
                    <div class="lg:col-span-2 p-6 md:p-8">
                        <div class="prose max-w-none">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Résumé</h3>
                            <div class="text-gray-700 leading-relaxed">
                                {!! nl2br(e($memoire->resume)) !!}
                            </div>
                            
                            @if($memoire->conclusion)
                            <h3 class="text-xl font-semibold text-gray-800 mt-8 mb-4">Conclusion</h3>
                            <div class="text-gray-700 leading-relaxed">
                                {!! nl2br(e($memoire->conclusion)) !!}
                            </div>
                            @endif
                            
                            @if($memoire->recommandations)
                            <h3 class="text-xl font-semibold text-gray-800 mt-8 mb-4">Recommandations</h3>
                            <div class="text-gray-700 leading-relaxed">
                                {!! nl2br(e($memoire->recommandations)) !!}
                            </div>
                            @endif
                        </div>
                        
                        <!-- PDF Preview (if available) -->
                        @if($memoire->fichier)
                        <div class="mt-10">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Aperçu du document</h3>
                            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                <iframe src="{{ asset('storage/' . $memoire->fichier->fil_chemin) }}#toolbar=0&view=fitH" 
                                        class="w-full h-96 border-0" 
                                        frameborder="0">
                                    Votre navigateur ne supporte pas les PDF. <a href="{{ asset('storage/' . $memoire->fichier->fil_chemin) }}" target="_blank">Téléchargez-le</a> à la place.
                                </iframe>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Related Memoires -->
            @if($relatedMemoires->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Mémoires similaires</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($relatedMemoires as $related)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-bold text-gray-800">{{ Str::limit($related->theme, 50) }}</h3>
                                <span class="text-sm text-gray-500">{{ $related->binome->etudiant1->annee ?? date('Y') }}</span>
                            </div>
                            
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-700">
                                        {{ $related->binome->etudiant1->nom }} {{ $related->binome->etudiant1->prenom }}
                                        @if($related->binome->etudiant2)
                                            & {{ $related->binome->etudiant2->nom }} {{ $related->binome->etudiant2->prenom }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $related->binome->etudiant1->departement->code ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="tag tag-primary">
                                    <i class="fas fa-graduation-cap mr-1"></i>
                                    {{ $related->binome->etudiant1->classe->cycle->nom ?? 'N/A' }}
                                </span>
                            </div>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-2">
                                    <strong>Résumé :</strong> {{ Str::limit($related->resume, 100) }}
                                </p>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <a href="{{ route('memoires.show', $related->id) }}" class="text-sm font-medium text-primary hover:text-primary-dark flex items-center">
                                    <i class="fas fa-eye mr-1"></i> Voir détails
                                </a>
                                
                                @if($related->fichier)
                                    <a href="{{ asset('storage/' . $related->fichier->fil_chemin) }}" 
                                       target="_blank"
                                       class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-lg hover:bg-green-200 transition duration-200 flex items-center">
                                        <i class="fas fa-download mr-1"></i> PDF
                                    </a>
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