@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   Délibération - Consultation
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
  Délibération - Consultation
@endsection

@section('links')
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
        background-color: #1a56db;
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
        color: #10b981;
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
        background-color: #1a56db;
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
        border-color: #1a56db;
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
        background-color: #1a56db;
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
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    
    <div class="md:text-lg font-normal leading-8 text-justify mb-8">
        Pour consulter vos notes, merci d'entrer votre numéro matricule. Un code de confirmation vous sera immédiatement envoyé au mail que vous avez renseigné lors de votre inscription afin de sécuriser l'accès à vos résultats.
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
            <div class="mb-6">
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
        
        fetch("{{ route('deliberation.matricule') }}", {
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
        formData.append('_token', '{{ csrf_token() }}');
        
        fetch("{{ route('deliberation.resultats') }}", {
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
            window.location.href = data.redirect || "{{ route('deliberation.resultats') }}";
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
@endsection
