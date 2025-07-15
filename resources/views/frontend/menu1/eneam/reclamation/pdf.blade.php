@extends('frontend.front-layout')

<br/><br/>
@section('content')
<!-- Inclure Tailwind CSS -->
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<div class="container mx-auto px-4 py-8 sm:px-6 md:px-8">
    <!-- Contenu du PDF -->
    <div id="pdf-content" class="bg-white p-4 sm:p-6 md:p-8 max-w-4xl mx-auto shadow-md border border-gray-200 flex flex-col" style="width: 100%; max-width: 210mm; min-height: 297mm;">
        <!-- Contenu principal -->
        <div class="flex-grow">
            <!-- En-tête -->
            <div class="text-center border-b-2 border-blue-800 pb-4 mb-6 sm:mb-8">
                <div class="text-lg sm:text-xl font-bold">École Nationale d'Économie Appliquée et de Management</div>
                <div class="text-base sm:text-lg">Université d'Abomey-Calavi, Bénin</div>
                <div class="text-xl sm:text-2xl font-bold mt-4 text-black">RÉCLAMATION ACADÉMIQUE</div>
            </div>

            <!-- Informations étudiant -->
            <div class="mb-6 sm:mb-8">
                <h3 class="text-base sm:text-lg font-bold mb-4 text-black border-b pb-2">INFORMATIONS DE L'ÉTUDIANT</h3>
                <div class="space-y-3 sm:space-y-4 text-sm sm:text-base">
                    <div class="flex flex-col sm:flex-row">
                        <span class="font-bold w-full sm:w-40">Nom:</span>
                        <span>HOUNSOU</span>
                    </div>
                    <div class="flex flex-col sm:flex-row">
                        <span class="font-bold w-full sm:w-40">Prénom(s):</span>
                        <span>Abel</span>
                    </div>
                    <div class="flex flex-col sm:flex-row">
                        <span class="font-bold w-full sm:w-40">Matricule:</span>
                        <span>12221823</span>
                    </div>
                    <div class="flex flex-col sm:flex-row">
                        <span class="font-bold w-full sm:w-40">Filière:</span>
                        <span>IG3-AIP</span>
                    </div>
                </div>
            </div>

            <!-- Détail des réclamations -->
            <div class="mb-6 sm:mb-8">
                <h3 class="text-base sm:text-lg font-bold mb-4 text-black border-b pb-2">DÉTAIL DES RÉCLAMATIONS</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-sm sm:text-base">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-400 p-2 font-bold">N°</th>
                                <th class="border border-gray-400 p-2 font-bold">Matière</th>
                                <th class="border border-gray-400 p-2 font-bold">Motif</th>
                                <th class="border border-gray-400 p-2 font-bold">Commentaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-400 p-2 text-center">1</td>
                                <td class="border border-gray-400 p-2">Démarche scientifique du ...</td>
                                <td class="border border-gray-400 p-2">Mon nom n'est pas sur la liste</td>
                                <td class="border border-gray-400 p-2">Ilkjl</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Date et signature -->
            <div class="mt-8 sm:mt-12">
                <div class="mb-8 sm:mb-12 text-sm sm:text-base">Fait à Cotonou, le {{ now()->format('d/m/Y') }}</div>
                
                <!-- Signature alignée à droite -->
                <div class="flex justify-end">
                    <div class="text-center">
                        <div class="font-semibold mb-2 text-sm sm:text-base">Signature de l'étudiant</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pied de page fixé en bas -->
        <div class="mt-auto pt-6 sm:pt-8">
            <div class="text-center text-xs sm:text-sm text-gray-500">
                ENEAM - Service des Affaires Académiques
            </div>
        </div>
    </div>
</div>

<!-- Bouton de téléchargement -->
<div class="text-center mb-6 sm:mb-8">
    <button id="downloadPdf" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 sm:py-3 sm:px-6 rounded-lg shadow-lg transition duration-300 text-sm sm:text-base">
        <i class="fas fa-download mr-1 sm:mr-2"></i> Télécharger le PDF
    </button>
</div>

<!-- Bibliothèques pour génération PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const { jsPDF } = window.jspdf;
    
    document.getElementById('downloadPdf').addEventListener('click', function() {
        const element = document.getElementById('pdf-content');
        
        html2canvas(element, {
            scale: window.innerWidth < 640 ? 1.5 : 2,
            useCORS: true,
            backgroundColor: '#FFFFFF',
            logging: false,
            letterRendering: true
        }).then(canvas => {
            const imgData = canvas.toDataURL('image/png', 1.0);
            const pdf = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: 'a4'
            });

            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            
            const imgWidth = pageWidth - 20;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            
            // Centrer verticalement
            const verticalPos = (pageHeight - imgHeight) / 2;
            
            pdf.addImage(imgData, 'PNG', 10, verticalPos, imgWidth, imgHeight);
            
            const fileName = `Reclamation_Academique_${new Date().toISOString().slice(0,10)}.pdf`;
            pdf.save(fileName);
        });
    });
});
</script>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #pdf-content, #pdf-content * {
            visibility: visible;
        }
        #pdf-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 210mm;
            margin: 0;
            padding: 0;
            box-shadow: none;
            border: none;
        }
    }

    #pdf-content {
        background: white;
        font-family: 'Times New Roman', serif;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 6px sm:p-8;
        text-align: left;
        border: 1px solid #ddd;
    }

    th {
        background-color: #f8f9fa;
    }

    @media (max-width: 640px) {
        #pdf-content {
            min-height: auto;
            padding: 1rem;
        }

        table {
            font-size: 0.75rem;
        }

        th, td {
            padding: 4px;
        }
    }
</style>
@endsection