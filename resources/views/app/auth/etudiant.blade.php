@extends('layouts.auth') <!-- Assurez-vous que votre layout est dans resources/views/layouts/app.blade.php -->

@section('title', 'Accès Étudiant')

@section('style')
    <style>
        .modal {
            transition: opacity 0.3s ease;
        }
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5);
        }
        .modal-content {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .hidden { display: none; }
    </style>
@endsection

@section('content')
    <div class="flex flex-col items-center justify-center h-full">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Connexion Étudiant</h2>
        <p class="text-gray-600 mb-6 text-center">Accédez à votre tableau de bord pour consulter votre planning, assignation et documents.</p>
        <button type="button" class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300" onclick="openModal()">
            Accéder à mon compte
        </button>
    </div>

    <!-- Modal -->
    <div id="accessModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="modal-content bg-white rounded-lg w-full max-w-md mx-4 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Connexion Étudiant</h3>
                <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal()">&times;</button>
            </div>
            <!-- Formulaire matricule -->
            <div id="matricule-form">
                <form id="check-matricule-form" onsubmit="checkMatricule(event)">
                    <div class="mb-4">
                        <label for="matricule" class="block text-sm font-medium text-gray-700">Matricule étudiant</label>
                        <input type="text" id="matricule" name="matricule" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2" required placeholder="Ex. 10960000">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition duration-300">Vérifier</button>
                    <p id="matricule-error" class="text-red-500 text-sm mt-2 hidden"></p>
                </form>
            </div>
            <!-- Formulaire question -->
            <div id="question-form" class="hidden">
                <form id="verify-answer-form" onsubmit="verifyAnswer(event)">
                    <div class="mb-4">
                        <label id="question-label" class="block text-sm font-medium text-gray-700"></label>
                        <input type="text" id="answer" name="answer" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2" maxlength="4" required placeholder="Ex. 5678">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition duration-300">Valider</button>
                    <p id="answer-error" class="text-red-500 text-sm mt-2 hidden"></p>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const modal = document.getElementById('accessModal');
        const matriculeForm = document.getElementById('matricule-form');
        const questionForm = document.getElementById('question-form');
        const matriculeError = document.getElementById('matricule-error');
        const answerError = document.getElementById('answer-error');

        function openModal() {
            matriculeForm.classList.remove('hidden');
            questionForm.classList.add('hidden');
            matriculeError.classList.add('hidden');
            answerError.classList.add('hidden');
            document.getElementById('matricule').value = '';
            document.getElementById('answer').value = '';
            document.getElementById('question-label').textContent = '';
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        function checkMatricule(event) {
            event.preventDefault();
            const matricule = document.getElementById('matricule').value;
            matriculeError.classList.add('hidden');
            matriculeError.textContent = '';

            fetch('/etudiant/check-matricule', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ matricule })
            })
            .then(response => {
                if (!response.ok) throw response;
                return response.json();
            })
            .then(data => {
                matriculeForm.classList.add('hidden');
                questionForm.classList.remove('hidden');
                document.getElementById('question-label').textContent = data.question;
            })
            .catch(async error => {
                const data = await error.json();
                matriculeError.textContent = data.error || 'Erreur serveur';
                matriculeError.classList.remove('hidden');
            });
        }

        function verifyAnswer(event) {
            event.preventDefault();
            const answer = document.getElementById('answer').value;
            answerError.classList.add('hidden');
            answerError.textContent = '';

            fetch('/etudiant/verify-answer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ answer })
            })
            .then(response => {
                if (!response.ok) throw response;
                return response.json();
            })
            .then(data => {
                closeModal();
                window.location.href = data.redirect;
            })
            .catch(async error => {
                const data = await error.json();
                answerError.textContent = data.error || 'Erreur serveur';
                answerError.classList.remove('hidden');
            });
        }

        // Fermer la modal en cliquant à l'extérieur
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    </script>
@endsection