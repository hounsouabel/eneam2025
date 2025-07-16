@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   Récapitulatif des Réclamations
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
  Mes Réclamations Académiques
@endsection

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- En-tête amélioré -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 leading-tight">
                Récapitulatif de vos réclamations
            </h1>
            <p class="text-gray-500 mt-2">Voulez vous ajouter ou modifier une réclamation? Cliquez sur Retour</p>
        </div>
        <a href="#" id="btn-retour-recap" class="bg-bleu hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-md transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Retour
        </a>
    </div>

    <!-- Liste des réclamations redessinée -->
    <div id="recap-list" class="space-y-6 mb-10"></div>

    <!-- Modal de confirmation -->
    <div id="confirmation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl border border-gray-200 w-80 flex flex-col items-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Confirmation</h3>
            <p class="text-gray-600 text-center mb-6">Êtes-vous sûr de vouloir enregistrer votre réclamation&nbsp;?</p>
            <div class="flex gap-4">
                <button class="flex" id="cancel-modal-btn">
                    <label class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium cursor-pointer hover:cursor-pointer py-2 px-4 rounded transition-colors">Annuler</label>
                </button>
                <button id="confirm-modal" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded transition-colors">
                    Confirmer
                </button>
            </div>
        </div>
    </div>

    <!-- Bouton Valider amélioré -->
    <div class="flex justify-center mb-24">
        <a href="#" id="btn-valider-recap" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg shadow-md transition-all flex items-center gap-2 group">
            Valider
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </a>
    </div>

    <!-- Message si aucune réclamation -->
    <div class="text-center py-16" id="no-reclamations" style="display: none;">
        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune réclamation trouvée</h3>
        <p class="text-gray-500 max-w-md mx-auto">Vous n'avez effectué aucune réclamation pour le moment.</p>
    </div>

    <div id="already-submitted-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl border border-gray-200 w-80 flex flex-col items-center">
        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20h.01" />
            </svg>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-2">Réclamation déjà soumise</h3>
        <p class="text-gray-600 text-center mb-6" id="already-submitted-message">
            Vous avez déjà soumis une réclamation et ne pouvez plus en déposer une nouvelle.
        </p>
        <button id="close-already-submitted-modal" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded transition-colors">
            Fermer
        </button>
    </div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Affichage des réclamations
    const reclamations = JSON.parse(localStorage.getItem('pdf_reclamations') || '[]');
    const recapList = document.getElementById('recap-list');

    if (!reclamations.length) {
        document.getElementById('no-reclamations').style.display = 'block';
        recapList.innerHTML = '';
        return;
    }

    document.getElementById('no-reclamations').style.display = 'none';
    recapList.innerHTML = '';

    reclamations.forEach((rec, idx) => {
        const bloc = document.createElement('div');
        bloc.className = "bg-white p-6 rounded-xl shadow-md border-l-8 border-blue-500 hover:shadow-lg transition-all";
        bloc.innerHTML = `
            <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <h2 class="text-xl font-bold text-gray-800">${rec.matiere || ''}</h2>
                        ${reclamations.length > 1 ? `<span class="text-xs text-gray-400 ml-2">Réclamation ${idx + 1}</span>` : ''}
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-start gap-2 mb-2">
                            <span class="text-gray-500 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <p class="text-gray-600"><span class="font-medium">Motif:</span> <span>${rec.motif || '-'}</span></p>
                        </div>
                        <div class="flex items-start gap-2 mt-2">
                            <span class="text-gray-500 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <p class="text-gray-600"><span class="font-medium">Commentaire:</span> <span>${rec.commentaire || '-'}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        recapList.appendChild(bloc);
    });

    // Affichage du modal de confirmation au clic sur "Valider"
    document.getElementById('btn-valider-recap').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('confirmation-modal').classList.remove('hidden');
    });

    // Annuler la confirmation
    document.getElementById('cancel-modal-btn').addEventListener('click', function() {
        document.getElementById('confirmation-modal').classList.add('hidden');
    });

    // Confirmer l'enregistrement
    document.getElementById('confirm-modal').addEventListener('click', function() {
        document.getElementById('confirmation-modal').classList.add('hidden');

        // Récupérer les données étudiant
        const studentInfo = JSON.parse(localStorage.getItem('pdf_student_info') || '{}');
        const reclamations = JSON.parse(localStorage.getItem('pdf_reclamations') || '[]');

        // Vérification des champs obligatoires
        if (!studentInfo.name || !studentInfo.firstname || !studentInfo.matricule || !studentInfo.major) {
            alert("Informations étudiant incomplètes.");
            return;
        }
        if (!Array.isArray(reclamations) || reclamations.length === 0) {
            alert("Aucune réclamation à enregistrer.");
            return;
        }

        // Prépare le payload pour l'API
        const payload = {
            nom: studentInfo.name,
            prenom: studentInfo.firstname,
            matricule: studentInfo.matricule,
            classe: studentInfo.major,
            classe_id: localStorage.getItem('classe_id') || '',
            etudiant_id: localStorage.getItem('etudiant_id') || '',
            reclamations: reclamations
        };

        // Appel API pour enregistrer la réclamation
        fetch('/api/gestionreclamation/enregistrer-reclamations', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
    if (data.success && data.data.qr_code_token) {
        localStorage.setItem('pdf_qr_code_token', data.data.qr_code_token);
        window.location.href = "/reclamation/voir/" + data.data.qr_code_token;
    } else {
        // Affiche un modal si déjà soumis
        if (data.message && data.message.includes('déjà soumis')) {
            showAlreadySubmittedModal(data.message);
        } else {
            alert(data.message || "Erreur lors de l'enregistrement.");
        }
    }
})
        .catch(() => {
            alert("Erreur lors de l'enregistrement. Veuillez réessayer.");
        });
    });

    function showAlreadySubmittedModal(message) {
    const modal = document.getElementById('already-submitted-modal');
    document.getElementById('already-submitted-message').textContent = message;
    modal.classList.remove('hidden');
    document.getElementById('close-already-submitted-modal').onclick = function() {
        modal.classList.add('hidden');
    };
}

    // Bouton Retour
    document.getElementById('btn-retour-recap').addEventListener('click', function(e) {
        e.preventDefault();
        window.history.back();
    });
});
</script>
@endsection