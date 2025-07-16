@extends('layouts.auth')

@section('title', 'Accès Étudiant')

@section('content')

    <button onclick="goBack()"
        class="fixed top-4 left-4 z-10 py-2 px-4 flex rounded-md shadow-lg sm:shadow-none  items-center bg-white space-x-1 text-gray-600 hover:text-gray-800 transition duration-300 group sm:static sm:mb-6">
        <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition duration-300" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        <span class="font-medium group-hover:underline underline-offset-8 transition duration-300">Page précédente</span>
    </button>

    <div class="flex flex-col h-full border">
        <!-- Top Section - Welcome Content -->
        <div class="flex-1 flex flex-col items-center justify-center px-8 py-6">

            <div class="max-w-md text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Connexion Étudiant</h2>
                <p class="text-gray-600 mb-6">Accédez à votre tableau de bord pour consulter votre planning, assignation et
                    documents.</p>
            </div>
        </div>

        <!-- Bottom Section - Authentication Form -->
        <div class="w-full bg-white border-gray-200 p-8">

            <!-- Step Indicator -->
            <div class="mb-6 max-w-md mx-auto">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <div id="step1-indicator"
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold">
                            1</div>
                        <span class="ml-2 text-sm font-medium text-gray-900">Matricule</span>
                    </div>
                    <div class="flex-1 mx-4">
                        <div class="h-1 bg-gray-200 rounded">
                            <div id="progress-bar" class="h-1 bg-blue-600 rounded transition-all duration-300"
                                style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div id="step2-indicator"
                            class="w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-sm font-semibold">
                            2</div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Code</span>
                    </div>
                </div>
            </div>

            <!-- Step 1: Matricule Form -->
            <div id="matricule-form" class="max-w-md mx-auto">
                <h3 class="text-xl font-semibold text-gray-800 mb-6 text-center">Entrez votre matricule</h3>
                <form id="check-matricule-form" onsubmit="checkMatricule(event)">
                    <div class="mb-6">
                        <label for="matricule" class="block text-sm font-medium text-gray-700 mb-2">Matricule
                            étudiant</label>
                        <input type="text" id="matricule" name="matricule" autofocus
                            class="w-full rounded-lg border shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 focus:ring-offset-white px-4 py-3 text-lg"
                            required placeholder="Ex. 10960000">
                    </div>
                    <button id="matricule-submit-btn" type="submit"
                        class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition duration-300 text-lg flex items-center justify-center space-x-2">
                        <span
                            class="spinner hidden w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        <span>Envoyer le code</span>
                    </button>
                    <p id="matricule-error" class="text-red-500 text-sm mt-3 hidden"></p>
                </form>
            </div>

            <!-- Step 2: Verification Code Form -->
            <div id="code-form" class="hidden max-w-md mx-auto">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 text-center">Code de vérification</h3>
                <p id="email-hint" class="text-sm text-gray-600 mb-6 text-center"></p>

                <form id="verify-code-form" onsubmit="verifyCode(event)">
                    <div class="mb-6">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Code de vérification (6
                            chiffres)</label>
                        <input type="text" id="code" name="code" maxlength="6" pattern="[0-9]{6}"
                            class="w-full rounded-lg border shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 focus:ring-offset-white px-4 py-3 text-lg text-center tracking-widest"
                            required placeholder="000000">
                    </div>

                    <!-- Resend Code -->
                    <div class="mb-6 text-center">
                        <button type="button" id="resend-btn" onclick="resendCode()"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium disabled:text-gray-400 disabled:cursor-not-allowed">
                            Renvoyer le code
                        </button>
                        <span id="resend-timer" class="text-sm text-gray-500 hidden"></span>
                    </div>

                    <div class="flex space-x-3">
                        <button type="button" onclick="goBackToStep1()"
                            class="flex-1 bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-300 transition duration-300">
                            Retour
                        </button>
                        <button type="submit" id="code-submit-btn"
                            class="flex-1 bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center space-x-2">
                            <span
                                class="spinner hidden w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            <span>Valider</span>
                        </button>
                    </div>
                    <p id="code-error" class="text-red-500 text-sm mt-3 hidden"></p>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const matriculeForm = document.getElementById('matricule-form');
        const matriculeError = document.getElementById('matricule-error');

        const codeForm = document.getElementById('code-form');
        const codeError = document.getElementById('code-error');
        const emailHint = document.getElementById('email-hint');

        const step1Indicator = document.getElementById('step1-indicator');
        const step2Indicator = document.getElementById('step2-indicator');
        const progressBar = document.getElementById('progress-bar');

        let resendTimer = null;
        let resendCountdown = 0;

        function goBack() {
            if (window.history.length > 2) {
                window.history.back();
            } else {
                window.location.href = '/';
            }
        }

        function updateButtonPosition() {
            const backButton = document.querySelector('button[onclick="goBack()"]');
            if (window.innerWidth >= 640) { // sm breakpoint
                document.body.style.paddingTop = '0';
            } else {
                document.body.style.paddingTop = '40px'; // Space for fixed button
            }
        }

        function updateStepIndicator(currentStep) {
            if (currentStep === 1) {
                // Step 1 active
                step1Indicator.className =
                    'w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold';
                step1Indicator.innerHTML = '1';
                step2Indicator.className =
                    'w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-sm font-semibold';
                step2Indicator.innerHTML = '2';
                step1Indicator.nextElementSibling.className = 'ml-2 text-sm font-medium text-gray-900';
                step2Indicator.nextElementSibling.className = 'ml-2 text-sm font-medium text-gray-500';
                progressBar.style.width = '0%';
            } else if (currentStep === 2) {
                // Step 2 active
                step1Indicator.className =
                    'w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-semibold';
                step1Indicator.innerHTML = '✓';
                step2Indicator.className =
                    'w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold';
                step2Indicator.innerHTML = '2';
                step1Indicator.nextElementSibling.className = 'ml-2 text-sm font-medium text-green-600';
                step2Indicator.nextElementSibling.className = 'ml-2 text-sm font-medium text-gray-900';
                progressBar.style.width = '100%';
            }
        }

        function goBackToStep1() {
            matriculeForm.classList.remove('hidden');
            matriculeError.classList.add('hidden');

            codeForm.classList.add('hidden');
            codeError.classList.add('hidden');
            document.getElementById('code').value = '';

            clearResendTimer();
            updateStepIndicator(1);
        }

        function startResendTimer() {
            resendCountdown = 60;
            const resendBtn = document.getElementById('resend-btn');
            const resendTimerEl = document.getElementById('resend-timer');

            resendBtn.disabled = true;
            resendBtn.classList.add('disabled:text-gray-400', 'disabled:cursor-not-allowed');
            resendTimerEl.classList.remove('hidden');

            resendTimer = setInterval(() => {
                resendCountdown--;
                resendTimerEl.textContent = `(${resendCountdown}s)`;

                if (resendCountdown <= 0) {
                    clearResendTimer();
                }
            }, 1000);
        }

        function clearResendTimer() {
            if (resendTimer) {
                clearInterval(resendTimer);
                resendTimer = null;
            }

            const resendBtn = document.getElementById('resend-btn');
            const resendTimerEl = document.getElementById('resend-timer');

            resendBtn.disabled = false;
            resendBtn.classList.remove('disabled:text-gray-400', 'disabled:cursor-not-allowed');
            resendTimerEl.classList.add('hidden');
            resendCountdown = 0;
        }

        function checkMatricule(event) {
            event.preventDefault();

            const matricule = document.getElementById('matricule').value;
            const btn = document.getElementById('matricule-submit-btn');
            const spinner = btn.querySelector('.spinner');
            const text = btn.querySelector('span:last-child');

            btn.disabled = true;
            btn.classList.add('cursor-not-allowed');

            spinner.classList.remove('hidden');
            text.textContent = 'Envoi en cours...';
            matriculeError.classList.add('hidden');
            matriculeError.textContent = '';

            fetch("{{ route('check-matricule') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        matricule
                    })
                })
                .then(response => {
                    if (!response.ok) throw response;
                    return response.json();
                })
                .then(data => {
                    matriculeForm.classList.add('hidden');
                    codeForm.classList.remove('hidden');
                    emailHint.textContent = `Code envoyé à ${data.email_hint}`;
                    updateStepIndicator(2);
                    startResendTimer();

                    setTimeout(() => {
                        document.getElementById('code').focus();
                    }, 100);
                })
                .catch(async error => {
                    const data = await error.json();
                    matriculeError.textContent = data.error || 'Erreur serveur';
                    matriculeError.classList.remove('hidden');
                }).finally(() => {
                    btn.disabled = false;
                    spinner.classList.add('hidden');
                    btn.classList.remove('cursor-not-allowed');
                    text.textContent = 'Envoyer le code';
                });
        }

        function verifyCode(event) {
            event.preventDefault();

            const code = document.getElementById('code').value;
            const btn = document.getElementById('code-submit-btn');
            const spinner = btn.querySelector('.spinner');
            const text = btn.querySelector('span:last-child');

            btn.disabled = true;
            spinner.classList.remove('hidden');
            text.textContent = 'Vérification...';
            codeError.classList.add('hidden');
            codeError.textContent = '';

            fetch("{{ route('verify-answer') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        answer: code
                    })
                })
                .then(response => {
                    if (!response.ok) throw response;
                    return response.json();
                })
                .then(data => {
                    // window.location.href = data.redirect;
                    location.replace(data.redirect);
                })
                .catch(async error => {
                    const data = await error.json();
                    codeError.textContent = data.error || 'Erreur serveur';
                    codeError.classList.remove('hidden');
                })
                .finally(() => {
                    btn.disabled = false;
                    spinner.classList.add('hidden');
                    text.textContent = 'Valider';
                });
        }

        function resendCode() {
            const resendBtn = document.getElementById('resend-btn');

            if (resendBtn.disabled) return;

            fetch("{{ route('resend-code') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => {
                    if (!response.ok) throw response;
                    return response.json();
                })
                .then(data => {
                    // Show success message
                    codeError.textContent = '';
                    codeError.classList.add('hidden');
                    startResendTimer();
                })
                .catch(async error => {
                    const data = await error.json();
                    codeError.textContent = data.error || 'Erreur lors du renvoi';
                    codeError.classList.remove('hidden');
                });
        }

        // Auto-format code input (only numbers)
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
        });

        // Initialize with step 1
        updateStepIndicator(1);
        updateButtonPosition();
        window.addEventListener('resize', updateButtonPosition);
    </script>
@endsection
