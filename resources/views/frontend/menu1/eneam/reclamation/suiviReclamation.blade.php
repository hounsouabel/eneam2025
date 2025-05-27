@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   Suivi des Réclamations
@endsection

@section('top-image')
<style>
    .haut {
        background-image: url('{{ asset('images/img_bolore2.jpg') }}');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
    /* Styles spécifiques à la page de suivi */
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .status-processing {
        background-color:rgb(236, 205, 219);
        color: rgb(175, 47, 47);
    }
    .status-resolved {
        background-color: #D1FAE5;
        color: #065F46;
    }
    .stat-card {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        text-align: center;
    }
    .stat-card h4 {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }
    .reclamation-card {
        transition: all 0.2s ease;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        background-color: white;
        margin-bottom: 1rem;
    }
    .reclamation-card:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .timeline {
        position: relative;
        padding-left: 1.5rem;
    }
    .timeline-event {
        position: relative;
        padding-bottom: 1rem;
        padding-left: 1.5rem;
        border-left: 2px solid #e5e7eb;
    }
    .timeline-dot {
        width: 0.75rem;
        height: 0.75rem;
        border-radius: 9999px;
        position: absolute;
        left: -0.375rem;
        top: 0.25rem;
    }
    .search-input {
        position: relative;
        flex: 1;
    }
    .search-input i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        display: none; /* Caché par défaut sur desktop */
    }
    .search-input input {
        padding-left: 2.5rem;
        width: 100%;
        height: 2.5rem;
    }
    .btn-primary {
        background-color: #3b82f6;
        color: white;
        transition: background-color 0.2s;
        height: 2.5rem;
        padding: 0 1.5rem;
        margin-left: 1rem;
    }
    .btn-primary:hover {
        background-color: #2563eb;
    }
    .btn-outline {
        border: 1px solid #e5e7eb;
        transition: background-color 0.2s;
    }
    .btn-outline:hover {
        background-color: #f3f4f6;
    }
    .active-filter {
        background-color: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }
    .loading {
        text-align: center;
        font-size: 1.5rem;
        color: #6b7280;
        margin-top: 2rem;
    }
    /* Responsivité */
    @media (max-width: 768px) {
        .search-input-group {
            flex-direction: column;
            gap: 0;
        }
        #searchButton {
            display: none; /* Masquer le bouton sur mobile */
        }
        .search-input i {
            display: block; /* Afficher l'icône sur mobile */
            right: 1rem; /* Position au bord droit */
            left: auto;
            cursor: pointer;
            background-color: #3b82f6;
            color: white;
            padding: 0.5rem;
            border-radius: 0 0.25rem 0.25rem 0;
        }
        .search-input i:hover {
            background-color: #2563eb;
        }
        .search-input input {
            padding-right: 2.5rem; /* Ajuster pour l'icône à droite */
        }
    }
    /* Styles pour les statuts dans les cartes */
    .status-circle {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        margin-left: 1rem;
    }
    .status-circle.processing {
        background-color: #DBEAFE;
        color: #1E40AF;
    }
    .status-circle.resolved {
        background-color: #D1FAE5;
        color: #065F46;
    }
</style>
@endsection

@section('title')
  Suivi des Réclamations
@endsection

