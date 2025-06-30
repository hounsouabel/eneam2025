@extends('frontend.front-layout')
@extends('frontend.components.top-page')

{{-- Titre de l'onglet --}}
@section('top-title')
   Réclamations Étudiantes
@endsection

{{-- Image d'en-tête (identique) --}}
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

{{-- Titre principal --}}
@section('title')
  Réclamations Académiques
@endsection

{{-- Contenu --}}
@section('content')
<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
        <div class="my-5">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Réclamations Étudiantes</h3>
            <div class="w-20 h-2 md:h-4 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"></div>
        </div>

        {{-- Petit paragraphe --}}
        <p class="mb-8">
             Étudiant(e),  
            Vous avez une préoccupation à signaler ? Vous pouvez soumettre, suivre et gérer vos réclamations en toute simplicité.
            Choisissez l'option correspondante ci-dessous.
        </p>

        {{-- Deux boutons --}}
        <div class="flex flex-col md:flex-row gap-4 font-Poppins my-5">
            {{-- Bouton 1 --}}
            <a href="{{ route('reclamation.matricule') }}"
                class="bg-bleu text-white text-center rounded-sm px-6 py-3 ">
                Déposer une réclamation
            </a>

            {{-- Bouton 2 --}}
            <a href="{{ route('suivie-reclamation') }}"
                class="bg-bleu text-white text-center rounded-sm px-6 py-3">
                Suivre mes réclamations
            </a>
        </div>
         {{-- Bouton de retour --}}
        <div class="flex font-Poppins my-5">
            <a href="{{ route('welcome') }}"
                class="bg-bleu text-white text-center rounded-sm px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                Retour
            </a>
        </div>

    </div>
</div>
@endsection