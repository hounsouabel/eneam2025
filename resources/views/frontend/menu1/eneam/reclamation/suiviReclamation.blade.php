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

@section('styles')
<style>
.form-container {
    max-width: 32rem;
    margin: 0 auto;
}
.form-input {
    display: block;
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    line-height: 1.5;
    color: #111827;
    background-color: #fff;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}
.form-input:focus {
    border-color: #1a56db;
    outline: 0;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}
.btn {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    font-size: 1rem;
    border-radius: 0.375rem;
    transition: all 0.15s ease-in-out;
    cursor: pointer;
}
.btn-primary {
    background-color: #1a56db;
    color: white;
}
.btn-primary:hover {
    background-color: #1e40af;
}
.btn-disabled {
    opacity: 0.65;
    cursor: not-allowed;
}
.spinner {
    width: 1.25rem;
    height: 1.25rem;
    border: 2px solid white;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}
.loading {
    text-align: center;
    font-size: 1.2rem;
    color: #6b7280;
    margin-top: 1.5rem;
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
.student-info-label {
    font-size: 0.875rem;
    color: #4a5568;
    font-weight: 500;
}
.student-info-value {
    font-weight: 600;
    color: #1a365d;
}
.stats-cards {
    margin-bottom: 2rem;
}
.stat-card {
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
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
.reclamations-list {
    margin-bottom: 2rem;
}
.reclamation-card {
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    background-color: white;
    margin-bottom: 1rem;
    transition: box-shadow 0.2s;
}
.reclamation-card:hover {
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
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
.response-content {
    margin-top: 0.5rem;
}
@media (max-width: 768px) {
    .stats-cards {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection

@section('content')
<div class="px-5 md:px-10 lg:px-20 py-8">
    <div class="my-5">
        <h3 class="text-lg md:text-3xl font-bold text-bleu">Suivi de vos réclamations</h3>
        <div class="w-20 h-2 md:h-4 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"></div>
        <p class="text-gray-600 mt-2">Vérifiez l'état de vos demandes en temps réel</p>
    </div>

    <!-- Section de recherche -->
    <section class="search-section mb-8 flex justify-center">
        <div class="form-container bg-gray-50 p-8 rounded-lg shadow-md w-full max-w-lg">
            <form id="suivi-code-form" onsubmit="handleSearch(event)">
                <div class="mb-6">
                    <label for="codeSuiviInput" class="block font-bold text-bleu mb-2">Code de suivi</label>
                    <input 
                        type="text" 
                        id="codeSuiviInput"
                        class="form-input"
                        placeholder="Ex: 5551BD73"
                        required
                        autofocus
                    >
                </div>
                <div class="flex justify-end">
                    <button id="searchButton" type="submit" class="btn btn-primary">
                        <span id="spinner-suivi" class="spinner mr-2 hidden"></span>
                        <span>Suivre</span>
                    </button>
                </div>
                <p id="suivi-error" class="text-red-500 text-sm mt-3 hidden"></p>
                <div id="loading" class="loading hidden mt-4">Recherche en cours...</div>
            </form>
            <p class="search-hint text-sm text-gray-500 mt-2 flex items-center">
                <i class="fas fa-info-circle mr-1"></i> Entrez votre <b>code de suivi</b> pour voir l'état de votre réclamation
            </p>
        </div>
    </section>

    <!-- Section informations étudiant (cachée par défaut) -->
    <section id="studentInfoSection" class="hidden">
        <div class="student-card">
            <h3 class="text-xl font-bold text-bleu mb-4">Informations de l'étudiant</h3>
            <div class="student-info">
                <div>
                    <div class="student-info-label">Matricule</div>
                    <div class="student-info-value" id="student-matricule"></div>
                </div>
                <div>
                    <div class="student-info-label">Nom</div>
                    <div class="student-info-value" id="student-nom"></div>
                </div>
                <div>
                    <div class="student-info-label">Prénom</div>
                    <div class="student-info-value" id="student-prenom"></div>
                </div>
                <div>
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
                <p id="stat-total">0</p>
            </div>
            <div class="stat-card processing">
                <h4>En traitement</h4>
                <p id="stat-processing">0</p>
            </div>
            <div class="stat-card resolved">
                <h4>Résolues</h4>
                <p id="stat-resolved">0</p>
            </div>
        </div>

        <!-- Liste des réclamations -->
        <div class="reclamations-list space-y-4" id="reclamations-list">
            <!-- Dynamique -->
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
function handleSearch(event) {
    console.log('handleSearch called');
    if(event) event.preventDefault();
    const codeSuivi = document.getElementById('codeSuiviInput').value.trim();
    const loading = document.getElementById('loading');
    const errorElement = document.getElementById('suivi-error');
    const btn = document.getElementById('searchButton');
    const spinner = document.getElementById('spinner-suivi');
    const resultsSection = document.getElementById('resultsSection');
    const studentInfoSection = document.getElementById('studentInfoSection');
    const reclamationsList = document.getElementById('reclamations-list');

    if (!codeSuivi) {
        errorElement.textContent = 'Veuillez entrer votre code de suivi';
        errorElement.classList.remove('hidden');
        return;
    }
    errorElement.classList.add('hidden');
    btn.disabled = true;
    btn.classList.add('btn-disabled');
    spinner.classList.remove('hidden');
    loading.classList.remove('hidden');
    resultsSection.classList.add('hidden');
    studentInfoSection.classList.add('hidden');
    reclamationsList.innerHTML = '';

    fetch('/api/gestionreclamation/reclamation/by-code/' + codeSuivi)
        .then(response => response.json())
        .then(data => {
            btn.disabled = false;
            btn.classList.remove('btn-disabled');
            spinner.classList.add('hidden');
            loading.classList.add('hidden');
            if (data.success) {
                // Infos étudiant
                document.getElementById('student-matricule').textContent = data.formulaire.matricule;
                document.getElementById('student-nom').textContent = data.formulaire.nom;
                document.getElementById('student-prenom').textContent = data.formulaire.prenom;
                document.getElementById('student-classe').textContent = data.formulaire.classe;

                // Statistiques
                document.getElementById('stat-total').textContent = data.stats.total;
                document.getElementById('stat-processing').textContent = data.stats.processing;
                document.getElementById('stat-resolved').textContent = data.stats.resolved;

                // Liste des réclamations
                if(data.reclamations.length === 0) {
                    reclamationsList.innerHTML = '<div class="text-center text-gray-500">Aucune réclamation trouvée.</div>';
                } else {
                    data.reclamations.forEach((rec, idx) => {
                        const noteAvant = rec.note_avant ?? '-';
                        const noteApres = rec.note_apres ?? '-';
                        let notePhrase = '';
                        let noteBg = '';
                        if (noteAvant !== '-' && noteApres !== '-') {
                            if (noteAvant != noteApres) {
                                notePhrase = `Votre note est passée de ${noteAvant}/20 à ${noteApres}/20.`;
                                noteBg = 'background-color: #D1FAE5;';
                            } else {
                                notePhrase = `Votre note reste inchangée, vous avez ${noteApres}/20.`;
                                noteBg = 'background-color: rgb(236, 205, 219);';
                            }
                        }
                        reclamationsList.innerHTML += `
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
                }
                studentInfoSection.classList.remove('hidden');
                resultsSection.classList.remove('hidden');
            } else {
                errorElement.textContent = "Aucune réclamation trouvée pour ce code de suivi.";
                errorElement.classList.remove('hidden');
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.classList.remove('btn-disabled');
            spinner.classList.add('hidden');
            loading.classList.add('hidden');
            errorElement.textContent = "Erreur lors de la recherche.";
            errorElement.classList.remove('hidden');
        });
}
const form = document.getElementById('suivi-code-form');
form.removeEventListener('submit', handleSearch);
form.addEventListener('submit', handleSearch);
</script>
@endsection