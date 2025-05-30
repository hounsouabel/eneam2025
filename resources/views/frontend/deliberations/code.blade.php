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
        Veuillez entrer le code reçu par mail ({{ masquerEmail('comlan@gmail.com') }})

        <form action="{{ route('deliberation.code') }}" method="post" class="row">
            @csrf

            <!-- Champ code -->
            <div class="w-full mt-10">
                <label for="code" class="block font-bold text-bleu mb-2">
                    Code reçu par mail 
                </label>
                <input type="text" id="code" name="code" required
                    class="block w-full px-3 py-3 text-lg bg-transparent border border-blue-500 rounded-sm focus:outline-none focus:ring-0 focus:border-blue-500"
                    placeholder="" />
            </div>

            <!-- Boutons -->
            <div class="flex justify-between items-center font-Poppins my-5">
                <button type="button"
                    class="bg-gray-300 text-black rounded-sm px-5 py-3 transition duration-500 ease select-none hover:bg-gray-400 focus:outline-none focus:shadow-outline">
                    Retour
                </button>
                <button type="submit"
                    class="bg-bleu text-white rounded-sm px-5 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                    Valider
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container mx-auto mt-10">
    <h2 class="text-2xl font-bold text-center text-blue-600">Accès à la consultation des délibérations</h2>
    
    <form action="{{ route('deliberation.index') }}" method="POST" class="mt-6 max-w-md mx-auto bg-white p-6 rounded shadow">
        @csrf
        <label for="matricule" class="block mb-2 font-semibold">Entrez votre Email :</label>
        <input type="text" name="matricule" id="matricule" class="w-full border p-2 rounded" required>

        <button type="submit" class="mt-4 w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Consulter</button>
    </form>
</div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
