@extends('layouts.auth') <!-- Updated to match the layout path -->

@section('title', 'Connexion')

@section('style')
    <style>
        .error-message {
            color: #e3342f;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
@endsection

@section('content')
    <div class="w-full max-w-md mx-auto">
        <h2 class="text-3xl font-bold text-gray-900 text-center">Connexion</h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Accédez à votre compte
        </p>

        <!-- Messages de session avec styles Bootstrap -->
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Display throttle error -->
        @error('throttle')
            <div class="mb-4 text-center text-sm text-red-600">
                {{ $message }}
            </div>
        @enderror

        <form class="mt-8 space-y-6" action="{{ route('auth.login') }}" method="POST">
            @csrf

            <!-- Champ Email -->
            <div>
                <label for="email" class="block text-sm FONT-medium text-gray-700">Adresse e-mail</label>
                <div class="mt-1">
                    <input id="email" name="email" type="email" autocomplete="email" required autofocus
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none input-focus sm:text-sm"
                        placeholder="votre@email.com" value="{{ old('email') }}">
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Champ Mot de passe -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                <div class="mt-1">
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none input-focus sm:text-sm"
                        placeholder="••••••••">
                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Options supplémentaires -->
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">Se souvenir de moi</label>
                </div>

                {{-- <div class="text-sm">
                    <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:text-blue-500">
                        Mot de passe oublié ?
                    </a>
                </div> --}}
            </div>

            <!-- Bouton de soumission -->
            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Se connecter
                </button>
            </div>
        </form>

        <!-- Lien vers l'inscription -->
        @if (Route::has('register'))
            <p class="mt-6 text-center text-sm text-gray-600">
                Pas de compte ?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                    S'inscrire
                </a>
            </p>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            form.addEventListener('submit', function (e) {
                // Validations JS supplémentaires si nécessaire
            });
        });
    </script>
@endsection
