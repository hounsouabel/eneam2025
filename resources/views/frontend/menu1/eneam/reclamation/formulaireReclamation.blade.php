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
</style>'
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
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h4 class="text-lg font-bold mb-4 text-bleu">Identification de l'étudiant</h4>
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2" for="matricule">
            Numéro de Matricule
        </label>
        <div class="flex flex-row items-center gap-2 w-full">
            <input class="flex-1 min-w-0 shadow appearance-none border rounded-lg py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-bleu"
                   id="matricule"
                   type="text"
                   placeholder="Entrez votre numéro de matricule">
            <button class="bg-bleu hover:bg-blue-700 text-white font-bold py-3 px-4 sm:px-6 rounded-lg focus:outline-none focus:shadow-outline transition-colors flex items-center justify-center gap-2"
                    id="search-matricule">
                <i class="fas fa-search"></i>
                <span class="hidden sm:inline">Rechercher</span>
            </button>
        </div>
        <input type="hidden" name="etudiant_id" id="etudiant_id">
        <input type="hidden" name="classe" id="classe">
    </div>
</div>
@endif

{{-- Infos étudiant --}}
@if(!empty($etudiant))
    <div id="student-info" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg mt-4">
        <div>
            <label class="block text-gray-600 text-sm font-semibold mb-1">Nom</label>
            <p id="student-name" class="text-gray-900 font-medium">{{ $etudiant->nom }}</p>
        </div>
        <div>
            <label class="block text-gray-600 text-sm font-semibold mb-1">Prénom(s)</label>
            <p id="student-firstname" class="text-gray-900 font-medium">{{ $etudiant->prenoms }}</p>
        </div>
        <div>
            <label class="block text-gray-600 text-sm font-semibold mb-1">Filière/Niveau/Groupe(Actuelle)</label>
            <p id="student-major" class="text-gray-900 font-medium">{{ $etudiant->classe->nom }}</p>
        </div>
        <input type="hidden" name="etudiant_id" id="etudiant_id" value="{{ $etudiant->id }}">
        <input type="hidden" name="classe" id="classe" value="{{ $etudiant->classe->nom }}">
        <input type="hidden" name="classe_id" id="classe_id" value="{{ $etudiant->classe_id }}">
        <input type="hidden" name="matricule" id="matricule" value="{{ $etudiant->matricule }}">
    </div>
