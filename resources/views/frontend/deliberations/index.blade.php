@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
   Délibération - Consultation
@endsection
{{-- titre de la page dans le lien --}}
@section('top-image')
<style>
      /* @media (min-width: 768px) {
        .md\:h-96 {
            height: 100vh;
        }
        } */
    .haut {
        background-image: url(' {{ asset('images/img_bolore2.jpg') }} ');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>
@endsection

{{-- titre de la page dans le lien --}}
@section('title')
  Délibération - Consultation
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')

<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
       Pour consulter vos notes, merci d’entrer votre numéro matricule. Un code de confirmation vous sera immédiatement envoyé au mail que vous avez renseigné lors de votre inscription afin de sécuriser l’accès à vos résultats.
        <form action="{{ route('deliberation.matricule') }}" method="post" class="row">
            @csrf

            <!-- Champ matricule -->
            <div class="w-full mt-5 mb-10">
                <label for="numero" class="block font-bold text-bleu mb-2">Numéro matricule</label>
                <input type="text" required id="matricule" name="matricule"
                    class="block w-full px-3 py-3 text-lg bg-transparent border border-blue-500 rounded-sm focus:outline-none focus:ring-0 focus:border-blue-500"
                    placeholder="" />
            </div>

            <!-- Boutons -->
            <div class="flex justify-between items-center font-Poppins my-5">
                <a href="route('index')">
                    <button type="button"
                        class="bg-gray-300 text-black rounded-sm px-5 py-3 transition duration-500 ease select-none hover:bg-gray-400 focus:outline-none focus:shadow-outline">
                        Retour
                    </button>
                </a>
                <button type="submit"
                    class="bg-bleu text-white rounded-sm px-5 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                    Valider
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
