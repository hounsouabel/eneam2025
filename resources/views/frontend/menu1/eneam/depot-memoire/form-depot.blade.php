<div>
    @if (session('success'))
        <div id="successDialog"
            class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden"
            aria-hidden="true">
            <div id="successAlert"
                class="bg-white p-6 rounded-lg shadow-xl relative max-w-sm w-full text-center transition-opacity duration-300 opacity-0"
                role="alert">
                <div class="mb-4">
                    <span
                        class="inline-block border-green-500 border-2 p-8 rounded-full text-green-500">
                        <span class="fas fa-check "></span>
                    </span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Succès !</h3>
                <p class="text-sm text-gray-600 mb-4">{{ session('success') }}</p>
                <button type="button"
                    class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 focus:outline-none"
                    onclick="closeDialog()">OK</button>
            </div>
        </div>
    @endif

    <div class="my-5 md:my-10 md:text-lg font-normal leading-8 text-justify bg-cyan-50">
        <p class="text-center text-gray-600 dark:text-gray-300 py-5">Remplissez soigneusement le
            formulaire ci-dessous pour soumettre votre mémoire.</p>

        <!-- Form for collecting binome, stage, mémoire details, and file upload -->
        <form action="{{ route('upload-licence') }}" method="POST" enctype="multipart/form-data"
            class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
            @csrf

            <!-- I. Informations sur le binôme -->
            <div class="mb-8">
                <h3
                    class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    1. Informations sur le Binôme</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <!-- Matricule Etudiant 1 -->
                    <div>
                        <label for="matricule_etudiant1"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Matricule
                            Étudiant 1 <span class="text-red-500">*</span></label>
                        <input type="text" name="matricule_etudiant1" id="matricule_etudiant1"
                            class="tracking-wide w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: 10960000" required>
                        @error('matricule_etudiant1')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Matricule Etudiant 2 -->
                    <div>
                        <label for="matricule_etudiant2"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Matricule
                            Étudiant 2</label>
                        <input type="text" name="matricule_etudiant2" id="matricule_etudiant2"
                            class=" w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: 20L0002">
                        @error('matricule_etudiant2')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- II. Informations sur le stage -->
            <div class="mb-8">
                <h3
                    class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    2. Informations sur le Stage</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 ">
                    <!-- Nom de l'entreprise -->
                    <div class="mb-4">
                        <label for="entreprise_nom"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Nom
                            de l'Entreprise <span class="text-red-500">*</span></label>
                        <input type="text" name="entreprise_nom" id="entreprise_nom"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: Tech Solutions" required>
                        @error('entreprise_nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Adresse de l'entreprise -->
                    <div class="mb-4">
                        <label for="entreprise_adresse"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Adresse
                            de l'Entreprise <span class="text-red-500">*</span></label>
                        <input type="text" name="entreprise_adresse" id="entreprise_adresse"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:ring-0 px-0.5rem focus:outline-none focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: 123 Rue Principale, Ville" required>
                        @error('entreprise_adresse')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Service -->
                    <div class="mb-4">
                        <label for="service"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Service/Département
                            du stage <span class="text-red-500">*</span></label>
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
                        <label for="maitre_stage"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Maître
                            de Stage <span class="text-red-500">*</span></label>
                        <input type="text" name="maitre_stage" id="maitre_stage"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: Jean Dupont" required>
                        @error('maitre_stage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Contact Maître de stage -->
                    <div class="mb-4">
                        <label for="contact_maitre_stage"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Contact
                            Maître de Stage <span class="text-red-500">*</span></label>
                        <input type="text" name="contact_maitre_stage" id="contact_maitre_stage"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: jean.dupont@entreprise.com" required>
                        @error('contact_maitre_stage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date de début -->
                    <div class="mb-4">
                        <label for="date_debut"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Date
                            de Début <span class="text-red-500">*</span></label>
                        <input type="date" name="date_debut" id="date_debut"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            required>
                        @error('date_debut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Date de fin -->
                    <div class="mb-4">
                        <label for="date_fin"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Date
                            de Fin <span class="text-red-500">*</span></label>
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
                <h3
                    class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    3. Informations sur le Mémoire</h3>
                <div class="space-y-6">
                    <!-- Thème -->
                    <div class="mb-4">
                        <label for="theme"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Thème
                            du Mémoire <span class="text-red-500">*</span></label>
                        <input type="text" name="theme" id="theme"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: Système de gestion des mémoires en ligne" required>
                        @error('theme')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Résumé -->
                    <div class="mb-4">
                        <label for="resume"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Résumé
                            <span class="text-red-500">*</span></label>
                        <textarea name="resume" id="resume" rows="5"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Résumé de 200 à 300 mots" required></textarea>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Minimum 200
                            caractères</p>
                        @error('resume')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Mots-clés -->
                    <div>
                        <label for="mots_cles"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Mots-clés
                            <span class="text-red-500">*</span></label>
                        <input type="text" name="mots_cles" id="mots_cles"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: mémoire, dépôt, université, numérique" required>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Séparez les
                            mots-clés par des virgules</p>
                        @error('mots_cles')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p *> @enderror
                    </div>
                </div>
            </div>

            <!-- IV. Dépôt du Fichier -->
            <div class="mb-8">
                <h3
                    class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    4. Dépôt du Document</h3>

                <div class="space-y-4">
                    <div class="relative">
                        <!-- Hidden File Input -->
                        <input type="file" name="fichier" id="fichier" accept=".pdf" class="hidden"
                            required aria-describedby="fichier_error" />

                        <!-- Custom File Upload Area -->
                        <label for="fichier"
                            class="flex flex-col items-center justify-center w-full h-52 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition duration-300 group"
                            id="dropzone">
                            <div
                                class="flex flex-col items-center justify-center pt-5 pb-6 px-4 text-center">
                                <svg class="w-10 h-10 my-4 text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 transition duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                    </path>
                                </svg>
                                <p
                                    class="mb-2 text-lg text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 transition duration-200">
                                    <span class="font-semibold">Cliquez pour sélectionner</span> ou
                                    glissez-déposez
                                </p>
                                <p class="text-sm text-gray-400 dark:text-gray-500">Fichier PDF
                                    uniquement (max. 2MB)</p>
                                <div id="file-name"
                                    class="mt-2 mb-4 text-sm font-medium text-blue-600 dark:text-blue-400 hidden truncate mx-4"
                                    style="height: 25px; width: 250px;"></div>
                                <div id="file-progress"
                                    class="w-full bg-gray-200 rounded-full h-2.5 mt-3 hidden">
                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: 0%">
                                    </div>
                                </div>
                            </div>
                        </label>

                        @error('fichier')
                            <p id="fichier_error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div
                        class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                        <h4
                            class="font-medium text-blue-800 dark:text-blue-200 mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Instructions importantes
                        </h4>
                        <ul
                            class="text-sm text-blue-700 dark:text-blue-300 list-disc pl-5 space-y-1">
                            <li class="ml-4">Le fichier doit être au format PDF</li>
                            <li class="ml-4">Taille maximale : 2 Mo</li>
                            <li class="ml-4">Nommez votre fichier avec vos matricules (ex:
                                10960000_10960001.pdf)</li>
                            <li class="ml-4">Vérifiez que le document est complet avant soumission
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Submit and Return Buttons -->
            <div class="flex sm:flex-row justify-between items-center gap-4 mt-8">
                <div class="flex font-Poppins my-5">
                    <a href="{{ route('welcome') }}"
                        class="block bg-bleu text-white text-center rounded-sm px-10 sm:px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                        Retour
                    </a>
                </div>

                <button type="submit"
                    class="sm:w-auto flex items-center justify-center px-3 py-3 border border-gray-300 dark:border-gray-600 
                    text-white bg-green-500 hover:bg-green-400 font-bold rounded-md transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                        </path>
                    </svg>
                    Soumettre
                </button>
            </div>
        </form>
    </div>
</div>