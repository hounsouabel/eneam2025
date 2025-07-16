@extends('frontend.front-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-6">Votre formulaire de réclamation</h2>
    <div class="flex flex-col items-center">
        <iframe src="{{ route('afficherPdfReclamation', ['token' => $qr_code_token]) }}" width="100%" height="700px" style="border:1px solid #ccc;"></iframe>
        <a href="{{ route('afficherPdfReclamation', ['token' => $qr_code_token]) }}" id="download-pdf-btn" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow" download>
            Télécharger le PDF
        </a>
    </div>
</div>

<!-- Modal de succès -->
<div id="success-modal" data-modal-control="custom" class="fixed inset-0 flex items-center justify-center z-50 bg-gray-600 bg-opacity-50">
    <div class="bg-white p-6 rounded-xl shadow-2xl border border-gray-200 w-80 flex flex-col items-center">
        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-2">Réclamation enregistrée</h3>
        <div id="extra-msg" class="w-full mb-4"></div>
        <a href="{{ route('suivie-reclamation') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-2">
            Suivi de ma réclamation
        </a>
        <button id="close-success-modal" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded transition-colors">
            Fermer
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cible uniquement le modal avec l'attribut personnalisé
    const modal = document.querySelector('[data-modal-control="custom"]');
    modal.style.display = 'flex';
    modal.style.visibility = 'visible';
    modal.style.opacity = '1';

    let extraMsg = document.getElementById('extra-msg');
    extraMsg.innerHTML = `
        <div class="mb-2 p-2 bg-green-50 rounded border border-green-200 text-green-700 text-sm">
            📧 Mail envoyé avec le QR code.
        </div>
        <div class="mb-2 p-2 bg-blue-50 rounded border border-blue-200 text-blue-700 text-sm">
            📱 Suivi disponible avec le QR code.
        </div>
    `;
    document.getElementById('close-success-modal').addEventListener('click', function() {
        modal.style.display = 'none';
    });
});
</script>
@endsection