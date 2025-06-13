@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
   Délibération - Consultation
@endsection
{{-- titre de la page dans le lien --}}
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
@php
    if (!function_exists('masquerEmail')) {
        function masquerEmail($email) {
            $atPos = strpos($email, '@');
            if ($atPos === false) return $email;
            $first = substr($email, 0, 2);
            $last = substr($email, $atPos - 1, 1);
            $domain = substr($email, $atPos);
            return $first . str_repeat('*', max(0, $atPos - 3)) . $last . $domain;
        }
    }
@endphp

@section('content')

<div>
    <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
  
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        
        <form action="{{ route('deliberation.resultats') }}" method="post" class="row">
            @csrf

            <!-- Champ code -->
            <div class="w-full">
                <label for="code" class="block font-bold text-bleu mb-2">
                    Code reçu par mail ({{ masquerEmail($etudiant->email) }})
                </label>
                <input type="text" id="code" name="code" required
                    class="block w-full px-3 py-3 text-lg bg-transparent border border-blue-500 rounded-sm focus:outline-none focus:ring-0 focus:border-blue-500"
                    placeholder="" />
            </div>

            <!-- Boutons -->
            <div class="flex justify-between items-center font-Poppins my-5">
                <a href="{{ route('deliberation.index') }}">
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