@section('content')
<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8">
        <div class="my-5">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Suivi de vos réclamations</h3>
            <div class="w-20 h-2 md:h-4 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"></div>
            <p class="text-gray-600 mt-2">Vérifiez l'état de vos demandes en temps réel</p>
        </div>

        <!-- Section de recherche -->
        <section class="search-section mb-8">
            <div class="search-card bg-gray-50 p-6 rounded-lg">
                <div class="search-input-group flex flex-col md:flex-row gap-3">
                    <div class="search-input relative">
                        <i class="fas fa-id-card"></i>
                        <input 
                            type="text" 
                            id="matriculeInput"
                            class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-bleu focus:border-bleu" 
                            placeholder="Votre numéro de matricule"
                        >
                        <i id="mobileSearchIcon" class="fas fa-search"></i>
                    </div>
                    <button id="searchButton" class="btn-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
                <p class="search-hint text-sm text-gray-500 mt-2 flex items-center">
                    <i class="fas fa-info-circle mr-1"></i> Entrez votre numéro de matricule pour voir l'état de vos réclamations
                </p>
                <div id="loading" class="loading hidden">Recherche en cours...</div>
            </div>
        </section>

        <!-- Résultats (cachés par défaut) -->
        <section id="resultsSection" class="results-section hidden">
            <!-- Statistiques -->
            <div class="stats-cards grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="stat-card" style="border-color: #3B82F6; background-color: #DBEAFE;">
                    <h4>Total</h4>
                    <p class="text-2xl font-bold text-gray-800">3</p>
                </div>
                <div class="stat-card" style="border-color: rgb(175, 47, 47); background-color: rgb(236, 205, 219);">
                    <h4>En traitement</h4>
                    <p class="text-2xl font-bold text-blue-800">1</p>
                </div>
                <div class="stat-card" style="border-color: #065F46; background-color: #D1FAE5;">
                    <h4>Résolues</h4>
                    <p class="text-2xl font-bold text-green-800">2</p>
                </div>
            </div>

            <!-- Liste des réclamations -->
            <div class="reclamations-list space-y-4">
                <!-- Réclamation 1 -->
                <div class="reclamation-card p-5">
                    <div class="card-header flex flex-col md:flex-row md:items-center md:justify-between mb-3">
                        <div class="reclamation-id flex items-center">
                            <h3 class="text-lg font-medium text-gray-900 mr-3">Réclamation #REC-2023-00158</h3>
                            <span class="status-circle resolved">Résolue</span>
                        </div>
                        <span class="date text-sm text-gray-500 mt-1 md:mt-0">15 octobre 2023</span>
                    </div>

                    <div class="card-body">
                        <div class="info-row grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="text-sm text-gray-500">Type :</label>
                                <p>Erreur de note</p>
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">Matière :</label>
                                <p>Mathématiques Générales</p>
                            </div>
                        </div>
                        <div class="info-row mb-4">
                            <label class="text-sm text-gray-500">Description :</label>
                            <p class="description text-justify">La note affichée dans mon relevé ne correspond pas à celle annoncée par le professeur. J'ai reçu 12/20 mais le système affiche 10/20.</p>
                        </div>
                    </div>

                    <div class="card-footer flex flex-wrap gap-3">
                        <button class="btn-details bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm flex items-center">
                            <i class="fas fa-chevron-down mr-2"></i> Voir les détails
                        </button>
                        <button class="btn-attachments bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm flex items-center">
                            <i class="fas fa-paperclip mr-2"></i> Pièces jointes (1)
                        </button>
                    </div>

                    <!-- Détails supplémentaires (cachés par défaut) -->
                    <div class="details-section mt-4 pt-4 border-t border-gray-200 hidden">
                        <h4 class="text-md font-medium mb-2">Détails complets :</h4>
                        <p>La note affichée dans mon relevé ne correspond pas à celle annoncée par le professeur. J'ai reçu 12/20 mais le système affiche 10/20.</p>

                        <div class="response-section mt-4">
                            <h4 class="text-md font-medium mb-2">Décision du jury :</h4>
                            <div class="response-content bg-gray-50 p-3 rounded-lg">
                                Votre réclamation a été traitée. Après vérification, une erreur de saisie a été identifiée. Votre note a été corrigée à 12/20.
                            </div>
                            <div class="response-date text-sm text-gray-500 mt-1">Répondu le 18 octobre 2023</div>
                        </div>

                        <div class="attachments-section mt-4">
                            <h4 class="text-md font-medium mb-2">Pièces jointes :</h4>
                            <ul class="space-y-2">
                                <li>
                                    <a href="#" class="text-bleu hover:underline flex items-center">
                                        <i class="fas fa-file-pdf mr-2 text-gray-500"></i>
                                        quitance.pdf (239 KB)
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Réclamation 2 -->
                <div class="reclamation-card p-5">
                    <div class="card-header flex flex-col md:flex-row md:items-center md:justify-between mb-3">
                        <div class="reclamation-id flex items-center">
                            <h3 class="text-lg font-medium text-gray-900 mr-3">Réclamation #REC-2023-00159</h3>
                            <span class="status-circle processing">En traitement</span>
                        </div>
                        <span class="date text-sm text-gray-500 mt-1 md:mt-0">2 novembre 2023</span>
                    </div>

                    <div class="card-body">
                        <div class="info-row grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="text-sm text-gray-500">Type :</label>
                                <p>L'effort fourni ne reflète pas la note obtenue</p>
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">Matière :</label>
                                <p>Algorithmique</p>
                            </div>
                        </div>
                        <div class="info-row mb-4">
                            <label class="text-sm text-gray-500">Description :</label>
                            <p class="description text-justify">J'ai travaillé plus que ça. Merci de recorriger.</p>
                        </div>
                    </div>

                    <div class="card-footer flex flex-wrap gap-3">
                        <button class="btn-details bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm flex items-center">
                            <i class="fas fa-chevron-down mr-2"></i> Voir les détails
                        </button>
                    </div>

                    <!-- Détails supplémentaires (cachés par défaut) -->
                    <div class="details-section mt-4 pt-4 border-t border-gray-200 hidden">
                        <h4 class="text-md font-medium mb-2">Détails complets :</h4>
                        <p>Je n'ai pas de note pour l'examen du 10 octobre alors que j'y ai participé. Merci de vérifier.</p>
                    </div>
                </div>

                <!-- Nouvelle Réclamation 3 -->
                <div class="reclamation-card p-5">
                    <div class="card-header flex flex-col md:flex-row md:items-center md:justify-between mb-3">
                        <div class="reclamation-id flex items-center">
                            <h3 class="text-lg font-medium text-gray-900 mr-3">Réclamation #REC-2023-00160</h3>
                            <span class="status-circle resolved">Résolue</span>
                        </div>
                        <span class="date text-sm text-gray-500 mt-1 md:mt-0">20 mai 2025</span>
                    </div>

                    <div class="card-body">
                        <div class="info-row grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="text-sm text-gray-500">Type :</label>
                                <p>Erreur de note, Ma note de TP n'a pas été prise en compte</p>
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">Matière :</label>
                                <p>Chimie Organique</p>
                            </div>
                        </div>
                        <div class="info-row mb-4">
                            <label class="text-sm text-gray-500">Description :</label>
                            <p class="description text-justify">Ma note est incorrecte et mon statut d'étudiant n'est pas mis à jour. J'ai reçu 15/20 mais le système affiche 10/20.</p>
                        </div>
                    </div>

                    <div class="card-footer flex flex-wrap gap-3">
                        <button class="btn-details bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm flex items-center">
                            <i class="fas fa-chevron-down mr-2"></i> Voir les détails
                        </button>
                    </div>

                    <!-- Détails supplémentaires (cachés par défaut) -->
                    <div class="details-section mt-4 pt-4 border-t border-gray-200 hidden">
                        <h4 class="text-md font-medium mb-2">Détails complets :</h4>
                        <p>Ma note est incorrecte et mon statut d'étudiant n'est pas mis à jour. J'ai reçu 15/20 mais le système affiche 10/20.</p>

                        <div class="response-section mt-4">
                            <h4 class="text-md font-medium mb-2">Décision du jury :</h4>
                            <div class="response-content bg-gray-50 p-3 rounded-lg">
                                Après examen, votre réclamation a été rejetée. Aucune erreur n'a été trouvée dans le système, et votre statut est conforme aux registres officiels.
                            </div>
                            <div class="response-date text-sm text-gray-500 mt-1">Répondu le 25 mai 2025</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
    document.getElementById('searchButton').addEventListener('click', function() {
        const matricule = document.getElementById('matriculeInput').value;
        const loading = document.getElementById('loading');
        const resultsSection = document.getElementById('resultsSection');

        if (matricule) {
            loading.classList.remove('hidden');
            resultsSection.classList.add('hidden');
            setTimeout(() => {
                loading.classList.add('hidden');
                resultsSection.classList.remove('hidden');
            }, 2000); // Simulation de chargement de 2 secondes
        }
    });

    document.getElementById('mobileSearchIcon').addEventListener('click', function() {
        const matricule = document.getElementById('matriculeInput').value;
        const loading = document.getElementById('loading');
        const resultsSection = document.getElementById('resultsSection');

        if (matricule) {
            loading.classList.remove('hidden');
            resultsSection.classList.add('hidden');
            setTimeout(() => {
                loading.classList.add('hidden');
                resultsSection.classList.remove('hidden');
            }, 2000); // Simulation de chargement de 2 secondes
        }
    });

    document.querySelectorAll('.btn-details').forEach(button => {
        button.addEventListener('click', function() {
            const detailsSection = this.closest('.reclamation-card').querySelector('.details-section');
            detailsSection.classList.toggle('hidden');
        });
    });
</script>
@endsection