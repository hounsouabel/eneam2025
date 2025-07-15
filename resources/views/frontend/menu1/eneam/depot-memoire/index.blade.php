@extends('frontend.front-layout')

@section('top-title', 'Soutenances & Mémoires')

@section('styles')
    <style>
        .haut {
            margin-block-start: 6rem;
        }

        /* Style pour la navigation */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Style des boutons de navigation */
        .nav-link {
            padding: 1rem 1.5rem;
            text-align: center;
            border-bottom: 2px solid transparent;
            font-weight: 500;
            font-size: 0.875rem;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: rgba(67, 97, 238, 0.05);
            border-bottom-color: #4361ee;
        }

        .nav-link.active {
            background-color: #ffffff;
            border-bottom-color: #4361ee;
            color: #4361ee;
            font-weight: bold;
        }
    </style>
@endsection

@section('title', 'Soutenances & Mémoires')

@section('content')
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        @include('frontend.menu1.eneam.evaluation.components.log-info', [
            'titre' => 'Soutenances & Mémoires',
            'etudiant' => $etudiant,
        ])

        <!-- Navigation -->
        <div class="flex overflow-x-auto scrollbar-hide border-b border-gray-200 w-full bg-bleu">
            <a href="{{ route('etudiants.encadreurs.index') }}" 
               class="nav-link {{ request()->routeIs('etudiants.encadreurs.index') ? 'active' : '' }}">
                Encadreur
            </a>
            <a href="{{ route('etudiants.memoires.index') }}" 
               class="nav-link {{ request()->routeIs('etudiants.memoires.index') ? 'active' : '' }}">
                Dépôt Mémoire
            </a>
            <a href="{{ route('etudiants.soutenances.index') }}" 
               class="nav-link {{ request()->routeIs('etudiants.soutenances.index') ? 'active' : '' }}">
                Soutenances
            </a>
            <a href="{{ route('etudiants.memoires-corriges.index') }}" 
               class="nav-link {{ request()->routeIs('etudiants.memoires-corriges.index') ? 'active' : '' }}">
                Mémoire Corrigé
            </a>
        </div>

        <!-- Contenu -->
        <div class="bg-white rounded-b-lg shadow-sm p-6">
            @yield('tab-content')
        </div>
    </div>
@endsection

{{-- @section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fichier');
            const dropzone = document.getElementById('dropzone');
            const fileNameDisplay = document.getElementById('file-name');
            const fileProgress = document.getElementById('file-progress');
            const progressBar = fileProgress?.querySelector('div');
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

            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                if (!fileInput.files.length || !updateFileName(fileInput.files[0])) {
                    e.preventDefault();
                    showError('Veuillez sélectionner un fichier PDF valide.');
                }
            });
        });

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
@endsection --}}


