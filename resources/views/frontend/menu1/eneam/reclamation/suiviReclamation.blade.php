@extends('frontend.front-layout')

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
            <p id="scanQrInfo" class="text-gray-600 mt-2">
                Scannez le QR code de votre réclamation pour accéder à votre espace personnel
            </p>
        </div>
        <!-- Bloc infos étudiant (caché par défaut, affiché JS) -->
    <div id="studentInfoInline" class="hidden">
        <div class="haut border-b border-gray-200 bg-white shadow-sm p-0">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 mb-0.5">Connecté en tant que</p>
                        <p class="font-semibold text-gray-900 text-sm sm:text-base truncate" id="student-nom-inline">
                            <!-- Nom et prénom JS -->
                        </p>
                        <p class="text-xs sm:text-sm text-indigo-600 font-medium" id="student-classe-inline">
                            <!-- Classe JS -->
                        </p>
                    </div>
                </div>
                <button id="logoutBtnInline" class="flex-shrink-0 ml-4 text-sm text-red-600 hover:text-red-800 flex items-center">
                    <svg class="w-4 h-4 sm:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    <span class="hidden sm:inline">Se déconnecter</span>
                </button>
            </div>
        </div>
    </div>

        <!-- Section de scan QR code -->
        <section class="search-section mb-8">
            <div class="search-card bg-gray-50 p-6 rounded-lg">
                <div class="text-center mb-6">
                    <div class="mb-4">
                        <i class="fas fa-qrcode text-6xl text-bleu mb-4"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-bleu mb-2">Scannez votre QR Code</h3>
                    <p class="text-gray-600 mb-4">
                        Utilisez l'appareil photo de votre téléphone pour scanner le QR code présent sur votre formulaire de réclamation
                    </p>
                </div>

                <!-- Option manuelle si le QR code ne fonctionne pas -->
                <div class="border-t pt-6">
                    <div class="text-center mb-4">
                        <p class="text-sm text-gray-500">Vous ne pouvez pas scanner le QR code ?</p>
                        <button id="showManualEntry" class="text-bleu underline text-sm hover:text-blue-800">
                            Saisir manuellement le code de réclamation
                        </button>
                    </div>
                    
                    <div id="manualEntry" class="hidden">
                        <div class="search-input-group flex flex-col md:flex-row gap-3">
                            <div class="search-input relative">
                                <i class="fas fa-key"></i>
                                <input 
                                    type="text" 
                                    id="reclamationTokenInput"
                                    class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-bleu focus:border-bleu" 
                                    placeholder="Code de réclamation (ex: REC_1704067200_ABC123)"
                                >
                            </div>
                            <button id="searchButton" class="btn-primary rounded-lg flex items-center justify-center">
                                <i class="fas fa-search mr-2"></i> Accéder
                            </button>
                        </div>
                        <p class="search-hint text-sm text-gray-500 mt-2 flex items-center">
                            <i class="fas fa-info-circle mr-1"></i> Le code se trouve dans l'URL du QR code (commence par REC_)
                        </p>
                    </div>
                </div>
                
                <div id="loading" class="loading hidden">
                    <div class="flex items-center justify-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-bleu mr-3"></div>
                        <span>Chargement en cours...</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Résultats (cachés par défaut) -->
        <section id="resultsSection" class="results-section hidden">
            <!-- Statistiques -->
            <div class="stats-cards grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="stat-card total">
                    <h4>Total</h4>
                    <p style="color: #1a365d;" id="stat-total">0</p>
                </div>
                <div class="stat-card processing">
                    <h4>En traitement</h4>
                    <p style="color: rgb(175, 47, 47);" id="stat-processing">0</p>
                </div>
                <div class="stat-card resolved">
                    <h4>Résolues</h4>
                    <p style="color: #065F46;" id="stat-resolved">0</p>
                </div>
            </div>

            <!-- Liste des réclamations -->
            <div class="reclamations-list space-y-4" id="reclamationsList">
                <!-- Les réclamations seront ajoutées dynamiquement -->
            </div>

            <!-- Message si aucune réclamation -->
            <div id="noReclamations" class="text-center py-8 hidden">
                <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-600 mb-2">Aucune réclamation trouvée</h3>
                <p class="text-gray-500">Vous n'avez pas encore soumis de réclamation.</p>
            </div>
        </section>

        <!-- Section d'erreur -->
        <section id="errorSection" class="error-section hidden">
            <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
                <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-red-800 mb-2">Erreur</h3>
                <p class="text-red-600 mb-4" id="error-message"></p>
                <button onclick="window.location.reload()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    Réessayer
                </button>
            </div>
        </section>
    </div>
