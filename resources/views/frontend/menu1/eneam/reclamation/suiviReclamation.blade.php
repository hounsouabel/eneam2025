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
                <i class="fas fa-barcode"></i>
                <input 
                    type="text" 
                    id="codeSuiviInput"
                    class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-bleu focus:border-bleu" 
                    placeholder="Code de suivi"
                >
            </div>
            <button id="searchButton" class="btn-primary rounded-lg flex items-center justify-center">
                <i class="fas fa-search mr-2"></i> Suivre
            </button>
        </div>
        <p class="search-hint text-sm text-gray-500 mt-2 flex items-center">
            <i class="fas fa-info-circle mr-1"></i> Entrez votre  <b>code de suivi</b>  pour voir l'état de votre réclamation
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
                        <div class="student-info-label">Matricule</div>
                        <div class="student-info-value" id="student-matricule"></div>
                    </div>
                    <div class="student-info-item">
                        <div class="student-info-label">Nom</div>
                        <div class="student-info-value" id="student-nom"></div>
                    </div>
                    <div class="student-info-item">
                        <div class="student-info-label">Prénom</div>
                        <div class="student-info-value" id="student-prenom"></div>
                    </div>
                    <div class="student-info-item">
                        <div class="student-info-label">Filière/Niveau/Groupe</div>
                        <div class="student-info-value" id="student-classe"></div>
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
                    <p style="color: #1a365d;">3</p>
                </div>
                <div class="stat-card processing">
                    <h4>En traitement</h4>
                    <p style="color: rgb(175, 47, 47);">1</p>
                </div>
                <div class="stat-card resolved">
                    <h4>Résolues</h4>
                    <p style="color: #065F46;">2</p>
                </div>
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
                            <label class="text-sm text-gray-500">Commentaire :</label>
                            <p class="description text-justify">La note affichée dans mon relevé ne correspond pas à celle annoncée par le professeur. J'ai reçu 12/20 mais le système affiche 10/20.</p>
                        </div>
                    </div>
                    <div class="card-footer flex flex-wrap gap-3">
                        <button class="btn-details bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm flex items-center">
                            <i class="fas fa-chevron-down mr-2"></i> <span class="btn-text">Voir les détails</span>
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
                            <label class="text-sm text-gray-500">Commentaire :</label>
                            <p class="description text-justify">J'ai travaillé plus que ça. Merci de recorriger.</p>
                        </div>
                    </div>
                    <div class="card-footer flex flex-wrap gap-3">
                        <button class="btn-details bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-sm flex items-center">
                            <i class="fas fa-chevron-down mr-2"></i> <span class="btn-text">Voir les détails</span>
                        </button>
                    </div>
                    <div class="details-section mt-4 pt-4 border-t border-gray-200 hidden">
                        <h4 class="text-md font-medium mb-2">Détails complets :</h4>
                        <p>J'ai travaillé plus que ça. Merci de recorriger.</p>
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
                            <label class="text-sm text-gray-500">Commentaire :</label>
                            <p class="description text-justify">Ma note est incorrecte et mon statut d'étudiant n'est pas mis à jour. J'ai reçu 15/20 mais le système affiche 10/20.</p>
                        </div>
                    </div>
                    <div class="details-section mt-4 pt-4 border-t border-gray-200 hidden">
                        <div class="response-section mt-4">
                            <h4 class="text-md font-medium mb-2">Décision du jury :</h4>
                            <div class="response-content bg-gray-50 p-3 rounded-lg">
                                Après examen, votre réclamation a été rejetée. Aucune erreur n'a été trouvée dans le système, et votre statut est conforme aux registres officiels.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<style>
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
        background: #e0f2fe; /* Bleu clair pour Total */
        border-color: #1a365d;
    }
    .stat-card.processing {
        background: #fee2e2; /* Rouge clair pour En traitement */
        border-color: rgb(175, 47, 47);
    }
    .stat-card.resolved {
        background: #ecfdf5; /* Vert clair pour Résolues */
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
        color: white !important; /* Texte blanc lorsque le bouton est actif */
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
        .stats-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function handleSearch() {
        const codeSuivi = document.getElementById('codeSuiviInput').value.trim();
        const loading = document.getElementById('loading');
        const resultsSection = document.getElementById('resultsSection');
        const studentInfoSection = document.getElementById('studentInfoSection');

        if (codeSuivi) {
            loading.classList.remove('hidden');
            resultsSection.classList.add('hidden');
            studentInfoSection.classList.add('hidden');

            // Appel AJAX pour récupérer la réclamation par code de suivi
            fetch('/api/gestionreclamation/reclamation/by-code/' + codeSuivi)
                .then(response => response.json())
                .then(data => {
    loading.classList.add('hidden');
    if (data.success) {
        // Infos étudiant
        document.getElementById('student-matricule').textContent = data.formulaire.matricule;
        document.getElementById('student-nom').textContent = data.formulaire.nom;
        document.getElementById('student-prenom').textContent = data.formulaire.prenom;
        document.getElementById('student-classe').textContent = data.formulaire.classe;

        // Statistiques
        document.querySelector('.stat-card.total p').textContent = data.stats.total;
        document.querySelector('.stat-card.processing p').textContent = data.stats.processing;
        document.querySelector('.stat-card.resolved p').textContent = data.stats.resolved;

        // Liste des réclamations
        const list = document.querySelector('.reclamations-list');
        list.innerHTML = '';
        data.reclamations.forEach((rec, idx) => {
    const noteAvant = rec.note_avant ?? '-';
    const noteApres = rec.note_apres ?? '-';
    let notePhrase = '';
let noteBg = '';
if (noteAvant !== '-' && noteApres !== '-') {
    if (noteAvant != noteApres) {
        notePhrase = `Votre note est passée de ${noteAvant}/20 à ${noteApres}/20.`;
        noteBg = 'background-color: #D1FAE5;'; // vert
    } else {
        notePhrase = `Votre note reste inchangée, vous avez ${noteApres}/20.`;
        noteBg = 'background-color: rgb(236, 205, 219);'; // rose
    }
}

    list.innerHTML += `
        <div class="reclamation-card p-5" data-status="${rec.statut === 'Traitée' ? 'resolved' : 'processing'}">
            <div class="card-header flex flex-col md:flex-row md:items-center md:justify-between mb-3">
                <div class="reclamation-id flex items-center">
                    <h3 class="text-lg font-medium text-gray-900 mr-3">Réclamation #${rec.code_suivi}</h3>
                    <span class="status-circle ${rec.statut === 'Traitée' ? 'resolved' : 'processing'}">
                        ${rec.statut === 'Traitée' ? 'Résolue' : 'En traitement'}
                    </span>
                </div>
                <span class="date text-sm text-gray-500 mt-1 md:mt-0">${rec.date_demande ? new Date(rec.date_demande).toLocaleDateString('fr-FR') : ''}</span>
            </div>
            <div class="card-body">
                <div class="info-row grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="text-sm text-gray-500">Motif :</label>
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
                ${
                    rec.statut === 'Traitée'
        ? `<div class="response-section mt-4">
            <h4 class="text-md font-medium mb-2"><strong>Décision du jury :</strong></h4>
            <div class="response-content p-3 rounded-lg" style="${noteBg}">
                ${rec.decision_jury || 'Aucune décision enregistrée.'}
                <br>
                ${notePhrase}
            </div>
        </div>`
        : ''
    }
    </div>
</div>
`;
});

// Toggle détails
list.querySelectorAll('.btn-details').forEach(btn => {
    btn.addEventListener('click', function() {
        const idx = btn.getAttribute('data-details');
        const details = document.getElementById('details-' + idx);
        if (details) details.classList.toggle('hidden');
    });
});

        studentInfoSection.classList.remove('hidden');
        resultsSection.classList.remove('hidden');
    } else {
        alert('Aucune réclamation trouvée pour ce code de suivi.');
    }
})
                .catch(() => {
                    loading.classList.add('hidden');
                    alert('Erreur lors de la recherche.');
                });
        }
    }

    document.getElementById('searchButton').addEventListener('click', handleSearch);
    document.getElementById('codeSuiviInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') handleSearch();
    });
});
</script>
@endsection