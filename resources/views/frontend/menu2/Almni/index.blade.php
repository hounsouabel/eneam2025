@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Alumni - Etudiants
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
    Alumni Etudiant
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
@endsection

{{-- styles --}}
@section('scripts')
@endsection
