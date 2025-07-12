@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Espace étudiant
@endsection
{{-- titre de la page dans le lien --}}
@section('top-image')
    <style>
        /* @media (min-width: 768px) {
            .md\:h-96 {
                height: 100vh;
            }
            } */
        .haut {
            background-image: url(' {{ asset('images/bibliothèque/chapeau.jpeg') }} ');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top;
        }
    </style>
@endsection

{{-- titre de la page dans le lien --}}
@section('title')
    Espace étudiant
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
    <style>

    </style>
@endsection


{{-- contenu de la page --}}
@section('content')
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        <!-- Alpine.js -->

        <div class="" x-data="{ tab: 'dépôt mémoire' }">

            <!-- Tabs -->
            <div class="grid grid-cols-1 md:grid-cols-3">
                <template x-for="option in ['dépôt mémoire', 'soutenances', 'memoire corrigé']" :key="option">
                    <button @click="tab = option" :class="tab === option 
                                          ? 'bg-bleu text-white' 
                                          : 'bg-blue-50 text-gray-700 hover:bg-gray-200 border-t-2'"
                        class="px-3 py-5 text-sm font-medium transition-all duration-200 uppercase">
                        <span x-text="option.replace('_', ' ')"></span>
                    </button>
                </template>
            </div>

            <!-- Content Grid -->
            <div class="bg-gray-50">

                <!-- Text content -->
                <div class="text-left">
                    <template x-if="tab === 'soutenances'">
                        @include('frontend.menu1.eneam.depot-memoire.planning')
                    </template>

                    <template x-if="tab === 'dépôt mémoire'">
                        @include('frontend.menu1.eneam.depot-memoire.form-depot')
                    </template>

                    <template x-if="tab === 'memoire corrigé'">
                        @include('frontend.menu1.eneam.depot-memoire.memoire-final')
                    </template>
                </div>

            </div>
        </div>
    </div>

    </div>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.js" defer></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('fichier');
        const dropzone = document.getElementById('dropzone');
        const fileNameDisplay = document.getElementById('file-name');
        const fileProgress = document.getElementById('file-progress');
        const progressBar = fileProgress.querySelector('div');
        const maxSize = 2 * 1024 * 1024; // 2MB

        if (!fileInput || !dropzone || !fileNameDisplay || !fileProgress) {
            console.error('Un ou plusieurs éléments sont introuvables.');
            return;
        }

        function updateFileName(file) {
            if (file) {
                if (file.type !== 'application/pdf') {
                    showError('Veuillez sélectionner un fichier PDF.');
                    return false;
                }
                if (file.size > maxSize) {
                    showError('Le fichier dépasse la taille maximale de 2 Mo.');
                    return false;
                }
                fileNameDisplay.textContent = file.name;
                fileNameDisplay.classList.remove('hidden');
                dropzone.classList.add('bg-green-100', 'dark:bg-green-900/20');
                dropzone.classList.remove('border-red-500', 'bg-red-50', 'dark:bg-red-900/20');
                simulateUploadProgress();
                return true;
            } else {
                fileNameDisplay.classList.add('hidden');
                dropzone.classList.remove('border-green-500', 'bg-green-50', 'dark:bg-green-900/20');
                return false;
            }
        }

        function showError(message) {
            fileNameDisplay.textContent = message;
            fileNameDisplay.classList.remove('hidden');
            fileNameDisplay.classList.add('text-red-600', 'dark:text-red-400');
            dropzone.classList.add('border-red-500', 'bg-red-50', 'dark:bg-red-900/20');
            fileInput.value = '';
        }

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

        fileInput.addEventListener('change', (e) => {
            updateFileName(e.target.files[0]);
        });

        // Événements de glisser-déposer (simplifiés)
        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                updateFileName(e.dataTransfer.files[0]);
            }
        });

        // Validation avant soumission
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            if (!fileInput.files.length || !updateFileName(fileInput.files[0])) {
                e.preventDefault();
                showError('Veuillez sélectionner un fichier PDF valide.');
            }
        });
    });

    // Gestion du dialogue de succès
    window.onload = function() {
        if (document.getElementById('successDialog')) {
            showDialog();
        }
    };

    function showDialog() {
        const dialog = document.getElementById('successDialog');
        const alert = document.getElementById('successAlert');
        dialog.classList.remove('hidden');
        alert.classList.remove('opacity-0');
        alert.classList.add('opacity-100');
        const checkmark = alert.querySelector('.animate-checkmark');
        checkmark.style.height = '0';
        checkmark.style.width = '0';
        checkmark.style.opacity = '0';
        void checkmark.offsetWidth;
        checkmark.classList.add('animate-checkmark');
        alert.querySelector('span').classList.add('animate-bounce');
    }

    function closeDialog() {
        const dialog = document.getElementById('successDialog');
        dialog.classList.add('hidden');
    }
</script>
@endsection