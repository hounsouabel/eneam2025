@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
   PV - Reprises - Réclamations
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
  Résultats
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
<div class="container mx-auto mt-10">
    <h2 class="text-2xl font-bold text-center text-blue-600">Accès à la consultation des délibérations</h2>
    
    <form action="{{ route('deliberation.verification') }}" method="POST" class="mt-6 max-w-md mx-auto bg-white p-6 rounded shadow">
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
