@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Temoignages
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
    Temoignages
@endsection

{{-- liens --}}
@section('links')
    {{-- owl carousel styles --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
@endsection

{{-- styles --}}
@section('styles')
    <style>
        .owl-dots {
            margin-top: 50px !important;
            width: 100%;
            text-align: center;
        }

        .owl-dots span {
            width: 20px !important;
            height: 20px !important;
            border-radius: 100%;
            background: transparent !important;
            border: 2px solid #FAD01F;
        }

        .owl-dots .active span {
            background: #6282bf !important;
        }
    </style>
@endsection


{{-- contenu de la page --}}
@section('content')
    <div class="px-5 md:px-10 lg:px-20 bg-white py-10">
        <div class="owl-carousel owl-theme bg-white">
            <div class="slide md:mx-5">
                <div class="slide-content">
                    <div class="">
                        <blockquote class="bg-gray-100 p-8 rounded-lg">
                            <div class="flex items-center">
                                <img alt="Dog"
                                    src="https://images.unsplash.com/photo-1508280756091-9bdd7ef1f463?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1832&q=80"
                                    class="!h-16 md:!h-20 !w-16 md:!w-20 rounded-full object-cover object-center" />

                                <div class="ml-4 text-sm">
                                    <p class="font-medium">Bark Dagleish 1</p>
                                    <p class="mt-1">Head of Barketing</p>
                                </div>
                            </div>

                            <p class="relative mt-4 text-gray-500">
                                <span class="text-xl">&ldquo;</span>

                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni
                                assumenda officiis sit amet itaque eveniet accusantium corporis
                                tempora, soluta perspiciatis rerum, ratione animi nemo inventore
                                repellat, commodi in esse quisquam.

                                <span class="text-xl">&rdquo;</span>
                            </p>
                        </blockquote>
                    </div>
                </div>
            </div>
            <div class="slide md:mx-5">
                <div class="slide-content">
                    <div class="">
                        <blockquote class="bg-gray-100 p-8 rounded-lg">
                            <div class="flex items-center">
                                <img alt="Dog"
                                    src="https://images.unsplash.com/photo-1508280756091-9bdd7ef1f463?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1832&q=80"
                                    class="!h-16 md:!h-20 !w-16 md:!w-20 rounded-full object-cover object-center" />

                                <div class="ml-4 text-sm">
                                    <p class="font-medium">Bark Dagleish 2</p>
                                    <p class="mt-1">Head of Barketing</p>
                                </div>
                            </div>

                            <p class="relative mt-4 text-gray-500">
                                <span class="text-xl">&ldquo;</span>

                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni
                                assumenda officiis sit amet itaque eveniet accusantium corporis
                                tempora, soluta perspiciatis rerum, ratione animi nemo inventore
                                repellat, commodi in esse quisquam.

                                <span class="text-xl">&rdquo;</span>
                            </p>
                        </blockquote>
                    </div>
                </div>
            </div>
            <div class="slide md:mx-5">
                <div class="slide-content">
                    <div class="">
                        <blockquote class="bg-gray-100 p-8 rounded-lg">
                            <div class="flex items-center">
                                <img alt="Dog"
                                    src="https://images.unsplash.com/photo-1508280756091-9bdd7ef1f463?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1832&q=80"
                                    class="!h-16 md:!h-20 !w-16 md:!w-20 rounded-full object-cover object-center" />

                                <div class="ml-4 text-sm">
                                    <p class="font-medium">Bark Dagleish 3</p>
                                    <p class="mt-1">Head of Barketing</p>
                                </div>
                            </div>

                            <p class="relative mt-4 text-gray-500">
                                <span class="text-xl">&ldquo;</span>

                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni
                                assumenda officiis sit amet itaque eveniet accusantium corporis
                                tempora, soluta perspiciatis rerum, ratione animi nemo inventore
                                repellat, commodi in esse quisquam.

                                <span class="text-xl">&rdquo;</span>
                            </p>
                        </blockquote>
                    </div>
                </div>
            </div>
            <div class="slide md:mx-5">
                <div class="slide-content">
                    <div class="">
                        <blockquote class="bg-gray-100 p-8 rounded-lg">
                            <div class="flex items-center">
                                <img alt="Dog"
                                    src="https://images.unsplash.com/photo-1508280756091-9bdd7ef1f463?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1832&q=80"
                                    class="!h-16 md:!h-20 !w-16 md:!w-20 rounded-full object-cover object-center" />

                                <div class="ml-4 text-sm">
                                    <p class="font-medium">Bark Dagleish 4</p>
                                    <p class="mt-1">Head of Barketing</p>
                                </div>
                            </div>

                            <p class="relative mt-4 text-gray-500">
                                <span class="text-xl">&ldquo;</span>

                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni
                                assumenda officiis sit amet itaque eveniet accusantium corporis
                                tempora, soluta perspiciatis rerum, ratione animi nemo inventore
                                repellat, commodi in esse quisquam.

                                <span class="text-xl">&rdquo;</span>
                            </p>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-10 md:text-lg font-normal ">
            <div class="flex font-Poppins my-5">
                <a href=" {{ route('welcome') }} "
                    class="bg-bleu text-white text-center rounded-sm px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                    Retour
                </a>
            </div>
        </div>
    </div>
    </div>
@endsection

{{-- Scripts --}}
@section('scripts')
    <!-- Jquery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Owl Carousel js-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <!-- Custom owl Javascript -->
    <script>
        $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                items: 3,
                loop: true,
                dots: true,
                autoplay: true,
                fluidSpeed: true,
                autoplaySpeed: 2000,
                smartSpeed: 2000,
                autoplayTimeout: 8000,
                autoplayHoverPause: false,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 1,
                        nav: false
                    },
                    768: {
                        items: 2,
                        nav: false
                    },
                    1024: {
                        items: 2,
                        nav: false,
                        loop: false
                    },
                    1480: {
                        items: 4,
                        nav: false,
                        loop: false
                    }
                }
            });
        });
    </script>
@endsection
