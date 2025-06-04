@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
    Choix D'Encadreurs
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
    Attribution-Mémoires-licence
@endsection

@section('content')
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        <p class="text-center text-gray-600 dark:text-gray-300 mb-8">Remplissez soigneusement le formulaire ci-dessous pour
            soumettre votre mémoire.</p>

        <!-- Form for collecting binome, mémoire details, and file upload -->
        <form action="{{ route('upload-licence') }}" method="POST" enctype="multipart/form-data"
            class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
            @csrf

            <!-- I. Informations sur le binome -->
            <div class="mb-8">
                <h3
                    class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    1. Informations sur le Binôme</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <!-- Matricule Etudiant 1 -->
                    <div>
                        <label for="matricule_etudiant1"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Matricule
                            Étudiant 1 <span class="text-red-500">*</span> </label>
                        <input type="text" name="matricule_etudiant1" id="matricule_etudiant1"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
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
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: 20L0002">
                        @error('matricule_etudiant2')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- II. Description du projet de fin d'études -->
            <div class="mb-8">
                <h3
                    class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    2. Description du projet de fin d'études</h3>
                <div class="space-y-6">
                    <!-- Thème -->
                    <div class="mb-4">
                        <label for="theme"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Thème <span
                                class="text-red-500">*</span> </label>
                        <input type="text" name="theme" id="theme"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: Système de gestion des mémoires en ligne" required>
                        @error('theme')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Problématique -->
                    <div class="mb-4">
                        <label for="problematique"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Problématique
                            (2 à 3 phrases maximum) <span class="text-red-500">*</span> </label>
                        <textarea name="problematique" id="problematique" rows="3"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Décrivez le problème en 2 à 3 phrases" required></textarea>
                        @error('problematique')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Objectifs principaux -->
                    <div class="mb-4">
                        <label for="objectifs_principaux"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Objectifs
                            principaux <span class="text-red-500">*</span> </label>
                        <input type="text" name="objectifs_principaux" id="objectifs_principaux"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            placeholder="Ex: Développer un système de gestion" required>
                        @error('objectifs_principaux')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- III. Dépôt du Fichier -->
                    <div class="">
                        <p class="mb-2">Soumission de fichier (optionnel)</p>
                        <div class="space-y-4">
                            <div class="relative">
                                <!-- Hidden File Input -->
                                <input type="file" name="fichier" id="fichier" accept=".pdf" class="hidden" required
                                    aria-describedby="fichier_error" />

                                <!-- Custom File Upload Area -->
                                <label for="fichier"
                                    class="flex flex-col items-center justify-center w-full h-52 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition duration-300 group"
                                    id="dropzone">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6 px-4 text-center">
                                        <svg class="w-10 h-10 my-4 text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 transition duration-200"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                            </path>
                                        </svg>
                                        <p
                                            class="mb-2 text-lg text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 transition duration-200">
                                            <span class="font-semibold">Cliquez pour sélectionner</span> ou glissez-déposez
                                        </p>
                                        <p class="text-sm text-gray-400 dark:text-gray-500">Fichier PDF uniquement (max.
                                            2MB)</p>
                                        <p id="file-name"
                                            class="mt-3 text-sm font-medium text-blue-600 dark:text-blue-400 hidden"></p>
                                        <div id="file-progress" class="w-full bg-gray-200 rounded-full h-2.5 mt-3 hidden">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </label>

                                @error('fichier')
                                    <p id="fichier_error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div
                                class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <h4 class="font-medium text-blue-800 dark:text-blue-200 mb-2 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Instructions importantes
                                </h4>
                                <ul class="text-sm text-blue-700 dark:text-blue-300 list-disc pl-5 space-y-1">
                                    <li class="ml-4">Le fichier doit être au format PDF</li>
                                    <li class="ml-4">Taille maximale : 2 Mo</li>
                                    <li class="ml-4">Nommez votre fichier avec vos matricules (ex: 10960000_10960001.pdf)
                                    </li>
                                    <li class="ml-4">Vérifiez que le document est complet avant soumission</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- III. Préférences pour l'encadrement -->
            <div class="mb-8">
                <h3
                    class="text-xl md:text-2xl font-bold text-bleu dark:text-blue-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    3. Préférences pour l'encadrement</h3>
                <div class="space-y-6 grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- Encadreur 1 -->
                    <div class="mb-4">
                        <label for="encadreur1"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Choix
                            Encadreur 1 <span class="text-red-500">*</span></label>
                        <select name="encadreur1" id="encadreur1"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            required>
                            <option value="">Sélectionnez un encadreur</option>
                            <option value="pr_jean_dupont">Pr. Jean Dupont</option>
                            <option value="dr_marie_curie">Dr. Marie Curie</option>
                            <option value="pr_albert_einstein">Pr. Albert Einstein</option>
                            <!-- Ajoutez d'autres options selon vos besoins -->
                        </select>
                        @error('encadreur1')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Encadreur 2 -->
                    <div class="mb-4">
                        <label for="encadreur2"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Choix
                            Encadreur 2 <span class="text-red-500">*</span></label>
                        <select name="encadreur2" id="encadreur2"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            required>
                            <option value="">Sélectionnez un encadreur</option>
                            <option value="pr_jean_dupont">Pr. Jean Dupont</option>
                            <option value="dr_marie_curie">Dr. Marie Curie</option>
                            <option value="pr_albert_einstein">Pr. Albert Einstein</option>
                            <!-- Ajoutez d'autres options selon vos besoins -->
                        </select>
                        @error('encadreur2')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Encadreur 3 -->
                    <div class="mb-4">
                        <label for="encadreur3"
                            class="block text-md md:text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">Choix
                            Encadreur 3 <span class="text-red-500">*</span></label>
                        <select name="encadreur3" id="encadreur3"
                            class="w-full px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-0 focus:ring-indigo-500 dark:focus:ring-indigo-400 dark:bg-gray-700 dark:text-white transition duration-200"
                            required>
                            <option value="">Sélectionnez un encadreur</option>
                            <option value="pr_jean_dupont">Pr. Jean Dupont</option>
                            <option value="dr_marie_curie">Dr. Marie Curie</option>
                            <option value="pr_albert_einstein">Pr. Albert Einstein</option>
                            <!-- Ajoutez d'autres options selon vos besoins -->
                        </select>
                        @error('encadreur3')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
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

                <button type="submit"
                    class="sm:w-auto flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 
                text-white bg-green-500 hover:bg-green-400 font-bold
                rounded-md font-medium hover:bg-green-50 dark:hover:bg-gray-700 transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                        </path>
                    </svg>
                    Soumettre le mémoire
                </button>
            </div>
        </form>
    </div>
@endsection
