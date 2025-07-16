@extends('frontend.front-layout')

@section('top-title', 'Soutenances & Mémoires')

@section('styles')
    <style>
        .haut {
            margin-block-start: 6rem;
        }

    /* Animation des onglets */
    @keyframes tabSlide {
        from { transform: scaleX(0); opacity: 0; }
        to { transform: scaleX(1); opacity: 1; }
    }

    /* Style spécifique pour les tabs */
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    [x-show="tab === option"] span {
        animation: tabSlide 0.3s ease-out forwards;
    }

     /* Nouvelle version améliorée */
button[x-data]:not([x-state~="active"]):hover {
    background-color: rgba(67, 97, 238, 0.05);
}
  
    </style>
@endsection

@section('title', 'Soutenances & Mémoires')

{{-- contenu de la page --}}
@section('content')

    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">

        @include('frontend.menu1.eneam.evaluation.components.log-info', [
            'titre' => 'Soutenances & Mémoires',
            'etudiant' => $etudiant,
        ])
        <!-- Alpine.js -->

        <div x-data="{ tab: 'dépôt mémoire' }" class="mb-8">
    <!-- Conteneur des onglets -->
    <div class="flex overflow-x-auto scrollbar-hide"> <!-- scrollbar-hide pour masquer la barre de défilement si besoin -->
        <div class="flex border-b border-gray-200 w-full bg-bleu">
            <template x-for="option in ['encadreur', 'dépôt mémoire', 'soutenances', 'memoire corrigé']" :key="option">
                <button
                    @click="tab = option"
                    :class="{
                        'text-primary border-primary bg-white text-bleu hover:font-bold': tab === option,
                        'text-gray-500 hover:text-white hover:border-gray-300 hover:bg-gray-600': tab !== option
                    }"
                    class="py-4 px-6 text-center border-b-2 font-medium text-sm whitespace-nowrap focus:outline-none transition-all duration-300 relative uppercase"
                >
                    <span x-text="option.replace('_', ' ')"></span>
                    <!-- Indicateur actif animé -->
                    <span 
                        x-show="tab === option"
                        class="absolute bottom-0 left-0 w-full h-0.5 bg-primary transition-all duration-300"
                        style="transform-origin: left center"
                    ></span>
                </button>
            </template>
        </div>
    </div>

    <!-- Contenu des onglets (conservez votre contenu existant) -->
    <div class="bg-white rounded-b-lg shadow-sm p-6">
        <template x-if="tab === 'encadreur'">
            @include('frontend.menu1.eneam.maitre-memoire.formulaireLicence')
        </template>

        <template x-if="tab === 'dépôt mémoire'">
            @include('frontend.menu1.eneam.depot-memoire.form-depot')
        </template>

        <template x-if="tab === 'soutenances'">
            @include('frontend.menu1.eneam.depot-memoire.planning')
        </template>

        <template x-if="tab === 'memoire corrigé'">
            @include('frontend.menu1.eneam.depot-memoire.memoire-final')
        </template>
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
