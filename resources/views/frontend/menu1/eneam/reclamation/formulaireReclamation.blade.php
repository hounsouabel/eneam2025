@extends('frontend.front-layout')

@section('top-title')
   Réclamations Étudiantes
@endsection

@section('top-image')
<style>
    .haut {
        margin-block-start: 6rem;
    }
</style>
@endsection

@section('title')
  Réclamations Académiques
@endsection

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-8">
        <h3 class="text-2xl md:text-3xl font-bold text-bleu">Formulaire de Réclamation</h3>
        <div class="w-20 h-2 md:h-3 my-2 bg-bleu"></div>
    </div>

    {{-- Section matricule --}}
    @if(empty($hide_matricule))
    <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 mb-6 border border-gray-100">
        <h4 class="text-lg font-bold mb-4 text-bleu">Identification de l'étudiant</h4>
        <div class="mb-4">
            <label class="block text-black text-xs sm:text-sm font-semibold uppercase mb-1" for="matricule">
                Numéro de Matricule
            </label>
            <div class="flex flex-row items-center gap-2 w-full">
                <input class="flex-1 min-w-0 shadow appearance-none border border-gray-300 rounded-lg py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-bleu focus:border-transparent"
                       id="matricule"
                       type="text"
                       placeholder="Entrez votre numéro de matricule">
                <button class="bg-bleu hover:bg-blue-700 text-white font-bold py-2 px-4 sm:px-6 rounded-lg focus:outline-none focus:shadow-outline transition-colors flex items-center justify-center gap-2"
                        id="search-matricule">
                    <i class="fas fa-search"></i>
                    <span class="hidden sm:inline">Rechercher</span>
                </button>
            </div>
            <input type="hidden" name="etudiant_id" id="etudiant_id">
            <input type="hidden" name="classe" id="classe">
            <input type="hidden" name="classe_id" id="classe_id">
        </div>
    </div>
    @endif

    @include('frontend.menu1.eneam.evaluation.components.log-info', [
        'titre' => 'Formulaire de réclamation',
        'etudiant' => $etudiant,
    ])

    {{-- Student Info --}}
    @if(!empty($etudiant))
    <div id="student-info" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-4 bg-gray-50 p-2 sm:p-4 rounded-lg mt-2 sm:mt-4 border border-gray-200">
        <div class="bg-white p-2 sm:p-3 rounded-lg shadow-sm">
            <label class="block text-black text-xs sm:text-sm font-semibold uppercase mb-1"><strong>Matricule</strong></label>
            <p id="student-matricule" class="text-gray-900 font-medium text-sm sm:text-base">{{ $etudiant->matricule }}</p>
        </div>
        <div class="bg-white p-2 sm:p-3 rounded-lg shadow-sm">
            <label class="block text-black text-xs sm:text-sm font-semibold uppercase mb-1"><strong>Nom</strong></label>
            <p id="student-name" class="text-gray-900 font-medium text-sm sm:text-base">{{ $etudiant->nom }}</p>
        </div>
        <div class="bg-white p-2 sm:p-3 rounded-lg shadow-sm">
            <label class="block text-black text-xs sm:text-sm font-semibold uppercase mb-1"><strong>Prénom(s)</strong></label>
            <p id="student-firstname" class="text-gray-900 font-medium text-sm sm:text-base">{{ $etudiant->prenoms }}</p>
        </div>
        <div class="bg-white p-2 sm:p-3 rounded-lg shadow-sm col-span-full">
            <label class="block text-black text-xs sm:text-sm font-semibold uppercase mb-1"><strong>Filière/Niveau/Groupe</strong></label>
            <p id="student-major" class="text-gray-900 font-medium text-sm sm:text-base">{{ $etudiant->classe->nom }}</p>
        </div>
        <input type="hidden" name="etudiant_id" id="etudiant_id" value="{{ $etudiant->id }}">
        <input type="hidden" name="classe" id="classe" value="{{ $etudiant->classe->nom }}">
        <input type="hidden" name="classe_id" id="classe_id" value="{{ $etudiant->classe_id }}">
        <input type="hidden" name="matricule" id="matricule" value="{{ $etudiant->matricule }}">
    </div>
    @endif

    @if($canReclamer)
        {{-- Reclamation Form --}}
        <div id="reclamation-form" class="bg-white rounded-lg
        shadow-sm p-6 mb-6 border border-gray-100">
            <h4 class="text-lg font-bold mb-6 text-bleu">Détails des réclamations</h4>
            <div id="reclamations-container" class="space-y-6">
                <div class="reclamation-item bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-black text-sm font-semibold mb-1">Matière</label>
                            <select class="matiere-select w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu focus:border-transparent">
                                <option value="">Sélectionnez une matière</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-black text-sm font-semibold mb-1">Motif</label>
                            <select class="motif-select w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu focus:border-transparent">
                                <option value="">Sélectionnez un motif</option>
                                <option value="L'effort fourni ne reflète pas la note obtenue">L'effort fourni ne reflète pas la note obtenue</option>
                                <option value="Ma note de TP n'a pas été prise en compte">Ma note de TP n'a pas été prise en compte</option>
                                <option value="Ma note de contrôle continu n'a pas été prise en compte">Ma note de contrôle continu n'a pas été prise en compte</option>
                                <option value="Certaines évaluations n'ont pas été prises en compte">Certaines évaluations n'ont pas été prises en compte</option>
                                <option value="La matière n'a pas été prise en compte">La matière n'a pas été prise en compte</option>
                                <option value="J'avais déjà validé cette matière">J'avais déjà validé cette matière</option>
                                <option value="Mon nom est sur la liste mais mes résultats sont voilés">Mon nom est sur la liste mais mes résultats sont voilés</option>
                                <option value="Mon nom n'est pas sur la liste">Mon nom n'est pas sur la liste</option>
                                <option value="Autre">Autres</option>
                            </select>
                            <div class="autre-motif-container hidden mt-3">
                                <input type="text" class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu focus:border-transparent" placeholder="Précisez votre motif">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-black text-sm font-semibold mb-1">Commentaire</label>
                        <textarea class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu focus:border-transparent" rows="1" placeholder="Commentaire (optionnel)"></textarea>
                    </div>
                    <div class="mt-4 text-right">
                    <button class="remove-reclamation bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg text-sm shadow-sm hover:shadow-md">Supprimer</button>
                </div>
                </div>
                
            </div>
            <div class="flex flex-row justify-between gap-4 mt-8">
                <button id="add-reclamation" class="bg-blue-700 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg">Ajouter une matière</button>
            </div>
            <div class="flex flex-row justify-between gap-4 mt-8">
                <button id="preview-reclamations" class="bg-green-500 hover:bg-green-500 text-white font-bold py-2 px-4 rounded-lg shadow-lg hover:shadow-lg">Terminer la réclamation</button>
            </div>
        </div>
    @else
        {{-- Animation et texte directement après la section infos --}}
        <div class="mt-8 flex flex-col items-center">
            {{-- Animation des bougies --}}
            <div class="wrapper" style="position:relative;left:auto;top:auto;transform:none;scale:1.2;">
                <div class="candles">
                    <div class="light__wave"></div>
                    <div class="candle1">
                        <div class="candle1__body">
                            <div class="candle1__eyes">
                                <span class="candle1__eyes-one"></span>
                                <span class="candle1__eyes-two"></span>
                            </div>
                            <div class="candle1__mouth"></div>
                        </div>
                        <div class="candle1__stick"></div>
                    </div>
                    <div class="candle2">
                        <div class="candle2__body">
                            <div class="candle2__eyes">
                                <div class="candle2__eyes-one"></div>
                                <div class="candle2__eyes-two"></div>
                            </div>
                        </div>
                        <div class="candle2__stick"></div>
                    </div>
                    <div class="candle2__fire"></div>
                    <div class="sparkles-one"></div>
                    <div class="sparkles-two"></div>
                    <div class="candle__smoke-one"></div>
                    <div class="candle__smoke-two"></div>
                </div>
                <div class="floor"></div>
            </div>
        
            {{-- Texte d'information --}}
            <div class="text-center text-lg font-semibold text-gray-700 mt-1 max-w-4xl px-4" id="message-info">
                @if(isset($deliberation) && $deliberation)
                    @php
                        $now = \Carbon\Carbon::now();
                        $debutReclamation = \Carbon\Carbon::parse($deliberation->debut_reclamation);
                        $finReclamation = \Carbon\Carbon::parse($deliberation->fin_reclamation);
                    @endphp
                    @if($now->lt($debutReclamation))
                        La période de réclamation n'a pas encore commencé. 
                        Elle débutera le {{ $debutReclamation->format('d/m/Y à H:i') }}.
                    @elseif($now->gt($finReclamation))
                        La période de réclamation est terminée. 
                        Elle s'est achevée le {{ $finReclamation->format('d/m/Y à H:i') }}.
                    @else
                        La période de réclamation n'est pas ouverte pour votre classe.
                    @endif
                @else
                    Aucune délibération n'a été publiée.
                @endif
            </div>
        </div>
    @endif
    {{-- Summary Page --}}
    <div id="summary-page" class="hidden bg-white p-6 mb-6 border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h4 class="text-xl font-bold text-bleu">Récapitulatif de vos réclamations</h4>
            <button id="back-to-form" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg">
                Retour
            </button>
        </div>
       
        <div id="pdf-viewer" class="w-full h-screen border-0"></div>
       
        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-8">
            <button id="download-pdf" class="bg-bleu hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg">Enregistrer et télécharger</button>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div id="confirmation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl border border-gray-200 w-80 flex flex-col items-center">
            <!-- Icône d'alerte en rouge -->
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            
            <!-- Titre et message -->
            <h3 class="text-lg font-bold text-gray-800 mb-2">Confirmation</h3>
            <p class="text-gray-600 text-center mb-6">Êtes-vous sûr de vouloir télécharger le récapitulatif ?</p>
            
            <!-- Boutons -->
            <div class="flex gap-4">
                <button class="flex" id="cancel-modal-btn">
                    <label class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium cursor-pointer hover:cursor-pointer py-2 px-4 rounded transition-colors">Annuler</label>
                </button>
                <button id="confirm-modal" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded transition-colors">
                    Confirmer
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de succès -->
    <div id="success-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl border-gray-200 border w-80 flex flex-col items-center">
            <!-- Icône de succès -->
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <!-- Titre et message -->
            <h3 class="text-lg font-bold text-gray-800 mb-2">Succès !</h3>
            <p class="text-gray-600 text-center mb-6">Votre réclamation a été enregistrée avec succès.</p>
            <div id="success-extra-message" class="text-sm text-gray-700 mb-4"></div>
            <!-- Bouton Suivre mes réclamations -->
            <a href="{{ route('suivie-reclamation') }}" id="track-reclamations" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded transition-colors text-center">
                Suivre mes réclamations
            </a>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deliberationId = {{ $deliberation_id ?? 'null' }};

    // Charger les matières
    function chargerMatieres() {
    if (!deliberationId) return;
    fetch(`/api/gestionreclamation/ecues-par-deliberation/${deliberationId}`)
        .then(res => res.json())
        .then(data => {
            document.querySelectorAll('.matiere-select').forEach(sel => {
                // NE PAS réinitialiser si une matière est déjà sélectionnée
                if (sel.value) return;
                sel.innerHTML = '<option value="">Sélectionnez une matière</option>';
                if (data.success && Array.isArray(data.ecues)) {
                    data.ecues.forEach(ecue => {
                        sel.innerHTML += `<option value="${ecue}">${ecue}</option>`;
                    });
                }
            });
        });
}
    chargerMatieres();

    // Gestion du motif "Autre"
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('motif-select')) {
            const container = e.target.closest('.space-y-4').querySelector('.autre-motif-container');
            container.classList.toggle('hidden', e.target.value !== 'Autre');
        }
    });

    // Ajout d'une réclamation
    document.getElementById('add-reclamation')?.addEventListener('click', function() {
        const container = document.getElementById('reclamations-container');
        // On clone uniquement le premier .reclamation-item du container
        const template = container.querySelector('.reclamation-item');
        if (!template) return;
        const newItem = template.cloneNode(true);

        // Réinitialiser les champs
        newItem.querySelector('.matiere-select').value = '';
        newItem.querySelector('.motif-select').value = '';
        newItem.querySelector('.autre-motif-container').classList.add('hidden');
        newItem.querySelector('.autre-motif-container input').value = '';
        newItem.querySelector('textarea').value = '';

        // On place le bouton supprimer en bas du bloc
        let removeBtn = newItem.querySelector('.remove-reclamation');
        if (!removeBtn) {
            // Si le bouton n'existe pas, on l'ajoute
            const btnDiv = document.createElement('div');
            btnDiv.className = 'mt-4 text-right';
            btnDiv.innerHTML = `<button class="remove-reclamation bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg text-sm shadow-sm hover:shadow-md">Supprimer</button>`;
            newItem.appendChild(btnDiv);
            }

        container.appendChild(newItem);

        // Animation d'apparition
        newItem.style.opacity = '0';
        newItem.style.transform = 'translateY(20px)';
        setTimeout(() => {
            newItem.style.opacity = '1';
            newItem.style.transform = 'translateY(0)';
            newItem.style.transition = 'all 0.3s ease';
        }, 10);

        // Scroll vers le nouvel élément
        setTimeout(() => {
            newItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);

        // Recharger les matières pour le nouveau select
        if (typeof chargerMatieres === 'function') chargerMatieres();
    });

    // Suppression d'une réclamation
    document.addEventListener('click', function(e) {
        const removeBtn = e.target.closest('.remove-reclamation');
        if (removeBtn) {
            const item = removeBtn.closest('.reclamation-item');
            const items = document.querySelectorAll('.reclamation-item');
            if (items.length > 1) {
                // Animation de suppression
                item.style.transform = 'translateX(100%)';
                item.style.opacity = '0';
                item.style.transition = 'all 0.3s ease';
                setTimeout(() => {
                    item.remove();
                }, 300);
            } else {
                // Empêcher la suppression du dernier élément
                item.classList.add('animate-shake');
                setTimeout(() => {
                    item.classList.remove('animate-shake');
                }, 500);
                alert('Vous devez avoir au moins une réclamation.');
                }
        }
    });

    // Bouton "Suivant" : stocker les données et rediriger vers le récapitulatif
    document.getElementById('preview-reclamations')?.addEventListener('click', function(e) {
        e.preventDefault();
        const reclamations = [];
        let isValid = true;
        document.querySelectorAll('.reclamation-item').forEach(item => {
            const matiere = item.querySelector('.matiere-select').value;
            const motif = item.querySelector('.motif-select').value;
            const autreMotif = motif === 'Autre' ? item.querySelector('.autre-motif-container input').value : '';
            const commentaire = item.querySelector('textarea').value;
            if (!matiere || !motif || (motif === 'Autre' && !autreMotif)) {
                isValid = false;
                item.classList.add('border-red-500', 'border-2');
                setTimeout(() => item.classList.remove('border-red-500', 'border-2'), 2000);
            } else {
                reclamations.push({
                    matiere,
                    motif: motif === 'Autre' ? autreMotif : motif,
                    commentaire
                });
            }
        });
        if (!isValid) {
            alert('Veuillez remplir tous les champs obligatoires pour chaque réclamation.');
            return;
        }
        // Stocker dans localStorage
        const studentInfo = {
    name: document.getElementById('student-name')?.textContent || '',
    firstname: document.getElementById('student-firstname')?.textContent || '',
    matricule: document.getElementById('student-matricule')?.textContent || '',
    major: document.getElementById('student-major')?.textContent || ''
};
localStorage.setItem('pdf_student_info', JSON.stringify(studentInfo));
localStorage.setItem('classe_id', document.getElementById('classe_id')?.value || '');
localStorage.setItem('etudiant_id', document.getElementById('etudiant_id')?.value || '');
        // ...stockage des réclamations...
        localStorage.setItem('pdf_reclamations', JSON.stringify(reclamations));
        // Redirection vers la page récapitulatif
        window.location.href = "{{ route('recapitulatif-reclamation') }}";
    });

    // Recherche par matricule
    document.getElementById('search-matricule')?.addEventListener('click', function(e) {
        e.preventDefault();
        const matricule = document.getElementById('matricule').value.trim();
        if (!matricule) {
            alert('Veuillez entrer un numéro de matricule');
            return;
        }
        fetch(`/api/gestionreclamation/etudiant-by-matricule/${encodeURIComponent(matricule)}`)
            .then(res => res.json())
            .then(data => {
                if (data.found) {
                    document.getElementById('student-name').textContent = data.nom;
                    document.getElementById('student-firstname').textContent = data.prenoms;
                    document.getElementById('student-major').textContent = data.classe;
                    document.getElementById('student-matricule').textContent = data.matricule;
                    document.getElementById('etudiant_id').value = data.etudiant_id;
                    document.getElementById('classe').value = data.classe;
                    document.getElementById('classe_id').value = data.classe_id;
                    document.getElementById('matricule').value = data.matricule;
                    document.getElementById('student-info').classList.remove('hidden');
                    document.getElementById('reclamation-form').classList.remove('hidden');
                    chargerMatieres();
                } else {
                    document.getElementById('student-name').textContent = '-';
                    document.getElementById('student-firstname').textContent = '-';
                    document.getElementById('student-major').textContent = '-';
                    document.getElementById('student-matricule').textContent = '-';
                    document.getElementById('etudiant_id').value = '';
                    document.getElementById('classe').value = '';
                    document.getElementById('classe_id').value = '';
                    document.getElementById('student-info').classList.add('hidden');
                    document.getElementById('reclamation-form').classList.add('hidden');
                    alert("Matricule non trouvé !");
                }
            })
            .catch(() => alert("Erreur lors de la recherche. Vérifiez la connexion ou contactez l'administrateur."));
    });
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-5px); }
        40%, 80% { transform: translateX(5px); }
    }
   
    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
   
    @media (max-width: 1024px) {
        #student-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }
       
        #student-info > div:nth-child(1) {
            grid-column: 1 / 3;
        }
       
        #student-info > div:nth-child(2) {
            grid-column: 1 / 3;
        }
       
        #student-info > div:nth-child(3) {
            grid-column: 1 / 3;
        }
       
        #student-info > div:nth-child(4) {
            grid-column: 1 / 3;
        }
    }
   
    @media (max-width: 640px) {
        .reclamation-item {
            padding: 0.75rem;
        }
       
        #student-info {
            grid-template-columns: 1fr 1fr;
            gap: 0.25rem;
            padding: 0.25rem;
        }
       
        #student-info > div {
            padding: 0.5rem;
        }
       
        #student-info > div:nth-child(1) {
            grid-column: 1 / 3;
        }
       
        #student-info > div:nth-child(2) {
            grid-column: 1 / 3;
        }
       
        #student-info > div:nth-child(3) {
            grid-column: 1 / 3;
        }
       
        #student-info > div:nth-child(4) {
            grid-column: 1 / 3;
        }
       
        .reclamation-item .space-y-4 {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
    }
   
    .reclamation-item {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
    }
   
    .border-red-500 {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }
   
    select, textarea, input {
        transition: all 0.2s ease;
        border-radius: 0.375rem;
        border: 1px solid #d1d5db;
        width: 100%;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }
   
    select:focus, textarea:focus, input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }
   
    button {
        transition: all 0.2s ease;
        border-radius: 0.375rem;
    }
   
    button:hover {
        transform: translateY(-1px);
    }
   
    .remove-reclamation:hover {
        background-color: #dc2626 !important;
    }
   
    #pdf-viewer {
        min-height: calc(100vh - 200px);
        overflow: auto;
    }
   
    #back-to-form:hover {
        color: #ffffff;
        transform: translateX(-2px);
    }
   
    .col-span-full {
        grid-column: 1 / -1;
    }

    #confirmation-modal, #success-modal {
        backdrop-filter: blur(2px);
    }
    
    #confirmation-modal > div, #success-modal > div {
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        transform: translateY(0);
        transition: all 0.3s ease;
    }
    
    #confirmation-modal.hidden > div, #success-modal.hidden > div {
        transform: translateY(-20px);
        opacity: 0;
    }
    
    @keyframes modalIn {
        0% {
            opacity: 0;
            transform: scale(0.95);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    #confirmation-modal:not(.hidden) > div, #success-modal:not(.hidden) > div {
        animation: modalIn 0.2s ease-out forwards;
    }

.wrapper {
    position: relative;
    left: auto;
    top: auto;
    transform: none;
    scale: 1.2;
    margin-bottom: 0;
    margin-top: 0;
    width: 300px;
    height: 150px;
    overflow: visible;
}

.floor {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 350px;
    height: 5px;
    background: rgb(33, 50, 123);
    transform: translate(-50%, -50%);
    box-shadow: 0px 2px 5px #111;
    z-index: 2;
}

.candles {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 250px;
    height: 150px;
    transform: translate(-50%, -100%);
    z-index: 1;
}

.candle1 {
  position: absolute;
  left: 50%;
  top: 50%;
  width: 35px;
  height: 100px;
  background: #fff;
  border: 3px solid rgb(33, 50, 123);
  border-bottom: 0px;
  border-radius: 3px;
  transform-origin: center right;
  transform: translate(60%, -25%);
  box-shadow: -2px 0px 0px #95c6f2 inset;
  animation: expand-body 3s infinite linear;
}

.candle1__stick,
.candle2__stick {
  position: absolute;
  left: 50%;
  top: 0%;
  width: 3px;
  height: 15px;
  background: rgb(33, 50, 123);
  border-radius: 8px;
  transform: translate(-50%, -100%);
}

.candle2__stick {
  height: 12px;
  transform-origin: bottom center;
  animation: stick-animation 3s infinite linear;
}

.candle1__eyes,
.candle2__eyes {
  position: absolute;
  left: 50%;
  top: 0%;
  width: 35px;
  height: 30px;
  transform: translate(-50%, 0%);
}

.candle1__eyes-one {
  position: absolute;
  left: 30%;
  top: 20%;
  width: 5px;
  height: 5px;
  border-radius: 100%;
  background: rgb(33, 50, 123);
  transform: translate(-70%, 0%);
  animation: blink-eyes 3s infinite linear;
}

.candle1__eyes-two {
  position: absolute;
  left: 70%;
  top: 20%;
  width: 5px;
  height: 5px;
  border-radius: 100%;
  background: rgb(33, 50, 123);
  transform: translate(-70%, 0%);
  animation: blink-eyes 3s infinite linear;
}

.candle1__mouth {
  position: absolute;
  left: 40%;
  top: 20%;
  width: 0px;
  height: 0px;
  border-radius: 20px;
  background: rgb(33, 50, 123);
  transform: translate(-50%, -50%);
  animation: uff 3s infinite linear;
}

.candle__smoke-one {
  position: absolute;
  left: 30%;
  top: 50%;
  width: 30px;
  height: 3px;
  background: grey;
  transform: translate(-50%, -50%);
  animation: move-left 3s infinite linear;
}

.candle__smoke-two {
  position: absolute;
  left: 30%;
  top: 40%;
  width: 10px;
  height: 10px;
  border-radius: 10px;
  background: grey;
  transform: translate(-50%, -50%);
  animation: move-top 3s infinite linear;
}

.candle2 {
  position: absolute;
  left: 20%;
  top: 65%;
  width: 42px;
  height: 60px;
  background: #fff;
  border: 3px solid rgb(33, 50, 123);
  border-bottom: 0px;
  border-radius: 3px;
  transform: translate(60%, -15%);
  transform-origin: center right;
  box-shadow: -2px 0px 0px #95c6f2 inset;
  animation: shake-left 3s infinite linear;
}

.candle2__eyes-one {
  position: absolute;
  left: 30%;
  top: 50%;
  width: 5px;
  height: 5px;
  display: inline-block;
  border: 0px solid rgb(33, 50, 123);
  border-radius: 100%;
  float: left;
  background: rgb(33, 50, 123);
  transform: translate(-80%, 0%);
  animation: changeto-lower 3s infinite linear;
}

.candle2__eyes-two {
  position: absolute;
  left: 70%;
  top: 50%;
  width: 5px;
  height: 5px;
  display: inline-block;
  border: 0px solid rgb(33, 50, 123);
  border-radius: 100%;
  float: left;
  background: rgb(33, 50, 123);
  transform: translate(-80%, 0%);
  animation: changeto-greater 3s infinite linear;
}

.light__wave {
  position: absolute;
  top: 35%;
  left: 35%;
  width: 75px;
  height: 75px;
  border-radius: 100%;
  z-index: 0;
  transform: translate(-25%, -50%) scale(2.5, 2.5);
  border: 2px solid rgba(255, 255, 255, 0.2);
  animation: expand-light 3s infinite linear;
}

.candle2__fire {
  position: absolute;
  top: 50%;
  left: 40%;
  display: block;
  width: 16px;
  height: 20px;
  background-color: red;
  border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
  background: #ff9800;
  transform: translate(-50%, -50%);
  animation: dance-fire 3s infinite linear;
}

@keyframes blink-eyes {
  0%,
  35% {
    opacity: 1;
    transform: translate(-70%, 0%);
  }
  36%,
  39% {
    opacity: 0;
    transform: translate(-70%, 0%);
  }
  40% {
    opacity: 1;
    transform: translate(-70%, 0%);
  }
  50%,
  65% {
    transform: translate(-140%, 0%);
  }
  66% {
    transform: translate(-70%, 0%);
  }
}
@keyframes expand-body {
  0%,
  40% {
    transform: scale(1, 1) translate(60%, -25%);
  }
  45%,
  55% {
    transform: scale(1.1, 1.1) translate(60%, -28%);
  }
  60% {
    transform: scale(0.89, 0.89) translate(60%, -25%);
  }
  65% {
    transform: scale(1, 1) translate(60%, -25%);
  }
  70% {
    transform: scale(0.95, 0.95) translate(60%, -25%);
  }
  75% {
    transform: scale(1, 1) translate(60%, -25%);
  }
}
@keyframes uff {
  0%,
  40% {
    width: 0px;
    height: 0px;
  }
  50%,
  54% {
    width: 15px;
    height: 15px;
    left: 30%;
  }
  59% {
    width: 5px;
    height: 5px;
    left: 20%;
  }
  62% {
    width: 2px;
    height: 2px;
    left: 20%;
  }
  67% {
    width: 0px;
    height: 0px;
    left: 30%;
  }
}
@keyframes change-background {
  0%,
  59%,
  98%,
  100% {
    background: #fff;
  }
  61%,
  97% {
    background: #000;
  }
}
@keyframes move-left {
  0%,
  59%,
  100% {
    width: 0px;
    left: 40%;
  }
  60% {
    width: 30px;
    left: 30%;
  }
  68% {
    width: 0px;
    left: 20%;
  }
}
@keyframes move-top {
  0%,
  64%,
  100% {
    width: 0px;
    height: 0px;
    top: 0%;
  }
  65% {
    width: 10px;
    height: 10px;
    top: 40%;
    left: 40%;
  }
  80% {
    width: 0px;
    height: 0px;
    top: 20%;
  }
}
@keyframes shake-left {
  0%,
  40% {
    left: 20%;
    transform: translate(60%, -15%);
  }
  50%,
  54% {
    left: 20%;
    transform: translate(60%, -15%);
  }
  59% {
    left: 20%;
    transform: translate(60%, -15%);
  }
  62% {
    left: 18%;
    transform: translate(60%, -15%);
  }
  65% {
    left: 21%;
    transform: translate(60%, -15%);
  }
  67% {
    left: 20%;
    transform: translate(60%, -15%);
  }
  75% {
    left: 20%;
    transform: scale(1.15, 0.85) translate(60%, -15%);
    background: #fff;
    border-color: rgb(33, 50, 123);
  }
  91% {
    left: 20%;
    transform: scale(1.18, 0.82) translate(60%, -10%);
    background: #f44336;
    border-color: #f44336;
    box-shadow: -2px 0px 0px #f44336 inset;
  }
  92% {
    left: 20%;
    transform: scale(0.85, 1.15) translate(60%, -15%);
  }
  95% {
    left: 20%;
    transform: scale(1.05, 0.95) translate(60%, -15%);
  }
  97% {
    left: 20%;
    transform: scale(1, 1) translate(60%, -15%);
  }
}
@keyframes stick-animation {
  0%,
  40% {
    left: 50%;
    top: 0%;
    transform: translate(-50%, -100%);
  }
  50%,
  54% {
    left: 50%;
    top: 0%;
    transform: translate(-50%, -100%);
  }
  59% {
    left: 50%;
    top: 0%;
    transform: translate(-50%, -100%);
  }
  62% {
    left: 50%;
    top: 0%;
    transform: rotateZ(-15deg) translate(-50%, -100%);
  }
  65% {
    left: 50%;
    top: 0%;
    transform: rotateZ(15deg) translate(-50%, -100%);
  }
  70% {
    left: 50%;
    top: 0%;
    transform: rotateZ(-5deg) translate(-50%, -100%);
  }
  72% {
    left: 50%;
    top: 0%;
    transform: rotateZ(5deg) translate(-50%, -100%);
  }
  74%,
  84% {
    left: 50%;
    top: 0%;
    transform: rotateZ(0deg) translate(-50%, -100%);
  }
  85% {
    transform: rotateZ(180deg) translate(0%, 120%);
  }
  92% {
    left: 50%;
    top: 0%;
    transform: translate(-50%, -100%);
  }
}
@keyframes expand-light {
  10%,
  29%,
  59%,
  89% {
    transform: translate(-25%, -50%) scale(0, 0);
    border: 2px solid rgba(255, 255, 255, 0);
  }
  90%,
  20%,
  50% {
    transform: translate(-25%, -50%) scale(1, 1);
  }
  95%,
  96%,
  26%,
  27%,
  56%,
  57% {
    transform: translate(-25%, -50%) scale(2, 2);
    border: 2px solid rgba(255, 255, 255, 0.5);
  }
  0%,
  28%,
  58%,
  100% {
    transform: translate(-25%, -50%) scale(2.5, 2.5);
    border: 2px solid rgba(255, 255, 255, 0.2);
  }
}
@keyframes dance-fire {
  59%,
  89% {
    left: 40%;
    width: 0px;
    height: 0px;
  }
  90%,
  0%,
  7%,
  15%,
  23%,
  31%,
  39%,
  47%,
  55% {
    left: 40.8%;
    width: 16px;
    height: 20px;
    background: #ffc107;
  }
  94%,
  3%,
  11%,
  19%,
  27%,
  35%,
  43%,
  51%,
  58% {
    left: 41.2%;
    width: 16px;
    height: 20px;
    background: #ff9800;
  }
}
@keyframes changeto-lower {
  0%,
  70%,
  90% {
    padding: 0px;
    display: inline-block;
    border-radius: 100%;
    background: rgb(33, 50, 123);
    border-width: 0 0 0 0;
    border: 0px solid rgb(33, 50, 123);
    transform: translate(-90%, 0%);
  }
  71%,
  89% {
    background: none;
    border: solid rgb(33, 50, 123);
    border-radius: 0px;
    border-width: 0 2px 2px 0;
    display: inline-block;
    padding: 1px;
    float: left;
    transform-origin: bottom left;
    transform: rotate(-45deg) translate(-50%, -65%);
    -webkit-transform: rotate(-45deg) translate(-50%, -65%);
  }
}
@keyframes changeto-greater {
  0%,
  70%,
  90% {
    top: 50%;
    padding: 0px;
    display: inline-block;
    border-radius: 100%;
    background: rgb(33, 50, 123);
    border-width: 0 0 0 0;
    border: 0px solid rgb(33, 50, 123);
    transform: translate(-80%, 0%);
  }
  71%,
  89% {
    top: 30%;
    background: none;
    border: solid rgb(33, 50, 123);
    border-radius: 0px;
    border-width: 0 2px 2px 0;
    display: inline-block;
    padding: 1px;
    float: left;
    transform-origin: bottom left;
    transform: rotate(135deg) translate(-80%, 20%);
    -webkit-transform: rotate(135deg) translate(-80%, 20%);
  }
}

.animation-section {
    margin-top: 3rem; /* ou la valeur souhaitée */
    margin-bottom: 2rem;
}

#student-info.hidden {
    display: none !important;
}

</style>
@endsection