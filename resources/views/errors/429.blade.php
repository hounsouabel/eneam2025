@extends('layouts.auth')

@section('title', 'Trop de requêtes')

@section('content')
    <div class="w-full max-w-md mx-auto">
        <h2 class="text-3xl font-bold text-gray-900 text-center">Trop de tentatives</h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Vous avez effectué trop de tentatives de connexion. Veuillez réessayer dans <span id="seconds">{{ session('seconds', 60) }}</span> secondes.
        </p>
        <div class="mt-6 text-center">
            <a href="{{ route('login') }}"
               class="font-medium text-blue-600 hover:text-blue-500">
                Retour à la connexion
            </a>
        </div>
    </div>
@endsection