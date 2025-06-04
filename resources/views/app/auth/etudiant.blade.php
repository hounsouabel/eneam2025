@extends('layouts.auth')

@section('title', 'Accès Étudiant')

@section('content')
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
        <div class="w-full bg-white  border-gray-200 p-8">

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
                        <span class="ml-2 text-sm font-medium text-gray-500">Numéro</span>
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
                        <span>Continuer</span>
                    </button>
                    <p id="matricule-error" class="text-red-500 text-sm mt-3 hidden"></p>
                </form>
            </div>

            <!-- Step 2: Security Question Form -->
            <div id="question-form" class="hidden max-w-md mx-auto">
                <h3 class="text-xl font-semibold text-gray-800 mb-6 text-center">Question de sécurité</h3>
                <form id="verify-answer-form" onsubmit="verifyAnswer(event)">
                    <div class="mb-6">
                        <label id="question-label" class="block text-sm font-medium text-gray-700 mb-2"></label>
                        <input type="text" id="answer" name="answer"
                            class="w-full rounded-lg border shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 focus:ring-offset-white px-4 py-3 text-lg"
                            maxlength="4" required placeholder="Ex. 5678">
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" onclick="goBackToStep1()"
                            class="flex-1 bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-300 transition duration-300">
                            Retour
                        </button>
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                            Valider
                        </button>
                    </div>
                    <p id="answer-error" class="text-red-500 text-sm mt-3 hidden"></p>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const matriculeForm = document.getElementById('matricule-form');
        const matriculeError = document.getElementById('matricule-error');

        const questionForm = document.getElementById('question-form');
        const answerError = document.getElementById('answer-error');

        const step1Indicator = document.getElementById('step1-indicator');
        const step2Indicator = document.getElementById('step2-indicator');

        const progressBar = document.getElementById('progress-bar');

        function updateStepIndicator(currentStep) {
            if (currentStep === 1) {
                // Step 1 active
                step1Indicator.className =
                    'w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold';
                step2Indicator.className =
                    'w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-sm font-semibold';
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
                step1Indicator.nextElementSibling.className = 'ml-2 text-sm font-medium text-green-600';
                step2Indicator.nextElementSibling.className = 'ml-2 text-sm font-medium text-gray-900';
                progressBar.style.width = '100%';
            }
        }

        function goBackToStep1() {
            matriculeForm.classList.remove('hidden');
            matriculeError.classList.add('hidden');

            questionForm.classList.add('hidden');
            answerError.classList.add('hidden');
            document.getElementById('answer').value = '';
            updateStepIndicator(1);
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
            text.textContent = 'Chargement...';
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
                    questionForm.classList.remove('hidden');
                    document.getElementById('question-label').textContent = data.question;
                    updateStepIndicator(2);
                })
                .catch(async error => {
                    const data = await error.json();
                    matriculeError.textContent = data.error || 'Erreur serveur';
                    matriculeError.classList.remove('hidden');
                }).finally(() => {
                    btn.disabled = false;
                    spinner.classList.add('hidden');
                    btn.classList.remove('cursor-not-allowed');
                    text.textContent = 'Continuer';
                });
        }

        function verifyAnswer(event) {
            event.preventDefault();
            const answer = document.getElementById('answer').value;
            answerError.classList.add('hidden');
            answerError.textContent = '';

            fetch("{{ route('verify-answer') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        answer
                    })
                })
                .then(response => {
                    if (!response.ok) throw response;
                    return response.json();
                })
                .then(data => {
                    window.location.href = data.redirect;
                })
                .catch(async error => {
                    const data = await error.json();
                    answerError.textContent = data.error || 'Erreur serveur';
                    answerError.classList.remove('hidden');
                });
        }

        // Initialize with step 1
        updateStepIndicator(1);
    </script>
@endsection
