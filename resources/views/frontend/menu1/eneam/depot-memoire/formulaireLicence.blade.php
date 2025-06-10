@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
    Dépot de mémoire de Licence
@endsection

@section('top-image')
    <style>
        .haut {
            background-image: url('{{ asset('images/bibliothèque/depot-memoire.jpg') }}');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;        }
    </style>
@endsection

@section('title')
    Dépots-Mémoires-licence
@endsection

@section('content')
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        <p class="text-center text-gray-600 dark:text-gray-300 mb-8">Remplissez soigneusement le formulaire ci-dessous pour soumettre votre mémoire.</p>

        {{-- <!-- Success Modal -->
        @if (session('success'))
            <div id="success-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 dark:bg-opacity-70 flex items-center justify-center z-50 transition-opacity duration-300">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-md w-full border border-green-300 dark:border-green-700">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-green-800 dark:text-green-200">Succès</h3>
                        <button id="close-modal" type="button" class="text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-gray-100 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 mb-6">{{ session('success') }}</p>
                    <div class="flex justify-end">
                        <button id="close-modal-btn" type="button" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-400 focus:outline-none focus:ring-2 focus:ring-green-500 dark:focus:ring-green-400 transition duration-200">
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        @endif --}}

        <!-- Form for collecting binome, stage, mémoire details, and file upload -->
        <form action="{{ route('upload-licence') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
            @csrf

            <!-- I. Informations sur le binôme -->
            <div class="mb-8">
                <h3 class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">1. Informations sur le Binôme</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <!-- Matricule Etudiant 1 -->
                    <div>
                        <label for="matricule_etudiant1" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Matricule Étudiant 1 <span class="text-red-500">*</span></label>
                        <input type="text" name="matricule_etudiant1" id="matricule_etudiant1" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: 10960000" required>
                        @error('matricule_etudiant1')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Matricule Etudiant 2 -->
                    <div>
                        <label for="matricule_etudiant2" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Matricule Étudiant 2</label>
                        <input type="text" name="matricule_etudiant2" id="matricule_etudiant2" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: 20L0002">
                        @error('matricule_etudiant2')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- II. Informations sur le stage -->
            <div class="mb-8">
                <h3 class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">2. Informations sur le Stage</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 ">
                    <!-- Nom de l'entreprise -->
                    <div class="mb-4">
                        <label for="entreprise_nom" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Nom de l'Entreprise <span class="text-red-500">*</span></label>
                        <input type="text" name="entreprise_nom" id="entreprise_nom" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: Tech Solutions" required>
                        @error('entreprise_nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Adresse de l'entreprise -->
                    <div class="mb-4">
                        <label for="entreprise_adresse" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Adresse de l'Entreprise <span class="text-red-500">*</span></label>
                        <input type="text" name="entreprise_adresse" id="entreprise_adresse" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:ring-0 px-0.5rem focus:outline-none focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: 123 Rue Principale, Ville" required>
                        @error('entreprise_adresse')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Service -->
                    <div class="mb-4">
                        <label for="service" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Service/Département du stage <span class="text-red-500">*</span></label>
                        <input type="text" name="service" id="service" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: Département Informatique" required>
                        @error('service')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 ">
                    
                    <!-- Maître de stage -->
                    <div class="mb-4">
                        <label for="maitre_stage" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Maître de Stage <span class="text-red-500">*</span></label>
                        <input type="text" name="maitre_stage" id="maitre_stage" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: Jean Dupont" required>
                        @error('maitre_stage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Contact Maître de stage -->
                    <div class="mb-4">
                        <label for="contact_maitre_stage" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Maître de Stage <span class="text-red-500">*</span></label>
                        <input type="text" name="contact_maitre_stage" id="contact_maitre_stage" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: jean.dupont@entreprise.com" required>
                        @error('contact_maitre_stage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Date de début -->
                    <div class="mb-4">
                        <label for="date_debut" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Date de Début <span class="text-red-500">*</span></label>
                        <input type="date" name="date_debut" id="date_debut" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               required>
                        @error('date_debut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Date de fin -->
                    <div class="mb-4">
                        <label for="date_fin" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Date de Fin <span class="text-red-500">*</span></label>
                        <input type="date" name="date_fin" id="date_fin" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               required>
                        @error('date_fin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                </div>
            </div>

            <!-- III. Informations sur le mémoire -->
            <div class="mb-8">
                <h3 class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">3. Informations sur le Mémoire</h3>
                <div class="space-y-6">
                    <!-- Thème -->
                    <div class="mb-4">
                        <label for="theme" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Thème du Mémoire <span class="text-red-500">*</span></label>
                        <input type="text" name="theme" id="theme" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: Système de gestion des mémoires en ligne" required>
                        @error('theme')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Résumé -->
                    <div class="mb-4">
                        <label for="resume" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Résumé <span class="text-red-500">*</span></label>
                        <textarea name="resume" id="resume" rows="5" 
                                  class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                                  placeholder="Résumé de 200 à 300 mots" required></textarea>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Minimum 200 caractères</p>
                        @error('resume')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Mots-clés -->
                    <div>
                        <label for="mots_cles" class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Mots-clés <span class="text-red-500">*</span></label>
                        <input type="text" name="mots_cles" id="mots_cles" 
                               class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200" 
                               placeholder="Ex: mémoire, dépôt, université, numérique" required>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Séparez les mots-clés par des virgules</p>
                        @error('mots_cles')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p *>                        @enderror
                    </div>
                </div>
            </div>

            <!-- IV. Dépôt du Fichier -->
            <div class="mb-8">
                <h3 class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">4. Dépôt du Document</h3>
                
                <div class="space-y-4">
                    <div class="relative">
                        <!-- Hidden File Input -->
                        <input type="file" name="fichier" id="fichier" accept=".pdf" class="hidden" required aria-describedby="fichier_error" />
                        
                        <!-- Custom File Upload Area -->
                        <label for="fichier" class="flex flex-col items-center justify-center w-full h-52 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition duration-300 group" id="dropzone">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 px-4 text-center">
                                <svg class="w-10 h-10 my-4 text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                <p class="mb-2 text-lg text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 transition duration-200">
                                    <span class="font-semibold">Cliquez pour sélectionner</span> ou glissez-déposez
                                </p>
                                <p class="text-sm text-gray-400 dark:text-gray-500">Fichier PDF uniquement (max. 2MB)</p>
                                <div id="file-name" class="mt-2 mb-4 text-sm font-medium text-blue-600 dark:text-blue-400 hidden truncate mx-4" style="height: 25px; width: 250px;"></div>
                                <div id="file-progress" class="w-full bg-gray-200 rounded-full h-2.5 mt-3 hidden">
                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: 0%"></div>
                                </div>
                            </div>
                        </label>
                        
                        @error('fichier')
                            <p id="fichier_error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                        <h4 class="font-medium text-blue-800 dark:text-blue-200 mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd"></path>
                            </svg>
                            Instructions importantes
                        </h4>
                        <ul class="text-sm text-blue-700 dark:text-blue-300 list-disc pl-5 space-y-1">
                            <li class="ml-4">Le fichier doit être au format PDF</li>
                            <li class="ml-4">Taille maximale : 2 Mo</li>
                            <li class="ml-4">Nommez votre fichier avec vos matricules (ex: 10960000_10960001.pdf)</li>
                            <li class="ml-4">Vérifiez que le document est complet avant soumission</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Submit and Return Buttons -->
            <div class="flex sm:flex-row justify-between items-center gap-4 mt-8">
                <div class="flex font-Poppins my-5">
                    <a href="{{ route('welcome') }}"
                        class="bg-bleu text-white text-center rounded-sm px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                        Retour
                    </a>
                </div>
                
                <button type="submit" class="sm:w-auto flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 
                text-white bg-green-500 hover:bg-green-400 font-bold rounded-md transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    Soumettre le mémoire
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fichier');
            const dropzone = document.getElementById('dropzone');
            const fileNameDisplay = document.getElementById('file-name');
            const fileProgress = document.getElementById('file-progress');
            const progressBar = fileProgress.querySelector('div');
            const maxSize = 2 * 1024 * 1024; // 5MB
            
            // Update file name display and validate
            function updateFileName(file) {
                if (file) {
                    // Validate file type
                    if (file.type !== 'application/pdf') {
                        showError('Veuillez sélectionner un fichier PDF.');
                        return false;
                    }
                    
                    // Validate file size
                    if (file.size > maxSize) {
                        showError('Le fichier dépasse la taille maximale de 2 Mo.');
                        return false;
                    }
                    
                    // Display file name
                    fileNameDisplay.textContent = file.name;
                    fileNameDisplay.classList.remove('hidden');
                    dropzone.classList.add( 'bg-green-100', 'dark:bg-green-900/20');
                    dropzone.classList.remove('border-red-500', 'bg-red-50', 'dark:bg-red-900/20');
                    
                    // Simulate upload progress (for demo)
                    simulateUploadProgress();
                    
                    return true;
                } else {
                    fileNameDisplay.classList.add('hidden');
                    dropzone.classList.remove('border-green-500', 'bg-green-50', 'dark:bg-green-900/20');
                    return false;
                }
            }
            
            // Show error state
            function showError(message) {
                fileNameDisplay.textContent = message;
                fileNameDisplay.classList.remove('hidden');
                fileNameDisplay.classList.add('text-red-600', 'dark:text-red-400');
                dropzone.classList.add('border-red-500', 'bg-red-50', 'dark:bg-red-900/20');
                fileInput.value = '';
            }
            
            // Simulate upload progress (for demo purposes)
            function simulateUploadProgress() {
                fileProgress.classList.remove('hidden');
                let progress = 0;
                const interval = setInterval(() => {
                    progress += 5;
                    progressBar.style.width = `${progress}%`;
                    
                    if (progress >= 100) {
                        clearInterval(interval);
                        setTimeout(() => {
                            fileProgress.classList.add('hidden');
                        }, 500);
                    }
                }, 100);
            }
            
            // Handle file selection via click
            fileInput.addEventListener('change', (e) => {
                updateFileName(e.target.files[0]);
            });
            
            // Handle drag-and-drop
            ['dragover', 'dragenter'].forEach(event => {
                dropzone.addEventListener(event, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
                });
            });
            
            ['dragleave', 'dragend'].forEach(event => {
                dropzone.addEventListener(event, () => {
                    dropzone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
                });
            });
            
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
                
                if (e.dataTransfer.files.length) {
                    const file = e.dataTransfer.files[0];
                    fileInput.files = e.dataTransfer.files;
                    updateFileName(file);
                }
            });
            
            // Form validation before submit
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                if (!fileInput.files.length) {
                    e.preventDefault();
                    showError('Veuillez sélectionner un fichier PDF.');
                    return false;
                }
                
                if (!updateFileName(fileInput.files[0])) {
                    e.preventDefault();
                    return false;
                }
                
                // $('#preloader').fadeIn('fast');
                // Additional validation can be added here
                return true;
            });
        });
    </script>

<script>
    const errorModal = document.getElementById('error-modal');
const closeErrorModalButtons = document.querySelectorAll('#close-error-modal, #close-error-modal-btn');
if (errorModal) {
    errorModal.classList.remove('opacity-0', 'pointer-events-none');
    errorModal.classList.add('opacity-100');
    closeErrorModalButtons.forEach(button => {
        button.addEventListener('click', () => {
            errorModal.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                errorModal.style.display = 'none';
            }, 300);
        });
    });
    errorModal.addEventListener('click', (e) => {
        if (e.target === errorModal) {
            errorModal.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                errorModal.style.display = 'none';
            }, 300);
        }
    });
    document.getElementById('close-error-modal-btn').focus();
}
</script>
@endsection