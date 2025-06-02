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
        background-color: rgb(236, 205, 219);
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
    }
    .search-input input {
        padding-left: 2.5rem;
        width: 100%;
        height: 2.5rem;
    }
    .btn-primary {
        background-color: #1a365d;
        color: white;
        transition: background-color 0.2s;
        height: 2.5rem;
        padding: 0 1.5rem;
        margin-left: 1rem;
        border-radius: 0.5rem;
        font-weight: 500;
    }
    .btn-primary:hover {
        background-color: #2c5282;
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
        background-color: rgb(236, 205, 219);
        color: rgb(175, 47, 47);
    }
    .status-circle.resolved {
        background-color: #D1FAE5;
        color: #065F46;
    }
    /* Carte étudiant */
    .student-card {
        background-color: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #1a365d;
    }
    .student-info {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }
    .student-info-item {
        margin-bottom: 0.5rem;
    }
    .student-info-label {
        font-size: 0.875rem;
        color: #4a5568;
        font-weight: 500;
    }
    .student-info-value {
        font-weight: 600;
        color: #1a365d;
    }
    /* Filter buttons */
    .filter-buttons {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }
    .filter-button {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .filter-button:hover {
        opacity: 0.9;
    }
    .filter-button.active {
        color: white;
    }
    .filter-button.total {
        background-color: #ebf4ff;
        border-color: #1a365d;
        color: #1a365d;
    }
    .filter-button.total.active {
        background-color: #1a365d;
    }
    .filter-button.resolved {
        background-color: #D1FAE5;
        border-color: #065F46;
        color: #065F46;
    }
    .filter-button.resolved.active {
        background-color: #065F46;
    }
    .filter-button.processing {
        background-color: rgb(236, 205, 219);
        border-color: rgb(175, 47, 47);
        color: rgb(175, 47, 47);
    }
    .filter-button.processing.active {
        background-color: rgb(175, 47, 47);
    }
    /* Mobile styles */
    @media (max-width: 768px) {
        .search-input-group {
            flex-direction: column;
            gap: 0.5rem;
        }
        #searchButton {
            width: 100%;
            margin-left: 0;
            margin-top: 0.5rem;
        }
        .search-input i.fa-search {
            display: none;
        }
        .search-input input {
            padding-right: 3rem;
        }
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
                            placeholder="Numéro matricule"
                        >
                    </div>
                    <button id="searchButton" class="btn-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i> Rechercher
                    </button>
                </div>
                <p class="search-hint text-sm text-gray-500 mt-2 flex items-center">
                    <i class="fas fa-info-circle mr-1"></i> Entrez votre numéro de matricule pour voir l'état de vos réclamations
                </p>
                <div id="loading" class="loading hidden">Recherche en cours...</div>
            </div>
        </section>

        <!-- Section informations étudiant (cachée par défaut) -->
        <section id="studentInfoSection" class="hidden">
            <div class="student-card">
                <h3 class="text-xl font-bold text-bleu mb-4">Informations de l'étudiant</h3>
                <div class="student-info">
                    <div class="student-info-item">
                        <div class="student-info-label">Nom</div>
                        <div class="student-info-value">DIALLO</div>
                    </div>
                    <div class="student-info-item">
                        <div class="student-info-label">Prénom</div>
                        <div class="student-info-value">Mamadou</div>
                    </div>
                    <div class="student-info-item">
                        <div class="student-info-label">Filière</div>
                        <div class="student-info-value">Informatique</div>
                    </div>
                    <div class="student-info-item">
                        <div class="student-info-label">Année</div>
                        <div class="student-info-value">2ème année</div>
                    </div>
                    <div class="student-info-item">
                        <div class="student-info-label">Groupe</div>
                        <div class="student-info-value">Groupe A</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Résultats (cachés par défaut) -->
        <section id="resultsSection" class="results-section hidden">
            <!-- Statistiques -->
            <div class="stats-cards grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="stat-card" style="border-color: #1a365d; background-color: #ebf4ff;">
                    <h4>Total</h4>
                    <p class="text-2xl font-bold text-gray-800">3</p>
                </div>
                <div class="stat-card" style="border-color: rgb(175, 47, 47); background-color: rgb(236, 205, 219);">
                    <h4>En traitement</h4>
                    <p class="text-2xl font-bold" style="color: rgb(175, 47, 47);">1</p>
                </div>
                <div class="stat-card" style="border-color: #065F46; background-color: #D1FAE5;">
                    <h4>Résolues</h4>
                    <p class="text-2xl font-bold text-green-800">2</p>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="filter-buttons">
                <button class="filter-button total active" data-filter="all">Total</button>
                <button class="filter-button resolved" data-filter="resolved">Résolues</button>
                <button class="filter-button processing" data-filter="processing">En traitement</button>
            </div>

            <!-- Liste des réclamations -->
            <div class="reclamations-list space-y-4">
                <!-- Réclamation 1 -->
                <div class="reclamation-card p-5" data-status="resolved">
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
                <div class="reclamation-card p-5" data-status="processing">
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
                    <div class="details-section mt-4 pt-4 border-t border-gray-200 hidden">
                        <h4 class="text-md font-medium mb-2">Détails complets :</h4>
                        <p>Je n'ai pas de note pour l'examen du 10 octobre alors que j'y ai participé. Merci de vérifier.</p>
                    </div>
                </div>

                <!-- Réclamation 3 -->
                <div class="reclamation-card p-5" data-status="resolved">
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
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion de la recherche
        function handleSearch() {
            const matricule = document.getElementById('matriculeInput').value;
            const loading = document.getElementById('loading');
            const resultsSection = document.getElementById('resultsSection');
            const studentInfoSection = document.getElementById('studentInfoSection');

            if (matricule) {
                loading.classList.remove('hidden');
                resultsSection.classList.add('hidden');
                studentInfoSection.classList.add('hidden');
                
                // Simulation de chargement
                setTimeout(() => {
                    loading.classList.add('hidden');
                    studentInfoSection.classList.remove('hidden');
                    resultsSection.classList.remove('hidden');
                    filterReclamations('all'); // Show all reclamations by default
                }, 1500);
            }
        }

        // Bouton de recherche principal
        document.getElementById('searchButton').addEventListener('click', handleSearch);

        // Gestion de l'appui sur Entrée dans le champ de recherche
        document.getElementById('matriculeInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                handleSearch();
            }
        });

        // Boutons de détails des réclamations
        document.querySelectorAll('.btn-details').forEach(button => {
            button.addEventListener('click', function() {
                const detailsSection = this.closest('.reclamation-card').querySelector('.details-section');
                detailsSection.classList.toggle('hidden');
                
                // Changement d'icône
                const icon = this.querySelector('i');
                if (detailsSection.classList.contains('hidden')) {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                } else {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                }
            });
        });

        // Gestion des filtres
        function filterReclamations(status) {
            const reclamationCards = document.querySelectorAll('.reclamation-card');
            const filterButtons = document.querySelectorAll('.filter-button');

            // Update active button
            filterButtons.forEach(button => {
                button.classList.remove('active');
                if (button.getAttribute('data-filter') === status) {
                    button.classList.add('active');
                }
            });

            // Filter reclamation cards
            reclamationCards.forEach(card => {
                if (status === 'all') {
                    card.style.display = 'block';
                } else {
                    card.style.display = card.getAttribute('data-status') === status ? 'block' : 'none';
                }
            });
        }

        // Boutons de filtre
        document.querySelectorAll('.filter-button').forEach(button => {
            button.addEventListener('click', function() {
                const status = this.getAttribute('data-filter');
                filterReclamations(status);
            });
        });
    });
</script>
@endsection