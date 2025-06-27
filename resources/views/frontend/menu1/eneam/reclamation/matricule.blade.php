@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
   Réclamation - Accès sécurisé
@endsection

@section('top-image')
<style>
    .haut {
        background-image: url(' {{ asset('images/img_bolore2.jpg') }} ');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>
@endsection

@section('title')
  Réclamation - Accès sécurisé
@endsection

@section('content')
<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
       Pour déposer une réclamation, merci d’entrer votre numéro matricule. Un code de confirmation vous sera immédiatement envoyé à l’adresse mail renseignée lors de votre inscription afin de sécuriser l’accès au formulaire.
        <form action="{{ route('reclamation.postMatricule') }}" method="post" class="row">
            @csrf

            <!-- Champ matricule -->
            <div class="w-full mt-5 mb-10">
                <label for="matricule" class="block font-bold text-bleu mb-2">Numéro matricule</label>
                <input type="text" required id="matricule" name="matricule"
                    class="block w-full px-3 py-3 text-lg bg-transparent border border-blue-500 rounded-sm focus:outline-none focus:ring-0 focus:border-blue-500"
                    placeholder="" />
            </div>

            <!-- Boutons -->
            <div class="flex justify-between items-center font-Poppins my-5">
                <a href="{{ route('reclamation') }}">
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