@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
    Dépot de mémoire de Licence
@endsection

@section('top-image')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        .haut {
            background-image: url('{{ asset('images/bibliothèque/depot-memoire.jpg') }}');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;        }
    </style>
    <style>
        @keyframes checkmark {
            0% { height: 0; width: 0; opacity: 0; }
            50% { height: 0; width: 6px; opacity: 0.5; }
            100% { height: 20px; width: 6px; opacity: 1; }
        }
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .animate-checkmark {
            position: relative;
            display: inline-block;
            vertical-align: middle;
            width: 6px;
            height: 20px;
            border-right: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform-origin: bottom left;
            animation: checkmark 0.3s ease-out forwards;
        }
        
    </style>
@endsection

@section('title')
    Dépots-Mémoires-licence
@endsection

@section('content')
    <!-- resources/views/success-alert.blade.php ou dans une vue existante -->
    <div id="successDialog" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden" aria-hidden="true">
        <div id="successAlert" class="bg-white p-6 rounded-lg shadow-xl relative max-w-sm w-full text-center transition-opacity duration-300 opacity-0" role="alert">
            <div class="mb-4">
                <span class="inline-block border-green-500 border-2 p-8 rounded-full text-green-500">
                    <span class="fas fa-check "></span>
                </span>
            </div>  
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Succès !</h3>
            <p class="text-sm text-gray-600 mb-4">{{ session('success') }}</p>
            <button type="button" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 focus:outline-none" onclick="closeDialog()">OK</button>
        </div>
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
                    progressBar.style.width = ${progress}%;
                    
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
        // Réinitialise et relance l'animation de la coche
        const checkmark = alert.querySelector('.animate-checkmark');
        checkmark.style.height = '0';
        checkmark.style.width = '0';
        checkmark.style.opacity = '0';
        void checkmark.offsetWidth; // Force un reflow
        checkmark.classList.add('animate-checkmark');
        alert.querySelector('span').classList.add('animate-bounce');
    }

    function closeDialog() {
        const dialog = document.getElementById('successDialog');
        dialog.classList.add('hidden');
    }
</script>
@endsection