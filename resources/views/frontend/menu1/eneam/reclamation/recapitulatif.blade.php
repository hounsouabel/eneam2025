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
        <a href="#" class="bg-bleu hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-md transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Retour
        </a>
    </div>


    <!-- Liste des réclamations redessinée -->
    <div id="recap-list" class="space-y-6 mb-10">
        <div class="space-y-6 mb-10">
        <!-- Réclamation 1 -->
        <div class="bg-white p-6 rounded-xl shadow-md border-l-8 border-blue-500 hover:shadow-lg transition-all">
            <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <h2 id="recap-ecue" class="text-xl font-bold text-gray-800"></h2>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-start gap-2 mb-2">
                            <span class="text-gray-500 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <p class="text-gray-600"><span class="font-medium">Motif:</span> <span id="recap-motif"></span></p>
                        </div>
                        <div class="flex items-start gap-2 mt-2">
                            <span class="text-gray-500 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <p class="text-gray-600"><span class="font-medium">Commentaire:</span> <span id="recap-commentaire"></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Bouton Valider amélioré -->
    <div class="flex justify-end mt-8">
        <a href="#" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg shadow-md transition-all flex items-center gap-2 group">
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Récupère les données du localStorage (stockées lors du clic sur "Suivant" dans le formulaire)
    const reclamations = JSON.parse(localStorage.getItem('reclamations') || '[]');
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
                        <h2 class="text-xl font-bold text-gray-800">${rec.matiere ? rec.matiere : ''}</h2>
                        ${reclamations.length > 1 ? `<span class="text-xs text-gray-400 ml-2">Réclamation ${idx + 1}</span>` : ''}
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-start gap-2 mb-2">
                            <span class="text-gray-500 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <p class="text-gray-600"><span class="font-medium">Motif:</span> <span>${rec.motif ? rec.motif : ''}</span></p>
                        </div>
                        <div class="flex items-start gap-2 mt-2">
                            <span class="text-gray-500 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <p class="text-gray-600"><span class="font-medium">Commentaire:</span> <span>${rec.commentaire ? rec.commentaire : ''}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        recapList.appendChild(bloc);
    });
});
</script>
@endsection