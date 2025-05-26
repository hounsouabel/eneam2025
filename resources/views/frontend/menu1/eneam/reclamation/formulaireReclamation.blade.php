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
    #loadingIndicator {
        display: none;
    }
    .success-message {
        display: none;
    }
</style>
@endsection

@section('title')
  Réclamations Académiques
@endsection

@section('content')
<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        <div class="my-5">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Formulaire de Réclamation</h3>
            <div class="w-20 h-2 md:h-4 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"></div>
        </div>

        {{-- Message de succès --}}
        <div id="successMessage" class="success-message mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>Votre réclamation a été soumise avec succès !!!</span>
            </div>
            <div class="mt-3">
                <button onclick="window.location.href=" 
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    Voir mes réclamations
                </button>
            </div>
        </div>

        <p class="mb-6">
            <span class="text-red-500">* Tous les champs sont obligatoires</span>
        </p>

        <form id="reclamationForm" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Informations de base --}}
                <div>
                    <label for="nom" class="block text-gray-700 mb-1">Nom *</label>
                    <input type="text" id="nom" name="nom" required 
                           class="w-full p-2 border border-gray-300 rounded uppercase-input" 
                           placeholder="Votre nom"
                           onblur="this.value = this.value.toUpperCase()">
                </div>
                <div>
                    <label for="prenom" class="block text-gray-700 mb-1">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" required 
                           class="w-full p-2 border border-gray-300 rounded uppercase-input" 
                           placeholder="Votre prénom"
                           onblur="this.value = this.value.toUpperCase()">
                </div>

                <div>
                    <label for="matricule" class="block text-gray-700 mb-1">Numéro de matricule *</label>
                    <input type="text" id="matricule" name="matricule" required 
                           class="w-full p-2 border border-gray-300 rounded" 
                           placeholder="Ex: 12285223">
                </div>
                <div>
                    <label for="classe" class="block text-gray-700 mb-1">Filière Année Groupe *</label>
                    <input type="text" id="classe" name="classe" required 
                           class="w-full p-2 border border-gray-300 rounded" 
                           placeholder="Ex: IG2A">
                </div>

                {{-- Dates --}}
                <div>
                    <label for="date_deliberation" class="block text-gray-700 mb-1">Date de délibération *</label>
                    <input type="date" id="date_deliberation" name="date_deliberation" required 
                           class="w-full p-2 border border-gray-300 rounded">
                </div>
                <div>
                    <label for="date_demande" class="block text-gray-700 mb-1">Date de la demande *</label>
                    <input type="date" id="date_demande" name="date_demande" required 
                           class="w-full p-2 border border-gray-300 rounded" 
                           value="{{ date('Y-m-d') }}" readonly>
                </div>

                {{-- Semestre et Matière --}}
                <div>
                    <label for="semestre" class="block text-gray-700 mb-1">Semestre concerné *</label>
                    <select id="semestre" name="semestre" required 
                            class="w-full p-2 border border-gray-300 rounded">
                        <option value="">Sélectionnez le semestre</option>
                        @for($i = 1; $i <= 6; $i++)
                            <option value="S{{ $i }}">Semestre {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="matiere" class="block text-gray-700 mb-1">Matière concernée *</label>
                    <input type="text" id="matiere" name="matiere" required 
                           class="w-full p-2 border border-gray-300 rounded" 
                           placeholder="Ex: Mathématiques Générales">
                </div>
            </div>

            {{-- Types de réclamation (multi-sélection) --}}
            <div class="mt-4">
                <label class="block text-gray-700 mb-1">Types de réclamation *</label>
                <div class="space-y-2">
                    @php
                        $reclamationTypes = [
                            '1' => "L'effort fourni ne reflète pas la note obtenue",
                            '2' => "Ma note de TP n'a pas été prise en compte",
                            '3' => "Ma note de contrôle continu n'a pas été prise en compte",
                            '4' => "Certaines évaluations n'ont pas été prises en compte",
                            '5' => "La matière n'a pas été prise en compte",
                            '6' => "J'avais déjà validé cette matière",
                            '7' => "Mon nom est sur la liste mais mes résultats sont voilés",
                            '8' => "Mon nom n'est pas sur la liste",
                            '9' => "Autres"
                        ];
                    @endphp

                    @foreach($reclamationTypes as $key => $type)
                        <div class="flex items-center">
                            <input type="checkbox" id="type_{{ $key }}" name="types_reclamation[]" 
                                   value="{{ $key }}" class="mr-2 h-5 w-5 text-bleu focus:ring-bleu"
                                   onchange="toggleFileInput(this)">
                            <label for="type_{{ $key }}">{{ $key }}- {{ $type }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Champ fichier pour le type 1 --}}
            <div id="fileInputContainer" class="mt-4 hidden">
                <label for="quittance" class="block text-gray-700 mb-1">
                    Joindre votre quittance (Format PDF, max 2MB) *
                </label>
                <input type="file" id="quittance" name="quittance" 
                       accept=".pdf" 
                       class="w-full p-2 border border-gray-300 rounded">
                <p class="text-sm text-gray-500 mt-1">Seulement requis pour le type de réclamation 1</p>
            </div>

            {{-- Champ supplémentaire pour "Autres" --}}
            <div id="otherInputContainer" class="mt-4 hidden">
                <label for="autre_precision" class="block text-gray-700 mb-1">Précisez votre réclamation *</label>
                <input type="text" id="autre_precision" name="autre_precision" 
                       class="w-full p-2 border border-gray-300 rounded" 
                       placeholder="Veuillez préciser votre réclamation...">
            </div>

            {{-- Détails --}}
            <div class="mt-4">
                <label for="details" class="block text-gray-700 mb-1">Détails de la réclamation *</label>
                <textarea id="details" name="details" rows="5" required 
                          class="w-full p-2 border border-gray-300 rounded"
                          placeholder="Décrivez précisément le problème..."></textarea>
            </div>
            
            {{-- Boutons --}}
            <div class="flex flex-col md:flex-row gap-4 mt-6">
                <button type="submit" id="submitButton"
                        class="bg-bleu text-white px-6 py-3 rounded hover:bg-blue-600 transition flex items-center justify-center">
                    <span id="submitText">Soumettre la réclamation</span>
                    <div id="loadingIndicator" class="ml-2 inline-flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Traitement...
                    </div>
                </button>
                <a href="{{ route('welcome') }}"
                   class="bg-gray-500 text-white text-center px-6 py-3 rounded hover:bg-gray-600 transition">
                    Retour à l'accueil
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Conversion automatique en majuscules
    document.querySelectorAll('.uppercase-input').forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    });

    // Gestion des champs conditionnels
    function toggleFileInput(checkbox) {
        const fileInputContainer = document.getElementById('fileInputContainer');
        const quittanceInput = document.getElementById('quittance');
        
        if (checkbox.value === '1' && checkbox.checked) {
            fileInputContainer.classList.remove('hidden');
            quittanceInput.required = true;
        } else if (checkbox.value === '1' && !checkbox.checked) {
            fileInputContainer.classList.add('hidden');
            quittanceInput.required = false;
        }
        
        // Gérer le type "Autres"
        const otherCheckbox = document.getElementById('type_9');
        const otherInputContainer = document.getElementById('otherInputContainer');
        
        if (otherCheckbox.checked) {
            otherInputContainer.classList.remove('hidden');
            document.getElementById('autre_precision').required = true;
        } else {
            otherInputContainer.classList.add('hidden');
            document.getElementById('autre_precision').required = false;
        }
    }

    // Soumission du formulaire avec AJAX
    document.getElementById('reclamationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const submitButton = document.getElementById('submitButton');
        const submitText = document.getElementById('submitText');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const successMessage = document.getElementById('successMessage');
        
        // Désactiver le bouton et afficher l'indicateur de chargement
        submitButton.disabled = true;
        submitText.style.display = 'none';
        loadingIndicator.style.display = 'inline-flex';
        
        // Simuler un envoi (remplacez par votre appel AJAX réel)
        setTimeout(() => {
            // Ici vous feriez normalement un fetch ou axios.post vers votre backend
            console.log('Formulaire soumis:', new FormData(form));
            
            // Simulation de succès après 2 secondes
            form.style.display = 'none';
            successMessage.style.display = 'block';
            
            // Réactiver le bouton (au cas où)
            submitButton.disabled = false;
            submitText.style.display = 'inline';
            loadingIndicator.style.display = 'none';
            
            // Redirection simulée après 5 secondes
            setTimeout(() => {
                window.location.href = "#";
            }, 5000);
            
        }, 2000);
    });

    // Initial check on page load
    document.addEventListener('DOMContentLoaded', function() {
        const type1Checkbox = document.getElementById('type_1');
        const type9Checkbox = document.getElementById('type_9');
        
        if (type1Checkbox && type1Checkbox.checked) {
            document.getElementById('fileInputContainer').classList.remove('hidden');
            document.getElementById('quittance').required = true;
        }
        
        if (type9Checkbox && type9Checkbox.checked) {
            document.getElementById('otherInputContainer').classList.remove('hidden');
            document.getElementById('autre_precision').required = true;
        }
    });
</script>
@endsection