@endif

    {{-- Formulaire de réclamation --}}
    <div id="reclamation-form" class="hidden bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="p-6">
            <h4 class="text-lg font-bold mb-4 text-bleu">Détails des réclamations</h4>
            
            <div id="reclamations-container" class="space-y-4">
                <div class="reclamation-item border border-gray-200 rounded-lg p-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="col-span-1">
                            <label class="block text-gray-600 text-sm font-semibold mb-1">Matière</label>
                            <select id="matiere-select" class="matiere-select w-full border rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu">
                                <option value="">Sélectionnez une matière</option>
                            </select>
                        </div>
                        <div class="col-span-1">
                            <label class="block text-gray-600 text-sm font-semibold mb-1">Motif</label>
                            <select class="motif-select w-full border rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu">
                                <option value="">Sélectionnez un motif</option>
                                <option value="Note manquante">L'effort fourni ne reflète pas la note obtenue</option>
                                <option value="Erreur de calcul">Ma note de TP n'a pas été prise en compte</option>
                                <option value="Copie non corrigée">Ma note de contrôle continu n'a pas été prise en compte</option>
                                <option value="Absence injustifiée">Certaines évaluations n'ont pas été prises en compte</option>
                                <option value="Problème de présence">La matière n'a pas été prise en compte</option>
                                <option value="Différence avec le corrigé">J'avais déjà validé cette matière</option>
                                <option value="Incompréhension de la correction">Mon nom est sur la liste mais mes résultats sont voilés</option>
                                <option value="Problème d'examen">Mon nom n'est pas sur la liste</option>
                                <option value="Autre">Autres</option>
                            </select>
                            <div class="autre-motif-container hidden mt-2">
                                <input type="text" class="w-full border rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu" placeholder="Précisez votre motif">
                            </div>
                        </div>
                        <div class="col-span-1 sm:col-span-2 lg:col-span-1">
                            <label class="block text-gray-600 text-sm font-semibold mb-1">Commentaire</label>
                            <textarea class="w-full border rounded-lg py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-bleu" rows="3" placeholder="Commentaire (optionnel)"></textarea>
                        </div>
                        <div class="col-span-1 sm:col-span-2 lg:col-span-1 flex items-end">
                            <div class="flex gap-2">
                                <button class="edit-reclamation bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-3 rounded-lg text-sm transition-colors">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="remove-reclamation bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-3 rounded-lg text-sm transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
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
            <button id="download-pdf" class="bg-bleu hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg">Télécharger PDF</button>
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
            <div class="flex gap-4 w-full">
                <button id="cancel-modal" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded transition-colors">
                    Annuler
                </button>
                <button id="confirm-modal" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded transition-colors">
                    Confirmer
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de succès -->
    <div id="success-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl border border-gray-200 w-80 flex flex-col items-center">
            <!-- Icône de succès en vert -->
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            
            <!-- Titre et message -->
            <h3 class="text-lg font-bold text-gray-800 mb-2">Succès !</h3>
            <p class="text-gray-600 text-center mb-6">Votre réclamation a été enregistrée avec succès.</p>
            
            <!-- Bouton de fermeture -->
            <button id="close-success-modal" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded transition-colors">
                Fermer
            </button>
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
        const etudiantId = document.getElementById('etudiant_id');
        if (etudiantId) etudiantId.value = "{{ $etudiant->id }}";
        const classe = document.getElementById('classe');
        if (classe) classe.value = "{{ is_object($etudiant->classe) ? ($etudiant->classe->nom ?? '') : (is_array($etudiant->classe) ? ($etudiant->classe['nom'] ?? '') : $etudiant->classe) }}";
        const matricule = document.getElementById('matricule');
        if (matricule) matricule.value = "{{ $etudiant->matricule }}";
        const studentInfo = document.getElementById('student-info');
        if (studentInfo) studentInfo.classList.remove('hidden');
        const reclamationForm = document.getElementById('reclamation-form');
        if (reclamationForm) reclamationForm.classList.remove('hidden');
    @endif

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
    const addReclamationBtn = document.getElementById('add-reclamation');
    if (addReclamationBtn) {
        addReclamationBtn.addEventListener('click', function() {
            const container = document.getElementById('reclamations-container');
            const newItem = document.querySelector('.reclamation-item').cloneNode(true);

            // Réinitialiser les valeurs
            newItem.querySelector('.matiere-select').value = '';
            newItem.querySelector('.motif-select').value = '';
            newItem.querySelector('.autre-motif-container').classList.add('hidden');
            newItem.querySelector('.autre-motif-container input').value = '';
            newItem.querySelector('textarea').value = '';

            container.appendChild(newItem);

            setTimeout(() => {
                newItem.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }, 100);
        });
    }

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


    // Modification d'une réclamation
    document.addEventListener('click', function(e) {
        const editBtn = e.target.closest('.edit-reclamation');
        if(editBtn) {
            const item = editBtn.closest('.reclamation-item');
            const matiere = item.querySelector('.matiere-select');
            const motif = item.querySelector('.motif-select');
            const autreMotif = item.querySelector('.autre-motif-container input');
            const commentaire = item.querySelector('textarea');

            matiere.disabled = false;
            motif.disabled = false;
            autreMotif.disabled = false;
            commentaire.disabled = false;

            item.classList.add('bg-yellow-50');
            setTimeout(() => {
                item.classList.remove('bg-yellow-50');
            }, 2000);
        }
    });

    // Génération du PDF
    function generatePDF(studentInfo, reclamations) {
        const doc = new jsPDF();

        doc.setFillColor(59, 130, 246);
        doc.rect(0, 0, 210, 20, 'F');
        doc.setFont('Helvetica', 'bold');
        doc.setFontSize(18);
        doc.setTextColor(255, 255, 255);
        doc.text("Réclamation Académique", 105, 12, { align: 'center' });

        doc.setFontSize(10);
        doc.setTextColor(100, 100, 100);
        doc.text(`Généré le: ${new Date().toLocaleString('fr-FR')}`, 105, 25, { align: 'center' });

        doc.setDrawColor(59, 130, 246);
        doc.setLineWidth(0.5);
        doc.line(20, 30, 190, 30);

        doc.setFont('Helvetica', 'bold');
        doc.setFontSize(14);
        doc.setTextColor(40, 40, 40);
        doc.text("Informations de l'Étudiant", 20, 40);

        doc.setFont('Helvetica', 'normal');
        doc.setFontSize(10);
        const studentDetails = [
            `Nom: ${studentInfo.name}`,
            `Prénom(s): ${studentInfo.firstname}`,
            `Filière: ${studentInfo.major}`,
            `Date de délibération: ${studentInfo.date_delibaration}`,
            `Date de demande: ${studentInfo.date_demande}`,
            `Matricule: ${document.getElementById('matricule').value}`,
            `Note avant réclamation: ${studentInfo.note_avant ?? ''}` // Ajoute cette ligne
        ];

        studentDetails.forEach((detail, index) => {
            doc.text(detail, 20, 50 + (index * 8));
        });

        doc.setFont('Helvetica', 'bold');
        doc.setFontSize(14);
        doc.text("Détails des Réclamations", 20, 100);

        // Préparation des données pour le tableau
        const data = reclamations.map((reclamation, index) => [
            index + 1,
            reclamation.matiere,
            reclamation.motif,
            reclamation.commentaire || 'Aucun commentaire'
        ]);

        // Utiliser autoWidth pour éviter l'erreur de largeur
        doc.autoTable({
            startY: 130,
            head: [['N°', 'Matière', 'Motif de réclamation', 'Commentaire']],
            body: data,
            theme: 'grid',
            headStyles: {
                fillColor: [255, 255, 255],
                textColor: [0, 0, 0],
                fontStyle: 'bold',
                halign: 'center',
                lineWidth: 0.1,
                lineColor: [0, 0, 0]
            },
            bodyStyles: {
                fillColor: [255, 255, 255],
                textColor: [0, 0, 0],
                lineWidth: 0.1,
                lineColor: [0, 0, 0]
            },
            alternateRowStyles: {
                fillColor: [245, 245, 245]
            },
            // Supprimer columnStyles pour laisser autoTable gérer la largeur
            margin: { top: 105 },
            styles: {
                fontSize: 9,
                cellPadding: 3,
                overflow: 'linebreak'
            }
        });

        const pageCount = doc.internal.getNumberOfPages();
        for(let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFillColor(245, 245, 245);
            doc.rect(0, 277, 210, 20, 'F');
            doc.setFontSize(8);
            doc.setTextColor(100);
            doc.text(`Page ${i} sur ${pageCount} | Réclamation Académique`, 105, 287, { align: 'center' });
        }

        return doc;
    }

