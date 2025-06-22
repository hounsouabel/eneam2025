@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   Réclamations Étudiantes
@endsection

@section('top-image')
<style>
    .haut {
        background-image: url(' {{ asset('images/img_bolore2.jpg') }} ');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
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

    {{-- Student Info --}}
    @if(!empty($etudiant))
    <div id="student-info" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-4 bg-gray-50 p-2 sm:p-4 rounded-lg mt-2 sm:mt-4 border border-gray-200">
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

    {{-- Reclamation Form --}}
    <div id="reclamation-form" class="bg-white rounded-lg shadow-sm p-6 mb-6 border border-gray-100">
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
                    <div>
                        <label class="block text-black text-sm font-semibold mb-1">Commentaire</label>
                        <textarea class="w-full border border-gray-300 rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu focus:border-transparent" rows="1" placeholder="Commentaire (optionnel)"></textarea>
                    </div>
                </div>
                <div class="mt-4 text-right">
                    <button class="remove-reclamation bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg text-sm shadow-sm hover:shadow-md">Supprimer</button>
                </div>
            </div>
        </div>

        <div class="flex flex-row justify-between gap-4 mt-8">
            <button id="add-reclamation" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg">Ajouter une réclamation</button>
            <button id="preview-reclamations" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-lg shadow-lg hover:shadow-lg">Suivant</button>
        </div>
    </div>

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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const { jsPDF } = window.jspdf;
    const deliberationId = {{ $deliberation_id ?? 'null' }};

    // Charger les matières
    function chargerMatieres() {
        if (!deliberationId) return;
        fetch(`/api/gestionreclamation/ecues-par-deliberation/${deliberationId}`)
            .then(res => res.json())
            .then(data => {
                const select = document.querySelectorAll('.matiere-select');
                select.forEach(sel => {
                    sel.innerHTML = '<option value="">Sélectionnez une matière</option>';
                    if (data.success) {
                        data.ecues.forEach(ecue => {
                            sel.innerHTML += `<option value="${ecue}">${ecue}</option>`;
                        });
                    }
                });
            });
    }
    chargerMatieres();

    // Pré-remplir les infos étudiant si déjà connecté
    @if(!empty($etudiant))
        const studentName = document.getElementById('student-name');
        if (studentName) studentName.textContent = "{{ $etudiant->nom }}";
        const studentFirstname = document.getElementById('student-firstname');
        if (studentFirstname) studentFirstname.textContent = "{{ $etudiant->prenoms }}";
        const studentMajor = document.getElementById('student-major');
        if (studentMajor) studentMajor.textContent = "{{ is_object($etudiant->classe) ? ($etudiant->classe->nom ?? '') : (is_array($etudiant->classe) ? ($etudiant->classe['nom'] ?? '') : $etudiant->classe) }}";
        const studentMatricule = document.getElementById('student-matricule');
        if (studentMatricule) studentMatricule.textContent = "{{ $etudiant->matricule }}";
        const etudiantId = document.getElementById('etudiant_id');
        if (etudiantId) etudiantId.value = "{{ $etudiant->id }}";
        const classe = document.getElementById('classe');
        if (classe) classe.value = "{{ is_object($etudiant->classe) ? ($etudiant->classe->nom ?? '') : (is_array($etudiant->classe) ? ($etudiant->classe['nom'] ?? '') : $etudiant->classe) }}";
        const classeId = document.getElementById('classe_id');
        if (classeId) classeId.value = "{{ $etudiant->classe_id }}";
        const matricule = document.getElementById('matricule');
        if (matricule) matricule.value = "{{ $etudiant->matricule }}";
        const studentInfo = document.getElementById('student-info');
        if (studentInfo) studentInfo.classList.remove('hidden');
        const reclamationForm = document.getElementById('reclamation-form');
        if (reclamationForm) reclamationForm.classList.remove('hidden');
    @endif

    // Gestion des motifs "Autre"
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('motif-select')) {
            const container = e.target.closest('.space-y-4').querySelector('.autre-motif-container');
            if (e.target.value === 'Autre') {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }
    });

    // Ajout d'une nouvelle réclamation
    const addButton = document.getElementById('add-reclamation');
    if (addButton) {
        addButton.addEventListener('click', function() {
            const container = document.getElementById('reclamations-container');
            const newItem = document.querySelector('.reclamation-item').cloneNode(true);

            newItem.querySelector('.matiere-select').value = '';
            newItem.querySelector('.motif-select').value = '';
            newItem.querySelector('.autre-motif-container').classList.add('hidden');
            newItem.querySelector('.autre-motif-container input').value = '';
            newItem.querySelector('textarea').value = '';

            container.appendChild(newItem);

            newItem.style.opacity = '0';
            newItem.style.transform = 'translateY(20px)';
            setTimeout(() => {
                newItem.style.opacity = '1';
                newItem.style.transform = 'translateY(0)';
                newItem.style.transition = 'all 0.3s ease';
            }, 10);

            setTimeout(() => {
                newItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        });
    }

    // Suppression d'une réclamation
    document.addEventListener('click', function(e) {
        const removeBtn = e.target.closest('.remove-reclamation');
        if (removeBtn) {
            const item = removeBtn.closest('.reclamation-item');
            const items = document.querySelectorAll('.reclamation-item');

            if (items.length > 1) {
                item.style.transform = 'translateX(100%)';
                item.style.opacity = '0';
                item.style.transition = 'all 0.3s ease';

                setTimeout(() => {
                    item.remove();
                }, 300);
            } else {
                item.classList.add('animate-shake');
                setTimeout(() => {
                    item.classList.remove('animate-shake');
                }, 500);
                alert('Vous devez avoir au moins une réclamation.');
            }
        }
    });

    // Génération du PDF (accepte codeSuivi en paramètre)
    function generatePDF(studentInfo, reclamations, codeSuivi = null) {
        const doc = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'a4'
        });

        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text("École Nationale d'Économie Appliquée et de Management", 105, 15, { align: 'center' });
        doc.setFontSize(8);
        doc.text("Université d'Abomey-Calavi, Bénin", 105, 20, { align: 'center' });

        doc.setFontSize(18);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(40);
        doc.text("RÉCLAMATION ACADÉMIQUE", 105, 30, { align: 'center' });

        doc.setDrawColor(59, 130, 246);
        doc.setLineWidth(0.5);
        doc.line(20, 35, 190, 35);

        doc.setFontSize(12);
        doc.setFont('helvetica', 'bold');
        doc.text("INFORMATIONS DE L'ÉTUDIANT", 20, 45);

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(12);
        doc.text(`Matricule: ${document.getElementById('student-matricule').textContent}`, 20, 75);
        doc.text(`Nom: ${studentInfo.name}`, 20, 55);
        doc.text(`Prénom(s): ${studentInfo.firstname}`, 20, 65);
        doc.text(`Filière: ${studentInfo.major}`, 20, 85);

        doc.setFontSize(12);
        doc.setFont('helvetica', 'bold');
        doc.text("DÉTAIL DES RÉCLAMATIONS", 20, 120);

        const data = reclamations.map((reclamation, index) => [
            index + 1,
            reclamation.matiere,
            reclamation.motif,
            reclamation.commentaire || 'Aucun commentaire'
        ]);

        doc.autoTable({
            startY: 130,
            head: [['N°', 'Matière', 'Motif de réclamation', 'Commentaire']],
            body: data,
            theme: 'grid',
            tableWidth: 'auto',
            headStyles: {
                fillColor: [243, 244, 246], // gris clair #F3F4F6
                textColor: [40, 40, 40],    // texte gris foncé
                fontStyle: 'bold',
                halign: 'center'
            },
            bodyStyles: { /* ... */ },
            alternateRowStyles: { /* ... */ },
            columnStyles: {
                0: { halign: 'center' }
            },
            styles: {
                fontSize: 9,
                cellPadding: 3,
                overflow: 'linebreak'
            }
        });

        const date = new Date().toLocaleDateString('fr-FR', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        const codeSuiviText = `Code de suivi : ${codeSuivi || '-'}`;
        const codeSuiviY = doc.lastAutoTable.finalY + 10;

        // Fond gris clair sous le code de suivi
        doc.setFillColor(243, 244, 246); // #F3F4F6
        doc.rect(15, codeSuiviY - 6, 180, 10, 'F');

        // Texte du code de suivi
        doc.setFontSize(12);
        doc.setTextColor(40);
        doc.text(codeSuiviText, 20, codeSuiviY);

        // Ensuite la date et signatures
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
        doc.text(`Fait à Cotonou, le ${date}`, 20, codeSuiviY + 20);

        doc.text("Signature de l'étudiant", 140, codeSuiviY + 30);
        doc.line(140, codeSuiviY + 32, 180, codeSuiviY + 32);

        doc.setFontSize(8);
doc.setTextColor(150);
doc.text("Cachet et signature du service des affaires académiques", 105, codeSuiviY + 45, { align: 'center' });

doc.setFontSize(8);
doc.setTextColor(100);
doc.text("ENEAM - Service des Affaires Académiques", 105, 287, { align: 'center' });
doc.text(`Page 1/1 - Généré le ${new Date().toLocaleString('fr-FR')}`, 105, 292, { align: 'center' });

        return doc;
    }

    // 1. Sur "Suivant" : juste afficher le PDF récapitulatif (pas d'enregistrement)
    const previewButton = document.getElementById('preview-reclamations');
    if (previewButton) {
        previewButton.addEventListener('click', function() {
            const reclamations = [];
            const items = document.querySelectorAll('.reclamation-item');
            let isValid = true;

            items.forEach((item) => {
                const matiere = item.querySelector('.matiere-select').value;
                const motif = item.querySelector('.motif-select').value;
                const autreMotif = motif === 'Autre' ? item.querySelector('.autre-motif-container input').value : '';
                const commentaire = item.querySelector('textarea').value;

                if (!matiere || !motif || (motif === 'Autre' && !autreMotif)) {
                    isValid = false;
                    item.classList.add('border-red-500', 'border-2');
                    setTimeout(() => {
                        item.classList.remove('border-red-500', 'border-2');
                    }, 2000);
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

            // Génère le PDF SANS code de suivi (juste pour aperçu)
            const studentInfo = {
                name: document.getElementById('student-name').textContent,
                firstname: document.getElementById('student-firstname').textContent,
                major: document.getElementById('classe').value,
            };
            const pdfDoc = generatePDF(studentInfo, reclamations, null);
            window.generatedPDF = pdfDoc;

            document.getElementById('reclamation-form').classList.add('hidden');
            document.getElementById('summary-page').classList.remove('hidden');

            const pdfViewer = document.getElementById('pdf-viewer');
            const pdfDataUri = pdfDoc.output('datauristring');
            pdfViewer.innerHTML = `<embed src="${pdfDataUri}" type="application/pdf" width="100%" height="100%" style="border: none;">`;

            setTimeout(() => {
                document.getElementById('summary-page').scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }, 100);
        });
    }

    // 2. Sur "Enregistrer et télécharger" : envoie les données au serveur, puis génère le PDF AVEC code de suivi
    const downloadButton = document.getElementById('download-pdf');
    if (downloadButton) {
        downloadButton.addEventListener('click', function() {
            document.getElementById('confirmation-modal').classList.remove('hidden');
        });
    }

    const confirmModal = document.getElementById('confirm-modal');
    if (confirmModal) {
        confirmModal.addEventListener('click', function() {
            // Récupère les données à envoyer
            const reclamations = [];
            const items = document.querySelectorAll('.reclamation-item');
            items.forEach((item) => {
                const matiere = item.querySelector('.matiere-select').value;
                const motif = item.querySelector('.motif-select').value;
                const autreMotif = motif === 'Autre' ? item.querySelector('.autre-motif-container input').value : '';
                const commentaire = item.querySelector('textarea').value;
                reclamations.push({
                    matiere,
                    motif: motif === 'Autre' ? autreMotif : motif,
                    commentaire
                });
            });

            const data = {
                nom: document.getElementById('student-name').textContent,
                prenom: document.getElementById('student-firstname').textContent,
                matricule: document.getElementById('matricule').value,
                classe: document.getElementById('classe').value,
                classe_id: document.getElementById('classe_id').value,
                etudiant_id: document.getElementById('etudiant_id').value,
                reclamations: reclamations
            };

            fetch('/api/gestionreclamation/enregistrer-reclamations', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(async res => {
                if (!res.ok) {
                    const error = await res.json().catch(() => ({}));
                    alert(error.message || "Erreur lors de l'enregistrement.");
                    throw new Error(error.message || "Erreur lors de l'enregistrement.");
                }
                return res.json();
            })
            .then(response => {
                if (response.success) {
                    // Génère le PDF AVEC code de suivi
                    const studentInfo = {
                        name: data.nom,
                        firstname: data.prenom,
                        major: data.classe,
                    };
                    const codeSuivi = response.data.code_suivi;
                    const pdfDoc = generatePDF(studentInfo, reclamations, codeSuivi);
                    pdfDoc.save('Recapitulatif_Reclamation.pdf');
                    document.getElementById('confirmation-modal').classList.add('hidden');
                    document.getElementById('back-to-form').style.display = 'none';
                    document.getElementById('download-pdf').style.display = 'none';
                    document.getElementById('success-modal').classList.remove('hidden');
                    let showQuittance = false;
                    const items = document.querySelectorAll('.reclamation-item');
                    items.forEach(item => {
                        const motif = item.querySelector('.motif-select').value;
                        if (motif === "L'effort fourni ne reflète pas la note obtenue") {
                            showQuittance = true;
                        }
                    });
                    const extraMsg = document.getElementById('success-extra-message');
                    if (showQuittance) {
                        extraMsg.innerHTML = `
                            <span class="font-semibold text-red-600">Important :</span>
                            Merci de déposer le formulaire de réclamation <b>accompagné de la quittance de paiement</b> (2000 F CFA au Trésor Public sur le compte de l'ENEAM) auprès du service examen.
                        `;
                    } else {
                        extraMsg.innerHTML = `
                            Merci de déposer le formulaire de réclamation auprès du service examen.
                        `;
                    }
                    document.getElementById('success-modal').classList.remove('hidden');
                } else {
                    alert('Erreur lors de l\'enregistrement.');
                }
            })
            .catch(() => {
                alert('Erreur lors de l\'enregistrement (réseau ou serveur).');
            });
        });
    }

    const cancelModal = document.getElementById('cancel-modal-btn');
    if (cancelModal) {
        cancelModal.addEventListener('click', function() {
            document.getElementById('confirmation-modal').classList.add('hidden');
        });
    }

    const backButton = document.getElementById('back-to-form');
    if (backButton) {
        backButton.addEventListener('click', function() {
            document.getElementById('summary-page').classList.add('hidden');
            document.getElementById('reclamation-form').classList.remove('hidden');

            setTimeout(() => {
                document.getElementById('reclamation-form').scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }, 100);
        });
    }

    // Recherche matricule
    const searchMatriculeBtn = document.getElementById('search-matricule');
    if (searchMatriculeBtn) {
        searchMatriculeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const matricule = document.getElementById('matricule').value.trim();
            if (!matricule) return alert('Veuillez entrer un numéro de matricule');

            fetch(`/api/gestionreclamation/etudiant-by-matricule/${encodeURIComponent(matricule)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.found) {
                        const studentName = document.getElementById('student-name');
                        if (studentName) studentName.textContent = data.nom;
                        const studentFirstname = document.getElementById('student-firstname');
                        if (studentFirstname) studentFirstname.textContent = data.prenoms;
                        const studentMajor = document.getElementById('student-major');
                        if (studentMajor) studentMajor.textContent = data.classe;
                        const studentMatricule = document.getElementById('student-matricule');
                        if (studentMatricule) studentMatricule.textContent = data.matricule;
                        const etudiantId = document.getElementById('etudiant_id');
                        if (etudiantId) etudiantId.value = data.etudiant_id;
                        const classe = document.getElementById('classe');
                        if (classe) classe.value = data.classe;
                        const classeId = document.getElementById('classe_id');
                        if (classeId) classeId.value = data.classe_id;
                        const matriculeInput = document.getElementById('matricule');
                        if (matriculeInput) matriculeInput.value = data.matricule;
                        const studentInfo = document.getElementById('student-info');
                        if (studentInfo) studentInfo.classList.remove('hidden');
                        const reclamationForm = document.getElementById('reclamation-form');
                        if (reclamationForm) reclamationForm.classList.remove('hidden');
                    } else {
                        const studentName = document.getElementById('student-name');
                        if (studentName) studentName.textContent = '-';
                        const studentFirstname = document.getElementById('student-firstname');
                        if (studentFirstname) studentFirstname.textContent = '-';
                        const studentMajor = document.getElementById('student-major');
                        if (studentMajor) studentMajor.textContent = '-';
                        const studentMatricule = document.getElementById('student-matricule');
                        if (studentMatricule) studentMatricule.textContent = '-';
                        const etudiantId = document.getElementById('etudiant_id');
                        if (etudiantId) etudiantId.value = '';
                        const classe = document.getElementById('classe');
                        if (classe) classe.value = '';
                        const classeId = document.getElementById('classe_id');
                        if (classeId) classeId.value = '';
                        const studentInfo = document.getElementById('student-info');
                        if (studentInfo) studentInfo.classList.add('hidden');
                        const reclamationForm = document.getElementById('reclamation-form');
                        if (reclamationForm) reclamationForm.classList.add('hidden');
                        alert("Matricule non trouvé !");
                    }
                })
                .catch(() => {
                    alert("Erreur lors de la recherche. Vérifiez la connexion ou contactez l'administrateur.");
                });
        });
    }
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
</style>
@endsection