{{-- @extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   Accès - Dépôt Mémoire 
@endsection

@section('top-image')
<style>
    .haut {
        background-image: url('{{ asset('images/bibliothèque/depot-memoiref.jpg') }}');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>
@endsection

@section('title')
Accès sécurisé - Dépôt Mémoire 
@endsection

@section('styles')
<style>
    .step-indicator {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
    }
    .step {
        display: flex;
        align-items: center;
    }
    .step-number {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
        margin-right: 0.5rem;
    }
    .step-active .step-number {
        background-color: #02195e;
        color: white;
    }
    .step-completed .step-number {
        background-color: #10b981;
        color: white;
    }
    .step-inactive .step-number {
        background-color: #e5e7eb;
        color: #6b7280;
    }
    .step-title {
        font-size: 0.875rem;
        font-weight: 500;
    }
    .step-active .step-title {
        color: #111827;
    }
    .step-inactive .step-title {
        color: #6b7280;
    }
    .step-completed .step-title {
        color: #38a169;
    }
    .progress-bar {
        flex: 1;
        height: 0.25rem;
        background-color: #e5e7eb;
        margin: 0 1rem;
        border-radius: 0.125rem;
        position: relative;
    }
    .progress-fill {
        position: absolute;
        height: 100%;
        background-color: #02195e;
        transition: width 0.3s ease-in-out;
        border-radius: 0.125rem;
    }
    .form-container {
        max-width: 32rem;
        margin: 0 auto;
    }
    .spinner {
        width: 1.25rem;
        height: 1.25rem;
        border: 2px solid white;
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .form-input {
        display: block;
        width: 100%;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        line-height: 1.5;
        color: #111827;
        background-color: #fff;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .form-input:focus {
        border-color: #02195e;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    }
    .btn {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        font-size: 1rem;
        border-radius: 0.375rem;
        transition: all 0.15s ease-in-out;
        cursor: pointer;
    }
    .btn-primary {
        background-color: #02195e;
        color: white;
    }
    .btn-primary:hover {
        background-color: #1e40af;
    }
    .btn-secondary {
        background-color: #e5e7eb;
        color: #374151;
    }
    .btn-secondary:hover {
        background-color: #d1d5db;
    }
    .btn-disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')

<div class="px-5 md:px-10 lg:px-20 py-8">
    <div class="md:text-lg font-normal leading-8 text-justify mb-8">
        <span class="uppercase font-bold text-bleu">Bienvenue sur la plateforme de dépôt de mémoires.</span>
        <br>
        Pour commencer le processus de dépôt, veuillez saisir votre matricule étudiant dans le champ ci-dessous. Un code de confirmation vous sera immédiatement envoyé à l’adresse mail renseignée lors de votre inscription afin de sécuriser l’accès au formulaire.
    </div>

    <!-- Step Indicator -->
    <div class="step-indicator">
        <div class="step step-active" id="step1-indicator">
            <div class="step-number">1</div>
            <div class="step-title">Matricule</div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" id="progress-bar" style="width: 0%"></div>
        </div>
        <div class="step step-inactive" id="step2-indicator">
            <div class="step-number">2</div>
            <div class="step-title">Code de vérification</div>
        </div>
    </div>

    <!-- Step 1: Matricule Form -->
    <div class="form-container" id="matricule-form">
        <form id="check-matricule-form" onsubmit="checkMatricule(event)">
            <div class="mb-6 ">
                <label for="matricule" class="block font-bold text-bleu mb-2">Numéro matricule</label>
                <input type="text" id="matricule" name="matricule" autofocus required
                    class="form-input"
                    placeholder="Ex: 10960000">
            </div>
            <div class="flex justify-end">
                <button id="matricule-submit-btn" type="submit" class="btn btn-primary">
                    <span id="spinner-matricule" class="spinner mr-2 hidden"></span>
                    <span>Continuer</span>
                </button>
            </div>
            <p id="matricule-error" class="text-red-500 text-sm mt-3 hidden"></p>
        </form>
    </div>

    <!-- Step 2: Code Form -->
    <div class="form-container hidden" id="code-form">
        <div id="email-display" class="mb-4 text-sm text-gray-600"></div>
        <form id="verify-code-form" onsubmit="verifyCode(event)">
            <div class="mb-6">
                <label for="code" class="block font-bold text-bleu mb-2">Code reçu par mail</label>
                <input type="text" id="code" name="code" required
                    class="form-input"
                    placeholder="Ex: 123456">
                <input type="hidden" id="origin" name="origin_route" value="depot-memoire"> 

            </div>
            <div class="flex justify-between">
                <button type="button" onclick="goBackToStep1()" class="btn btn-secondary">
                    Retour
                </button>
                <button type="submit" class="btn btn-primary">
                    <span id="spinner-code" class="spinner mr-2 hidden"></span>
                    <span>Valider</span>
                </button>
            </div>
            <p id="code-error" class="text-red-500 text-sm mt-3 hidden"></p>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const matriculeForm = document.getElementById('matricule-form');
    const codeForm = document.getElementById('code-form');
    const step1Indicator = document.getElementById('step1-indicator');
    const step2Indicator = document.getElementById('step2-indicator');
    const progressBar = document.getElementById('progress-bar');
    const emailDisplay = document.getElementById('email-display');
    
    // Pour masquer partiellement l'adresse email
    function maskEmail(email) {
        const atIndex = email.indexOf('@');
        if (atIndex === -1) return email;
        const firstPart = email.substring(0, 2); 
        const lastPart = email.substring(atIndex - 1, atIndex);
        const domain = email.substring(atIndex);
        const maskedMiddle = '*'.repeat(Math.max(0, atIndex - 3));
        return `${firstPart}${maskedMiddle}${lastPart}${domain}`;
    }
    
    function updateStepIndicator(currentStep) {
        if (currentStep === 1) {
            step1Indicator.className = 'step step-active';
            step2Indicator.className = 'step step-inactive'; 
            progressBar.style.width = '0%';
        } else if (currentStep === 2) {
            step1Indicator.className = 'step step-completed';
            step2Indicator.className = 'step step-active';
            progressBar.style.width = '100%';
        }
    }
    
    function goBackToStep1() {
        matriculeForm.classList.remove('hidden');
        codeForm.classList.add('hidden');
        document.getElementById('matricule-error').classList.add('hidden');
        document.getElementById('code-error').classList.add('hidden');
        document.getElementById('code').value = '';
        updateStepIndicator(1);
    }
    
    function checkMatricule(event) {
        event.preventDefault();
        const matricule = document.getElementById('matricule').value;
        const btn = document.getElementById('matricule-submit-btn');
        const spinner = document.getElementById('spinner-matricule');
        const errorElement = document.getElementById('matricule-error');
        if (!matricule) {
            errorElement.textContent = 'Veuillez entrer votre matricule';
            errorElement.classList.remove('hidden');
            return;
        }
        btn.disabled = true;
        btn.classList.add('btn-disabled');
        spinner.classList.remove('hidden');
        errorElement.classList.add('hidden');
        // Création des données de formulaire pour une compatibilité optimale
        const formData = new FormData();
        formData.append('matricule', matricule);
        formData.append('_token', '{{ csrf_token() }}');
        fetch("{{ route('reclamation.postMatricule') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw response;
            }
            return response.json();
        })
        .then(data => {
            matriculeForm.classList.add('hidden');
            codeForm.classList.remove('hidden');
            if (data.email) {
                emailDisplay.innerHTML = `Un code a été envoyé à <strong>${maskEmail(data.email)}</strong>`;
            }
            updateStepIndicator(2);
            setTimeout(() => {
                document.getElementById('code').focus();
            }, 100);
        })
        .catch(async error => {
            try {
                const data = await error.json();
                errorElement.textContent = data.error || 'Matricule invalide ou introuvable';
            } catch (e) {
                errorElement.textContent = 'Une erreur s\'est produite. Veuillez réessayer.';
            }
            errorElement.classList.remove('hidden');
        })
        .finally(() => {
            btn.disabled = false;
            btn.classList.remove('btn-disabled');
            spinner.classList.add('hidden');
        });
    }
    
    function verifyCode(event) {
        event.preventDefault();
        const code = document.getElementById('code').value;
        const origin_route = document.getElementById('origin').value;
        const btn = event.target.querySelector('button[type="submit"]');
        const spinner = document.getElementById('spinner-code');
        const errorElement = document.getElementById('code-error');
        if (!code) {
            errorElement.textContent = 'Veuillez entrer le code reçu par email';
            errorElement.classList.remove('hidden');
            return;
        }
        btn.disabled = true;
        btn.classList.add('btn-disabled');
        spinner.classList.remove('hidden');
        errorElement.classList.add('hidden');
        // Création des données de formulaire pour une compatibilité optimale
        const formData = new FormData();
        formData.append('code', code);
        formData.append('origin_route', origin_route);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append(origin)
        fetch("{{ route('reclamation.verifyCode') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw response;
            }
            return response.json();
        })
        .then(data => {
            window.location.href = data.redirect || "{{ route('form-licence') }}";
        })
        .catch(async error => {
            try {
                const data = await error.json();
                errorElement.textContent = data.error || 'Code invalide. Veuillez réessayer.';
            } catch (e) {
                errorElement.textContent = 'Une erreur s\'est produite. Veuillez réessayer.';
            }
            errorElement.classList.remove('hidden');
        })
        .finally(() => {
            btn.disabled = false;
            btn.classList.remove('btn-disabled');
            spinner.classList.add('hidden');
        });
    }
    // Initialize with step 1
    updateStepIndicator(1);
</script>
@endsection --}}