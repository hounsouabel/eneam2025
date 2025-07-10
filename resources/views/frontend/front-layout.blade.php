<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- favicon --}}
    <link rel="icon" href=" {{ asset('./favicon.ico') }} " type="image/x-icon">
    {{-- Titre --}}
    <title> @yield('title') | ENEAM   </title>

    {{-- tailwind css --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Swiper  css --}}
    <link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">

    {{-- aos css --}}
    <link rel="stylesheet" href=" {{ asset('css/aos.css') }} ">

    {{-- owl css --}}
    <link rel="stylesheet" href=" {{ asset('css/owl.css') }} ">

    {{-- Liens pour chaque page --}}
    @yield('links')

    <style>
        /* Défilement ver le haut */
        #btn-back-to-top {
            position: fixed;
            display: none;
            z-index: 9999;
        }
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            overflow: hidden;
            background:  #edf2f7;
        }
        #preloader:before {
            content: "";
            position: fixed;
            top: calc(50% - 30px);
            left: calc(50% - 30px);
            border: 6px solid #fff;
            border-top-color: #02195E;
            border-bottom-color: #fff;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            -webkit-animation: animate-preloader 1s linear infinite;
            animation: animate-preloader 1s linear infinite;
        }
        @-webkit-keyframes animate-preloader {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
        .zoom {
            /* La transition s'applique à la fois sur la largeur et la hauteur, avec une durée d'une seconde. */
            -webkit-transition: all 1s ease;
            /* Safari et Chrome */
            -moz-transition: all 1s ease;
            /* Firefox */
            -ms-transition: all 1s ease;
            /* Internet Explorer 9 */
            -o-transition: all 1s ease;
            /* Opera */
            transition: all 1s ease;
        }

        .zoom:hover {
            /* L'image est grossie de 25% */
            -webkit-transform: scale(1.05);
            /* Safari et Chrome */
            -moz-transform: scale(1.05);
            /* Firefox */
            -ms-transform: scale(1.05);
            /* Internet Explorer 9 */
            -o-transform: scale(1.05);
            /* Opera */
            transform: scale(1.05);
        }
    </style>

    {{-- Style pour chaque page --}}
    @yield('styles')
</head>

<body class="font-Montserrat bg-gray-50">

    {{-- Bouton de défilement vers le haut --}}
    <button type="button" data-mdb-ripple="true" data-mdb-ripple-color="light"
        class="inline-block p-4 bg-green-600 text-white font-medium text-xs leading-tight uppercase rounded-full shadow-md hover:bg-green-700 hover:shadow-lg focus:bg-green-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-green-800 active:shadow-lg transition duration-150 ease-in-out bottom-5 right-5"
        id="btn-back-to-top">
        <svg aria-hidden="true" focusable="false" data-prefix="fas" class="w-6 h-6" role="img"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
            <path fill="currentColor"
                d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z">
            </path>
        </svg>
    </button>

    {{-- Inclusion de la barre de naviguation --}}
    <div id="preloader"></div>
    @include('frontend.components.navabar')

    {{-- Contenu de la page  --}}
    <div class="">
         <!-- Success Modal -->
        @if (session('success'))
            <div id="success-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 px-4">
                <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 transform transition-all duration-300">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Succès</h3>
                        </div>
                        <button id="close-modal" type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none focus:text-gray-600 transition-colors duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-4">
                        <p class="text-gray-700 text-sm leading-relaxed">
                            {{ session('success') }}
                        </p>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex justify-end p-4">
                        <button id="close-modal-btn" type="button" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-200">
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div id="success-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 px-4">
                <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 transform transition-all duration-300">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Erreur</h3>
                        </div>
                        <button id="close-modal" type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none focus:text-gray-600 transition-colors duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-4">
                        <p class="text-gray-700 text-sm leading-relaxed">
                            {{ session('error') }}
                        </p>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex justify-end p-4">
                        <button id="close-modal-btn" type="button" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200">
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        @endif
        @yield('content')
    </div>

    {{-- Inclusion du bas de page --}}
    @include('frontend.components.footer')

    {{-- Scripts --}}

    {{-- Flowbite js --}}
    <script src=" {{ asset('js/flowbite.js') }} "></script>

    {{-- aos js --}}
    <script src="{{ asset('js/aos.js') }}"></script>

    {{-- Swiper js --}}
    <script src="{{ asset('js/swiper-bundle.min.js') }}"></script>

    {{-- AOS init --}}
    <script>
        AOS.init();
    </script>


    {{-- Tailwind js --}}
    <script src="{{ asset('js/app.min.js') }}"></script>

    {{-- Tw-elements js --}}
    <script src=" {{ asset('js/tw.js') }} "></script>

    <!-- Jquery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get modal elements
        const modal = document.getElementById('success-modal');
        if (modal) {
            const closeModalX = document.getElementById('close-modal');
            const closeModalBtn = document.getElementById('close-modal-btn');

            // Function to hide modal
            function hideModal() {
                modal.style.opacity = '0';
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 300);
            }

            // Event listeners for closing modal
            if (closeModalX) {
                closeModalX.addEventListener('click', hideModal);
            }

            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', hideModal);
            }

            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    hideModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideModal();
                }
            });

            // Auto-hide modal after 5 seconds (optional)
            setTimeout(hideModal, 3000);
        }
    });
</script>

    {{-- Script du bouton de défilement --}}
    <script>
        // Get the button
        let mybutton = document.getElementById("btn-back-to-top");

        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function() {
            scrollFunction();
        };

        function scrollFunction() {
            if (
                document.body.scrollTop > 20 ||
                document.documentElement.scrollTop > 20
            ) {
                mybutton.style.display = "block";
            } else {
                mybutton.style.display = "none";
            }
        }
        // When the user clicks on the button, scroll to the top of the document
        mybutton.addEventListener("click", backToTop);

        function backToTop() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>

    {{-- Script du loader --}}
    <script type="text/javascript">
        $(window).on('load', function() {
            if ($('#preloader').length) {
                $('#preloader').delay(0).fadeOut('slow', function() {
                    $(this).remove();
                });
            }
        });
    </script>
      {{-- Script pour animer les statistique --}}
      <script>
        $('.count').each(function() {
            $(this).prop('Counter', 0).animate({
                Counter: $(this).text()
            }, {
                duration: 4000,
                easing: 'swing',
                step: function(now) {
                    $(this).text(Math.ceil(now));
                }
            });
        });
    </script>
    {{-- Scripts pour chaque page --}}
    @yield('scripts')
</body>

</html>
