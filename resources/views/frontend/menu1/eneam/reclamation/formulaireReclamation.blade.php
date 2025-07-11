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
                </div>
                <div class="mt-4 text-right">
                    <button class="remove-reclamation bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg text-sm shadow-sm hover:shadow-md">Supprimer</button>
                </div>
            </div>
            <div class="flex flex-row justify-between gap-4 mt-8">
                <button id="add-reclamation" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg">Ajouter une réclamation</button>
                <button id="preview-reclamations" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-lg shadow-lg hover:shadow-lg">Suivant</button>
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
    const { jsPDF } = window.jspdf;
    const deliberationId = {{ $deliberation_id ?? 'null' }};

    // Fonction pour charger les matières
    function chargerMatieres() {
        if (!deliberationId) {
            console.warn('Aucun ID de délibération disponible');
            return;
        }
        
        fetch(`/api/gestionreclamation/ecues-par-deliberation/${deliberationId}`)
            .then(res => {
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                console.log('Matières reçues:', data);
                const selects = document.querySelectorAll('.matiere-select');
                
                selects.forEach(sel => {
                    sel.innerHTML = '<option value="">Sélectionnez une matière</option>';
                    if (data.success && data.ecues && Array.isArray(data.ecues)) {
                        data.ecues.forEach(ecue => {
                            sel.innerHTML += `<option value="${ecue}">${ecue}</option>`;
                        });
                    } else {
                        console.warn('Aucune matière trouvée ou format de données incorrect');
                    }
                });
            })
            .catch(error => {
                console.error('Erreur lors du chargement des matières:', error);
            });
    }

    // Charger les matières au démarrage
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

    // Fonction de génération du PDF
    function generatePDF(studentInfo, reclamations, qrCodeData = null) {
        const doc = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'a4'
        });

        const LOGO_ENEAM_BASE64 = "data:image/png;base64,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";
        const LOGO_UAC_BASE64 = 'data:image/png;base64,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';

        doc.addImage(LOGO_ENEAM_BASE64, 'PNG', 17, 8, 25, 25);
        doc.addImage(LOGO_UAC_BASE64, 'PNG', 168, 8, 25, 25);

        // En-tête du document
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text("École Nationale d'Économie Appliquée et de Management", 105, 15, { align: 'center' });
        doc.setFontSize(8);
        doc.text("Université d'Abomey-Calavi, Bénin", 105, 20, { align: 'center' });

        // Titre principal
        doc.setFontSize(18);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(40);
        doc.text("RÉCLAMATION ACADÉMIQUE", 105, 35, { align: 'center' });

        // Ligne de séparation
        doc.setDrawColor(59, 130, 246);
        doc.setLineWidth(0.5);
        doc.line(20, 40, 190, 40);

        // Section informations étudiant
        doc.setFontSize(12);
        doc.setFont('helvetica', 'bold');
        doc.text("INFORMATIONS DE L'ÉTUDIANT", 20, 50);

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(10);
        doc.text(`Nom: ${studentInfo.name}`, 20, 60);
        doc.text(`Prénom(s): ${studentInfo.firstname}`, 20, 65);
        doc.text(`Matricule: ${document.getElementById('student-matricule') ? document.getElementById('student-matricule').textContent : ''}`, 20, 70);
        doc.text(`Filière: ${studentInfo.major}`, 20, 75);

        // Section réclamations
        doc.setFontSize(12);
        doc.setFont('helvetica', 'bold');
        doc.text("DÉTAIL DES RÉCLAMATIONS", 20, 90);

        // Tableau des réclamations
        const tableData = reclamations.map((reclamation, index) => {
            const matiere = reclamation.matiere.length > 25 ?
                reclamation.matiere.substring(0, 25) + '...' :
                reclamation.matiere;
    
            const motif = reclamation.motif.length > 35 ? 
                reclamation.motif.substring(0, 35) + '...' : 
                reclamation.motif;
    
            const commentaire = reclamation.commentaire ? 
                (reclamation.commentaire.length > 30 ? 
                    reclamation.commentaire.substring(0, 30) + '...' : 
                    reclamation.commentaire) : 
                'Aucun commentaire';

            return [
                index + 1,
                matiere,
                motif,
                commentaire
            ];
        });

        doc.autoTable({
            startY: 95,
            head: [['N°', 'Matière', 'Motif', 'Commentaire']],
            body: tableData,
            theme: 'grid',
            headStyles: {
                fillColor: [243, 244, 246],
                textColor: [40, 40, 40],
                fontStyle: 'bold',
                halign: 'center',
                fontSize: 9
            },
            bodyStyles: {
                fontSize: 8,
                cellPadding: 2,
                valign: 'top'
            },
            alternateRowStyles: {
                fillColor: [249, 250, 251]
            },
            columnStyles: {
                0: { halign: 'center', cellWidth: 10 },
                1: { cellWidth: 45 },
                2: { cellWidth: 55 },
                3: { cellWidth: 45 }
            },
            styles: {
                fontSize: 8,
                cellPadding: 2,
                overflow: 'linebreak',
                lineColor: [200, 200, 200],
                lineWidth: 0.1
            },
            tableWidth: 'auto',
            margin: { left: 20, right: 20 },
            pageBreak: 'auto'
        });

        // Date actuelle
        const date = new Date().toLocaleDateString('fr-FR', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        

        // Position après le tableau
        const finalY = doc.lastAutoTable.finalY + 10;

// Section QR Code (seulement si qrCodeData est fourni)
if (qrCodeData) {
    // Génération du vrai QR Code sans fond blanc
    const canvas = document.createElement('canvas');
    const qr = new QRious({
        element: canvas,
        value: qrCodeData,
        size: 160, // Taille plus grande
        level: 'M',
        background: 'transparent', // Fond transparent au lieu de blanc
        foreground: 'black',
        padding: 0 // Pas de padding pour éviter les bordures blanches
    });
    
    const qrImageData = canvas.toDataURL('image/png');
    
    // Fond gris pour la section QR
    doc.setFillColor(243, 244, 246);
    doc.rect(15, finalY - 5, 180, 60, 'F'); // Hauteur augmentée pour le QR plus grand

    // Titre section QR
    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    doc.setTextColor(40);
    doc.text("SUIVI DE VOTRE RÉCLAMATION", 20, finalY + 5);

    // Instructions
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(10);
    doc.text("Scannez ce QR code pour suivre l'état de votre réclamation :", 20, finalY + 12);

    // Ajouter le QR Code 
    doc.addImage(qrImageData, 'PNG', 20, finalY + 15, 45, 45);

    // Instructions à côté du QR code (repositionnées pour le QR plus grand)
    doc.setFontSize(11);
    doc.setTextColor(60);
    doc.text("• Utilisez l'appareil photo de votre téléphone", 60, finalY + 20);
    doc.text("• Pointez vers le QR code", 60, finalY + 25);
    doc.text("• Suivez le lien qui s'affiche", 60, finalY + 30);
    doc.text("• Consultez l'état de votre réclamation", 60, finalY + 35);
    
}

// Ajustement de la position des signatures
const signatureY = qrCodeData ? finalY + 65 : finalY + 10; 

        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
        doc.text(`Fait à Cotonou, le ${date}`, 20, signatureY);

        // Signature étudiant
        doc.text("Signature de l'étudiant", 140, signatureY + 10);
        doc.line(140, signatureY + 12, 185, signatureY + 12);

        // Cachet administration
        doc.setFontSize(8);
        doc.setTextColor(150);
        doc.text("Cachet et signature du service des affaires académiques", 105, signatureY + 25, { align: 'center' });

        // Pied de page
        doc.setFontSize(8);
        doc.setTextColor(100);
        doc.text("ENEAM - Service des Affaires Académiques", 105, 285, { align: 'center' });
        doc.text(`Page 1/1 - Généré le ${new Date().toLocaleString('fr-FR')}`, 105, 290, { align: 'center' });

        return doc;
    }

    // Ajout d'une nouvelle réclamation
    const addButton = document.getElementById('add-reclamation');
    if (addButton) {
        addButton.addEventListener('click', function() {
            const container = document.getElementById('reclamations-container');
            const newItem = document.querySelector('.reclamation-item').cloneNode(true);

            // Réinitialiser les champs
            newItem.querySelector('.matiere-select').value = '';
            newItem.querySelector('.motif-select').value = '';
            newItem.querySelector('.autre-motif-container').classList.add('hidden');
            newItem.querySelector('.autre-motif-container input').value = '';
            newItem.querySelector('textarea').value = '';

            container.appendChild(newItem);
            chargerMatieres(); // Recharger les matières pour le nouveau select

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
        });
    }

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

    // Prévisualisation du PDF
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

            // Génération du PDF avec QR code pour prévisualisation
        const studentInfo = {
            name: document.getElementById('student-name').textContent,
            firstname: document.getElementById('student-firstname').textContent,
            major: document.getElementById('classe').value,
        };

        // Générer une URL QR code temporaire pour la prévisualisation
        const baseUrl = window.location.origin;
        const previewQrUrl = `${baseUrl}/suivi-reclamation/preview`;
        
        const pdfDoc = generatePDF(studentInfo, reclamations, previewQrUrl);
        window.generatedPDF = pdfDoc;

        // Affichage du PDF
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

    // Bouton de téléchargement
    const downloadButton = document.getElementById('download-pdf');
    if (downloadButton) {
        downloadButton.addEventListener('click', function() {
            document.getElementById('confirmation-modal').classList.remove('hidden');
        });
    }

    // Confirmation de téléchargement
    const confirmModal = document.getElementById('confirm-modal');
    if (confirmModal) {
        confirmModal.addEventListener('click', function() {
            // Collecte des données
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

            // Remplacez la section d'envoi au serveur par :
// Envoi au serveur
fetch('/api/gestionreclamation/enregistrer-reclamations', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
    },
    body: JSON.stringify(data)
})
.then(async res => {
    const responseText = await res.text();
    console.log('Response status:', res.status);
    console.log('Response text:', responseText);
    
    if (!res.ok) {
        let errorMessage = "Erreur lors de l'enregistrement.";
        try {
            const errorData = JSON.parse(responseText);
            errorMessage = errorData.message || errorMessage;
        } catch (e) {
            console.error('Erreur parsing JSON:', e);
            errorMessage = `Erreur ${res.status}: ${responseText}`;
        }
        throw new Error(errorMessage);
    }
    
    return JSON.parse(responseText);
})
.then(response => {
    console.log('Success response:', response);
    
    if (response.success) {
        // Génération du PDF final avec QR code
        const studentInfo = {
            name: response.data.nom || data.nom,
            firstname: response.data.prenom || data.prenom,
            major: response.data.classe || data.classe,
        };
        
        const qrCodeData = response.data.qr_code_data;
        const pdfDoc = generatePDF(studentInfo, reclamations, qrCodeData);
        
        // Téléchargement du PDF
        const nomFichier = `Formulaire_de_réclamation_de_${data.nom}_${data.prenom}_${response.data.qr_code_token}.pdf`;
        pdfDoc.save(nomFichier);
        
        // Fermeture du modal de confirmation
        document.getElementById('confirmation-modal').classList.add('hidden');
        
        // Masquer les boutons
        document.getElementById('back-to-form').style.display = 'none';
        document.getElementById('download-pdf').style.display = 'none';
        
        // Affichage du message de succès
        showSuccessMessage(response.data.qr_code_token, reclamations);
    } else {
        throw new Error(response.message || 'Erreur lors de l\'enregistrement.');
    }
})
.catch(error => {
    console.error('Erreur détaillée:', error);
    alert('Erreur lors de l\'enregistrement: ' + error.message);
    
    // Fermer le modal en cas d'erreur
    document.getElementById('confirmation-modal').classList.add('hidden');
});
        });
    }

    // Fonction pour afficher le message de succès
    function showSuccessMessage(qrToken, reclamations) {
        const extraMsg = document.getElementById('success-extra-message');
        let showQuittance = false;
        
        // Vérifier si une réclamation nécessite une quittance
        reclamations.forEach(reclamation => {
            if (reclamation.motif === "L'effort fourni ne reflète pas la note obtenue") {
                showQuittance = true;
            }
        });

        if (showQuittance) {
            extraMsg.innerHTML = `
                <div class="mb-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="font-semibold text-blue-800 mb-2">📱 Suivi de votre réclamation :</p>
                    <p class="text-blue-700 text-sm">Le QR code présent sur votre formulaire vous permet de suivre l'état de votre réclamation en temps réel.</p>
                </div>
                <div class="p-3 bg-red-50 rounded-lg border border-red-200">
                    <span class="font-semibold text-red-600">Important :</span>
                    Merci de déposer le formulaire de réclamation <b>accompagné de la quittance de paiement</b> (2000 F CFA au Trésor Public sur le compte de l'ENEAM) auprès du service examen.
                </div>
            `;
        } else {
            extraMsg.innerHTML = `
                <div class="mb-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="font-semibold text-blue-800 mb-2">📱 Suivi de votre réclamation :</p>
                    <p class="text-blue-700 text-sm">Le QR code présent sur votre formulaire vous permet de suivre l'état de votre réclamation en temps réel.</p>
                </div>
                <p>Merci de déposer le formulaire de réclamation auprès du service examen.</p>
            `;
        }
        
        document.getElementById('success-modal').classList.remove('hidden');
    }

    // Annulation du modal
    const cancelModal = document.getElementById('cancel-modal-btn');
    if (cancelModal) {
        cancelModal.addEventListener('click', function() {
            document.getElementById('confirmation-modal').classList.add('hidden');
        });
    }

    // Retour au formulaire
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

    // Recherche par matricule
    const searchMatriculeBtn = document.getElementById('search-matricule');
    if (searchMatriculeBtn) {
        searchMatriculeBtn.addEventListener('click', function(e) {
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
                        // Remplir les champs avec les données trouvées
                        document.getElementById('student-name').textContent = data.nom;
                        document.getElementById('student-firstname').textContent = data.prenoms;
                        document.getElementById('student-major').textContent = data.classe;
                        document.getElementById('student-matricule').textContent = data.matricule;
                        document.getElementById('etudiant_id').value = data.etudiant_id;
                        document.getElementById('classe').value = data.classe;
                        document.getElementById('classe_id').value = data.classe_id;
                        document.getElementById('matricule').value = data.matricule;
                        
                        // Afficher les sections
                        document.getElementById('student-info').classList.remove('hidden');
                        document.getElementById('reclamation-form').classList.remove('hidden');
                        
                        // Recharger les matières
                        chargerMatieres();
                    } else {
                        // Réinitialiser les champs
                        document.getElementById('student-name').textContent = '-';
                        document.getElementById('student-firstname').textContent = '-';
                        document.getElementById('student-major').textContent = '-';
                        document.getElementById('student-matricule').textContent = '-';
                        document.getElementById('etudiant_id').value = '';
                        document.getElementById('classe').value = '';
                        document.getElementById('classe_id').value = '';
                        
                        // Masquer les sections
                        document.getElementById('student-info').classList.add('hidden');
                        document.getElementById('reclamation-form').classList.add('hidden');
                        
                        alert("Matricule non trouvé !");
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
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

</style>
@endsection