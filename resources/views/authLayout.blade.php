<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> @yield('title') | {{ config('app.name') }}  </title>
    <link rel="icon" href="{{ asset('assets/images/icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        grayIbgs: '#9D9D9C',
                    },
                    fontFamily: {
                        Opensans: ['Open Sans'],
                        Poppins: ['Poppins'],
                        Barlow: ['Barlow'],
                        Inter: ['Inter'],
                        Raleway: ['Raleway'],
                        Montserrat: ['Montserrat']
                    }
                }
            }
        }
    </script>

    @yield('style')
</head>
<body>
    <div class="bg-white  font-Poppins">
        <div class="grid grid-cols-1 lg:grid-cols-5 h-full">

            <div class="lg:col-span-3 h-screen overflow-hidden flex items-center justify-center bg-grayIbgs">
                <div class="relative">
                    <img class="w-full mx-auto  object-cover h-[100vh] object-center scale-100 relative " src="{{ asset('images/img_ibgs3.jpeg')  }}" alt="" />

                    <div class=" absolute inset-0 bg-gradient-to-r from-black/80 to-transparent pb-24 ">
                        <div class="flex flex-col justify-end h-full px-24">
                            <h2 class="font-extrabold text-5xl text-white uppercase border-b-2 pb-2.5"> Industrie Béninoise de Granites et Services  (IBGS)</h2>
                            <span class="block text-end font-semibold text-sm italic pt-2.5 text-white"> Plateforme de gestion des carrières </span>
                            <span class="block text-end font-semibold text-sm italic pt-2.5 text-white"> © IBGS <script> document.write(new Date().getFullYear()) </script> - Tous droits réservés</span>

                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 h-screen overflow-y-auto flex flex-col items-center justify-center px-4 py-10 bg-white sm:px-6 lg:px-8 sm:py-16 lg:py-24">
                <div class="flex flex-col justify-center xl:w-full xl:max-w-sm 2xl:max-w-md xl:mx-auto h-full">

                    @yield('content')

                </div>
            </div>

        </div>
    </div>

    @yield('scripts')
</body>
</html>