</div>

<!-- Modal d'aide pour le QR code -->
<div id="qrHelpModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg max-w-md mx-4">
        <div class="text-center">
            <i class="fas fa-mobile-alt text-4xl text-bleu mb-4"></i>
            <h3 class="text-xl font-semibold mb-4">Comment scanner le QR code ?</h3>
            <div class="text-left space-y-3">
                <div class="flex items-start">
                    <span class="bg-bleu text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 mt-0.5">1</span>
                    <p class="text-sm">Ouvrez l'appareil photo de votre téléphone</p>
                </div>
                <div class="flex items-start">
                    <span class="bg-bleu text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 mt-0.5">2</span>
                    <p class="text-sm">Pointez vers le QR code sur votre formulaire</p>
                </div>
                <div class="flex items-start">
                    <span class="bg-bleu text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 mt-0.5">3</span>
                    <p class="text-sm">Appuyez sur le lien qui apparaît</p>
                </div>
            </div>
            <button onclick="closeQrHelpModal()" class="mt-6 bg-bleu text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Compris
            </button>
        </div>
    </div>
</div>

<style>
    /* Tous les styles existants */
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
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .stat-card.total {
        background: #e0f2fe;
        border-color: #1a365d;
    }
    .stat-card.processing {
        background: #fee2e2;
        border-color: rgb(175, 47, 47);
    }
    .stat-card.resolved {
        background: #ecfdf5;
        border-color: #065F46;
    }
    .stat-card h4 {
        font-size: 0.875rem;
        color: #4b5563;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
    }
    .stat-card p {
        font-size: 1.75rem;
        font-weight: 700;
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
    .loading {
        text-align: center;
        font-size: 1.2rem;
        color: #6b7280;
        margin-top: 2rem;
    }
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
        color: white !important;
    }
    .filter-button.total {
        background-color: #ebf4ff;
        border-color: #1a365d;
        color: #1a365d;
    }
    .filter-button.total.active {
        background-color: #1a365d;
        color: white;
    }
    .filter-button.resolved {
        background-color: #D1FAE5;
        border-color: #065F46;
        color: #065F46;
    }
    .filter-button.resolved.active {
        background-color: #065F46;
        color: white;
    }
    .filter-button.processing {
        background-color: rgb(236, 205, 219);
        border-color: rgb(175, 47, 47);
        color: rgb(175, 47, 47);
    }
    .filter-button.processing.active {
        background-color: rgb(175, 47, 47);
        color: white;
    }
    
    .help-button {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background-color: #1a365d;
        color: white;
        border-radius: 50%;
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        cursor: pointer;
        z-index: 40;
    }
    
    .help-button:hover {
        background-color: #2c5282;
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
        .stats-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentReclamations = [];
    let currentFilter = 'all';

    // Gestion de l'affichage de la saisie manuelle
    const showManualEntryBtn = document.getElementById('showManualEntry');
    if (showManualEntryBtn) {
        showManualEntryBtn.addEventListener('click', function() {
            const manualEntry = document.getElementById('manualEntry');
            if (manualEntry) {
                manualEntry.classList.toggle('hidden');
                if (!manualEntry.classList.contains('hidden')) {
                    const reclamationTokenInput = document.getElementById('reclamationTokenInput');
                    if (reclamationTokenInput) reclamationTokenInput.focus();
                }
            }
        });
    }

    // Vérifier s'il y a un token QR dans l'URL ou passé par le contrôleur
    const urlParams = new URLSearchParams(window.location.search);
    const qrToken = urlParams.get('token') || '{{ $qr_token ?? '' }}';
    const reclamationId = urlParams.get('id') || '{{ $reclamationId ?? '' }}';
    const autoLoad = '{{ $auto_load ?? false }}';

    // Extraire le token depuis l'URL si c'est un chemin QR
    const pathParts = window.location.pathname.split('/');
    const lastPart = pathParts[pathParts.length - 1];

    // Chargement automatique si token présent
    if (qrToken && qrToken.startsWith('REC_')) {
        loadReclamationByToken(qrToken);
    } else if (lastPart && lastPart.startsWith('REC_')) {
        loadReclamationByToken(lastPart);
    } else if (reclamationId && !isNaN(reclamationId)) {
        loadReclamationById(reclamationId);
    } else if (autoLoad === 'true') {
        showError('QR code manquant ou invalide. Veuillez scanner à nouveau le QR code.');
    }

    // Fonction pour charger par token QR
    function loadReclamationByToken(token) {
        console.log('Loading reclamation with token:', token);
        showLoading();

        fetch(`/api/gestionreclamation/reclamation/qr/${token}`)
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                console.log('API Response:', data);
                hideLoading();
                handleReclamationData(data);
            })
            .catch(error => {
                hideLoading();
                console.error('Erreur:', error);
                showError('QR code invalide ou réclamation introuvable. Vérifiez le code et réessayez.');
            });
    }

    // Fonction pour charger par ID (fallback)
    function loadReclamationById(id) {
        console.log('Loading reclamation with ID:', id);
        showLoading();

        fetch(`/api/gestionreclamation/reclamation/suivi/${id}`)
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                console.log('API Response:', data);
                hideLoading();
                handleReclamationData(data);
            })
            .catch(error => {
                hideLoading();
                console.error('Erreur:', error);
                showError('Erreur lors du chargement des données. Vérifiez votre connexion internet.');
            });
    }

    // Fonction commune pour traiter les données
    function handleReclamationData(data) {
        console.log('Handling data:', data);

        if (data.success) {
            // Masquer la section de recherche
            const searchSection = document.querySelector('.search-section');
            if (searchSection) searchSection.style.display = 'none';

            // Masquer le texte d'information QR
            const scanQrInfo = document.getElementById('scanQrInfo');
            if (scanQrInfo) scanQrInfo.style.display = 'none';

            // Stocker les données
            currentReclamations = data.reclamations || [];

            // Afficher les infos étudiant
            displayStudentInfo(data.formulaire);

            // Afficher les statistiques
            displayStats(data.stats);

            // Afficher les réclamations
            displayReclamations(currentReclamations);

            // Afficher les sections
            const studentInfoInline = document.getElementById('studentInfoInline');
            if (studentInfoInline) studentInfoInline.classList.remove('hidden');
            const studentNomInline = document.getElementById('student-nom-inline');
            if (studentNomInline) studentNomInline.textContent = data.formulaire.nom + ' ' + (data.formulaire.prenom || '');
            const studentClasseInline = document.getElementById('student-classe-inline');
            if (studentClasseInline) studentClasseInline.textContent = data.formulaire.classe;
            const resultsSection = document.getElementById('resultsSection');
            if (resultsSection) resultsSection.classList.remove('hidden');
        } else {
            showError(data.message || 'Réclamation introuvable. Vérifiez le QR code ou le token et réessayez.');
        }
    }

    // Fonctions utilitaires
    function showLoading() {
        const loadingDiv = document.getElementById('loading');
        if (loadingDiv) loadingDiv.classList.remove('hidden');
        const resultsSection = document.getElementById('resultsSection');
        if (resultsSection) resultsSection.classList.add('hidden');
        const studentInfoInline = document.getElementById('studentInfoInline');
        if (studentInfoInline) studentInfoInline.classList.add('hidden');
        const errorSection = document.getElementById('errorSection');
        if (errorSection) errorSection.classList.add('hidden');
    }

    function hideLoading() {
        const loadingDiv = document.getElementById('loading');
        if (loadingDiv) loadingDiv.classList.add('hidden');
    }

    function showError(message) {
        const errorMessage = document.getElementById('error-message');
        if (errorMessage) errorMessage.textContent = message;
        const errorSection = document.getElementById('errorSection');
        if (errorSection) errorSection.classList.remove('hidden');
        const resultsSection = document.getElementById('resultsSection');
        if (resultsSection) resultsSection.classList.add('hidden');
        const studentInfoInline = document.getElementById('studentInfoInline');
        if (studentInfoInline) studentInfoInline.classList.add('hidden');
    }

    // Afficher les informations de l'étudiant
    function displayStudentInfo(formulaire) {
        const studentMatricule = document.getElementById('student-matricule');
        if (studentMatricule) studentMatricule.textContent = formulaire.matricule;
        const studentNom = document.getElementById('student-nom');
        if (studentNom) studentNom.textContent = formulaire.nom;
        const studentPrenom = document.getElementById('student-prenom');
        if (studentPrenom) studentPrenom.textContent = formulaire.prenom;
        const studentClasse = document.getElementById('student-classe');
        if (studentClasse) studentClasse.textContent = formulaire.classe;
    }

    // Afficher les statistiques
    function displayStats(stats) {
        const statTotal = document.getElementById('stat-total');
        if (statTotal) statTotal.textContent = stats.total;
        const statProcessing = document.getElementById('stat-processing');
        if (statProcessing) statProcessing.textContent = stats.processing;
        const statResolved = document.getElementById('stat-resolved');
        if (statResolved) statResolved.textContent = stats.resolved;

        // Mettre à jour les compteurs des filtres
        const filterCountAll = document.getElementById('filter-count-all');
        if (filterCountAll) filterCountAll.textContent = stats.total;
        const filterCountProcessing = document.getElementById('filter-count-processing');
        if (filterCountProcessing) filterCountProcessing.textContent = stats.processing;
        const filterCountResolved = document.getElementById('filter-count-resolved');
        if (filterCountResolved) filterCountResolved.textContent = stats.resolved;
    }

    // Afficher les réclamations
    function displayReclamations(reclamations) {
        const list = document.getElementById('reclamationsList');
        const noReclamations = document.getElementById('noReclamations');

        if (!list || !noReclamations) return;

        if (reclamations.length === 0) {
            list.innerHTML = '';
            noReclamations.classList.remove('hidden');
            return;
        }

        noReclamations.classList.add('hidden');

        const filteredReclamations = filterReclamations(reclamations, currentFilter);

        list.innerHTML = '';
        filteredReclamations.forEach((rec, index) => {
            const isResolved = rec.statut.toLowerCase().includes('traité') && rec.is_publie;
            const statusClass = isResolved ? 'resolved' : 'processing';
            const statusText = isResolved ? 'Traitée' : 'En cours';

            const noteAvant = rec.note_avant || '-';
            const noteApres = rec.note_apres || '-';
            let noteSection = '';

            if (isResolved && noteAvant !== '-') {
                let noteBg = '';
                let noteText = '';

                if (noteApres !== '-' && noteAvant !== noteApres) {
                    noteText = `Note modifiée : ${noteAvant}/20 → ${noteApres}/20`;
                    noteBg = 'bg-green-50 border-green-200';
                } else if (noteApres !== '-') {
                    noteText = `Note confirmée : ${noteApres}/20`;
                    noteBg = 'bg-blue-50 border-blue-200';
                } else {
                    noteText = `Note initiale : ${noteAvant}/20`;
                    noteBg = 'bg-gray-50 border-gray-200';
                }

                noteSection = `
                    <div class="mt-3 p-3 rounded-lg border ${noteBg}">
                        <p class="text-sm font-medium">${noteText}</p>
                    </div>
                `;
            }

            const cardHtml = `
                <div class="reclamation-card p-5" data-status="${statusClass}">
                    <div class="card-header flex flex-col md:flex-row md:items-center md:justify-between mb-3">
                        <div class="reclamation-id flex items-center">
                            <h3 class="text-lg font-medium text-gray-900 mr-3">Réclamation #${rec.id}</h3>
                            <span class="status-circle ${statusClass}">${statusText}</span>
                        </div>
                        <span class="date text-sm text-gray-500 mt-1 md:mt-0">${new Date(rec.date_demande).toLocaleDateString('fr-FR')}</span>
                    </div>
                    <div class="card-body">
                        <div class="info-row grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="text-sm text-gray-500">Type :</label>
                                <p>${rec.type_reclamation || '-'}</p>
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">Matière :</label>
                                <p>${rec.matiere || '-'}</p>
                            </div>
                        </div>
                        <div class="info-row mb-4">
                            <label class="text-sm text-gray-500">Commentaire :</label>
                            <p class="description text-justify">${rec.probleme || '-'}</p>
                        </div>
                        ${noteSection}
                        ${rec.decision_jury ? `
                            <div class="response-section mt-4">
                                <h4 class="text-md font-medium mb-2">Décision du jury :</h4>
                                <div class="response-content bg-blue-50 p-3 rounded-lg border border-blue-200">
                                    ${rec.decision_jury}
                                </div>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;

            list.innerHTML += cardHtml;
        });
    }

    // Filtrer les réclamations
    function filterReclamations(reclamations, filter) {
        switch (filter) {
            case 'processing':
                return reclamations.filter(rec => !rec.statut.toLowerCase().includes('traité') || !rec.is_publie);
            case 'resolved':
                return reclamations.filter(rec => rec.statut.toLowerCase().includes('traité') && rec.is_publie);
            default:
                return reclamations;
        }
    }

    // Gestion des filtres
    document.querySelectorAll('.filter-button').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.filter-button').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.dataset.filter;
            displayReclamations(currentReclamations);
        });
    });

    // Recherche manuelle
    const searchButton = document.getElementById('searchButton');
    if (searchButton) {
        searchButton.addEventListener('click', function() {
            const reclamationTokenInput = document.getElementById('reclamationTokenInput');
            const token = reclamationTokenInput ? reclamationTokenInput.value.trim() : '';
            if (token) {
                if (token.startsWith('REC_')) {
                    loadReclamationByToken(token);
                } else if (!isNaN(token)) {
                    loadReclamationById(token);
                } else {
                    showError('Format de code invalide. Le code doit commencer par "REC_" ou être un numéro.');
                }
            } else {
                showError('Veuillez saisir un code de réclamation valide.');
            }
        });
    }

    // Recherche par touche Entrée
    const reclamationTokenInput = document.getElementById('reclamationTokenInput');
    if (reclamationTokenInput) {
        reclamationTokenInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                if (searchButton) searchButton.click();
            }
        });
    }

    // Déconnexion
    const logoutBtnInline = document.getElementById('logoutBtnInline');
    if (logoutBtnInline) {
        logoutBtnInline.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                window.location.reload();
            }
        });
    }
});

// Fonction pour fermer le modal d'aide
function closeQrHelpModal() {
    const qrHelpModal = document.getElementById('qrHelpModal');
    if (qrHelpModal) qrHelpModal.classList.add('hidden');
}

// Afficher le modal d'aide
function showQrHelpModal() {
    const qrHelpModal = document.getElementById('qrHelpModal');
    if (qrHelpModal) qrHelpModal.classList.remove('hidden');
}
</script>

<!-- Bouton d'aide flottant -->
<div class="help-button" onclick="showQrHelpModal()">
    <i class="fas fa-question"></i>
</div>

@endsection