// Enregistrement des réclamations et génération PDF + ENREGISTREMENT EN BASE
const saveReclamationsBtn = document.getElementById('save-reclamations');
if (saveReclamationsBtn) {
    saveReclamationsBtn.addEventListener('click', function(e) {
        e.preventDefault(); // Empêche tout submit ou rechargement

        const reclamations = [];
        const items = document.querySelectorAll('.reclamation-item');
        let isValid = true;

        // Validation et collecte des données
        items.forEach((item) => {
            const matiere = item.querySelector('.matiere-select').value;
            const motif = item.querySelector('.motif-select').value;
            const autreMotif = motif === 'Autre' ? item.querySelector('.autre-motif-container input').value : '';
            const commentaire = item.querySelector('textarea').value;

            if(!matiere || !motif || (motif === 'Autre' && !autreMotif)) {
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


        if(!isValid) {
            alert('Veuillez remplir tous les champs obligatoires pour chaque réclamation.');
            return;
        }

        // Concaténation des champs pour l'enregistrement
        const matieres = reclamations.map(r => r.matiere).join(', ');
        const motifs = reclamations.map(r => r.motif).join(', ');
        const commentaires = reclamations.map(r => r.commentaire || '').join(', ');

        // Préparation des données à envoyer
        const data = {
            nom: document.getElementById('student-name').textContent,
            prenom: document.getElementById('student-firstname').textContent,
            matricule: document.getElementById('matricule').value,
            classe: document.getElementById('classe').value,
            classe_id: document.getElementById('classe_id').value,
            etudiant_id: document.getElementById('etudiant_id').value,
            matieres: matieres,
            motifs: motifs,
            commentaires: commentaires
        };

        // Envoi AJAX en POST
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
                // Affiche le message d'erreur Laravel si disponible
                const error = await res.json().catch(() => ({}));
                alert(error.message || "Erreur lors de l'enregistrement.");
                throw new Error(error.message || "Erreur lors de l'enregistrement.");
            }
            return res.json();
        })
        .then(response => {
            if(response.success) {
                // Génération du PDF
                const studentInfo = {
                    name: data.nom,
                    firstname: data.prenom,
                    major: data.classe,
                    date_delibaration: data.date_delibaration, 
                    date_demande: '', 
                    note_avant: response.data.note_avant ?? '', 
                };
                const pdfDoc = generatePDF(studentInfo, reclamations);
                window.generatedPDF = pdfDoc;
                document.getElementById('success-modal').classList.remove('hidden');
            } else {
                alert('Erreur lors de l\'enregistrement.');
            }
        })
        .catch(() => {
            // Erreur réseau ou serveur
            alert('Erreur lors de l\'enregistrement (réseau ou serveur).');
        });
    });
}

    // Gestion du modal PDF
    const downloadPdfBtn = document.getElementById('download-pdf');
    if (downloadPdfBtn) {
        downloadPdfBtn.addEventListener('click', function() {
            window.generatedPDF.save('reclamation_' + document.getElementById('matricule').value + '.pdf');
            document.getElementById('success-modal').classList.add('hidden');
        });
    }

    const printPdfBtn = document.getElementById('print-pdf');
    if (printPdfBtn) {
        printPdfBtn.addEventListener('click', function() {
            const pdfData = window.generatedPDF.output('datauristring');
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            iframe.src = pdfData;
            document.body.appendChild(iframe);
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
            document.getElementById('success-modal').classList.add('hidden');
        });
    }

    // Fermeture du modal en cliquant à l'extérieur
    const successModal = document.getElementById('success-modal');
    if (successModal) {
        successModal.addEventListener('click', function(e) {
            if(e.target === this) {
                this.classList.add('hidden');
            }
        });
    }

    // Recherche matricule (pour accès manuel)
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
                        const etudiantId = document.getElementById('etudiant_id');
                        if (etudiantId) etudiantId.value = data.etudiant_id;
                        const classe = document.getElementById('classe');
                        if (classe) classe.value = data.classe;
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
                        const etudiantId = document.getElementById('etudiant_id');
                        if (etudiantId) etudiantId.value = '';
                        const classe = document.getElementById('classe');
                        if (classe) classe.value = '';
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

    /* Styles pour les modals */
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
    
    /* Animation lorsque le modal apparaît */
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

    /* Z-index pour s'assurer que les modals sont au-dessus de tout */
    .z-50 {
        z-index: 50;
    }
</style>
@endsection