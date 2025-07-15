<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Connexion') | {{ config('app.name', 'IBGS') }}</title>
    <link rel="icon" href="{{ asset('assets/images/icon.png') }}">

    <!-- Charger uniquement les polices nécessaires -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        grayIbgs: '#9D9D9C',
                    },
                    fontFamily: {
                        Poppins: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    @yield('style')
</head>

<body class="font-Poppins bg-gray-100 min-h-screen">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">
        <!-- Section gauche : Image avec overlay -->
        <div class="lg:col-span-1 hidden lg:block bg-grayIbgs relative">
            <img class="w-full h-full object-cover" src="{{ asset('images/img_bolore.jpg') }}"
                alt="Industrie Béninoise de Granites et Services" />

            <div
                class="absolute inset-0 bg-gradient-to-r from-blue-900/80 to-transparent flex flex-col justify-end p-6 lg:p-12">
                <h2 class="font-extrabold text-2xl lg:text-4xl text-white uppercase border-b-2 pb-2">
                    Ecole Nationale d'Economie Appliquée et de Management (ENEAM)
                </h2>
                <span class="text-sm font-semibold italic text-white mt-2">
                    Plateforme de gestion
                </span>
                <span class="text-sm font-semibold italic text-white mt-1">
                    © ENEAM {{ date('Y') }} - Tous droits réservés
                </span>
            </div>
        </div>

        <!-- Section droite : Contenu du formulaire -->
        <div class="lg:col-span-1 bg-white flex items-center justify-center p-4 sm:p-6 lg:p-8 min-h-screen relative">
            <div class="w-full max-w-md mx-auto">
                @yield('content')
            </div>
        </div>
    </div>

    @yield('scripts')
</body>

</html>

