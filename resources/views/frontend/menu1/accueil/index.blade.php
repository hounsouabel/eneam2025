@extends('frontend.front-layout')

{{-- titre de la page --}}
@section('title')
Accueil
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
    /* Style pour le carousel */
    .owl-dots {
        padding: 0 80px 0 80px;
        width: 100%;
        text-align: center;
        position: absolute;
        display: flex;
        justify-content: space-between;
        bottom: 1%;
    }

    .owl-dots span {
        width: 200px !important;
        height: 5px !important;
        border-radius: 0% !important;
        background: transparent !important;
        border: 1px solid white;
    }

    .owl-dots .active span {
        background: #FAD01F !important;
    }

    .owl-dots button {
        border: none !important;
        outline: none !important;
    }

    .owl-nav button {
        border: none !important;
        outline: none !important;
    }

    .owl-prev,
    .owl-next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: #fff !important;
        font-size: 65px !important;
        font-weight: bolder !important;
        background: none !important;
    }

    .owl-prev {
        left: 1%;
    }

    .owl-next {
        right: 1%;
    }

    @media (max-width:640px) {
        .owl-dots {
            padding: 0 80px 0 80px;
            width: 100%;
            text-align: center;
            position: absolute;
            display: flex;
            justify-content: space-between;
            bottom: 1%;
        }

        .owl-dots span {
            width: 20px !important;
            height: 5px !important;
            border-radius: 0% !important;
            background: transparent !important;
            border: 1px solid white;
        }
    }

    /* Personnalisation de la taille de l'image en fonction de chaque appareil */
    .h-screen-1 {
        height: 80vh !important;
    }

    @media (min-width: 1024px) {
        .h-screen-1 {
            height: 95vh !important;
        }
    }
</style>
@endsection


{{-- contenu de la page --}}
@section('content')
<div class="space-y-16">
    <div class="owl-carousel owl-theme relative mb-8 ">
        <div class="slide">
            <div class="slide-content">
                <div class="">
                    <div class="inset-0 z-10">
                        <img src=" {{ asset('images/img_bolore.jpg') }} "
                             class="block w-full h-screen-1 z-10 object-cover object-center" alt="">
                    </div>
                    <div class="flex flex-col justify-center  text-base  md:text-xl lg:text-2xl">
                        <div
                             class="z-30 absolute bottom-32 lg:bottom-20 px-5 md:px-10 lg:px-20 md:w-2/3 py-3 bg-black/80">
                            <h2 class=" text-white  text-2xl md:text-[40px] font-bold ">
                                Ecole Nationale d'Econnomie Appilquée et de Management
                            </h2>
                            <div class="flex  flex-col justify-between">
                                <div class="flex flex-col my-2">
                                    <h2 class=" text-white  text-base md:text-[20px] font-bold">
                                        Vous êtes à la recherche des informations sur votre admission à l'ENEAM ?
                                    </h2>
                                </div>
                                <div class="my-2 ">
                                    <a href=" {{ route('admission') }} "
                                       class="bg-bleu px-3 py-3 text-white rounded-sm text-xs md:text-sm hover:bg-bleu/80">
                                        Tout savoir sur l'admission à ENEAM
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide">
            <div class="slide-content">
                <div class="">
                    <div class="inset-0 z-10">
                        <img src=" {{ asset('images/img_etudiants.jpg') }} "
                             class="block w-full h-screen-1 z-10 object-cover object-center" alt="">
                    </div>
                    <div class="flex flex-col justify-center  text-base  md:text-xl lg:text-2xl  ">
                        <div
                             class="z-30 absolute bottom-32 lg:bottom-20 px-5 md:px-10 lg:px-20 md:w-2/3 py-3 bg-black/80">
                            <h2 class=" text-white  text-2xl md:text-[40px] font-bold ">
                                Tout savoir sur les nos différents départements de formations avec les filières
                                respectives
                            </h2>
                            <div class="flex  flex-col justify-between">
                                <div class="flex flex-col my-2">
                                    <h2 class=" text-white  text-base md:text-[20px] font-bold">
                                        ENEAM, La meilleure école de gestion au Bénin
                                    </h2>
                                </div>
                                <div class="my-2 ">
                                    <a href=" {{ route('departement') }} "
                                       class="bg-bleu px-3 py-3 text-white rounded-sm text-xs md:text-sm hover:bg-bleu/80">
                                        Nos départements de formation
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide">
            <div class="slide-content">
                <div class="">
                    <div class="inset-0 z-10">
                        <img src=" {{ asset('images/img_etu1.jpg') }} "
                             class="block w-full h-screen-1 z-10 object-cover object-center" alt="">
                    </div>
                    <div class="flex flex-col justify-center text-base  md:text-xl lg:text-2xl  ">
                        <div
                             class="z-30 absolute bottom-32 lg:bottom-20 px-5 md:px-10 lg:px-20 md:w-2/3 py-3 bg-black/80">
                            <h2 class=" text-white  text-2xl md:text-[40px] font-bold ">
                                ENEAM, Un Centre d'Exellence ! Nos différentes distinctions
                            </h2>
                            <div class="flex  flex-col justify-between">
                                <div class="flex flex-col my-2">
                                    <h2 class=" text-white  text-base md:text-[20px] font-bold">
                                        Leader dans le domaine de la gestion et Management au Bénin et sur le plan
                                        international depuis plusieurs années, découvrez nos différentes distinctions
                                    </h2>
                                </div>
                                <div class="my-2 ">
                                    <a href=" {{ route('distinction') }} "
                                       class="bg-bleu px-3 py-3 text-white rounded-sm text-xs md:text-sm hover:bg-bleu/80">
                                        Nos distinctions
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide">
            <div class="slide-content">
                <div class="">
                    <div class="inset-0 z-10">
                        <img src=" {{ asset('images/img_bolore.jpg') }} "
                             class="block w-full h-screen-1 z-10 object-cover object-center" alt="">
                    </div>
                    <div class="flex flex-col justify-center text-base  md:text-xl lg:text-2xl  ">
                        <div
                             class="z-30 absolute bottom-32 lg:bottom-20 px-5 md:px-10 lg:px-20 md:w-2/3 py-3 bg-black/80">
                            <h2 class=" text-white  text-2xl md:text-[40px] font-bold ">
                                Temoignages des anciens étudiants de l'ENEAM
                            </h2>
                            <div class="flex  flex-col justify-between">
                                <div class="flex flex-col my-2">
                                    <h2 class=" text-white  text-base md:text-[20px] font-bold">
                                        Découvrez ce que disent les anciens étudiants au sujet de la formation dans
                                        notre prestigieuse école.
                                    </h2>
                                </div>
                                <div class="my-2 ">
                                    <a href=" {{ route('temoignage') }} "
                                       class="bg-bleu px-3 py-3 text-white rounded-sm text-xs md:text-sm hover:bg-bleu/80">
                                        Témoignages
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mot du directeur --}}
    <div class="px-5 md:px-10 lg:px-20">
        <div class="bg-sky-100 rounded-md">
            <div class="flex flex-col md:flex-row">
                <div class="relative">
                    <img src="{{ asset('images/img_directeur.png') }}" alt=""
                         class="  w-96 h-96 object-cover object-center">
                </div>
                <div class="md:flex md:flex-col md:justify-end p-2 md:w-2/3 md:m-10 relative">
                    <div>
                        <p class="font-bold text-xl md:text-4xl text-green-800 mb-4">Mot du Directeur</p>
                    </div>
                    <div>
                        <p class="text-justify mb-4">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi eligendi repudiandae quo, quod
                            error, consectetur assumenda non nihil veniam ad magnam dignissimos eos minus sunt sit id,
                            tempore illum quisquam.
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi eligendi repudiandae quo, quod
                            error, consectetur assumenda non nihil veniam ad magnam dignissimos eos minus sunt sit id,
                            tempore illum quisquam.
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi eligendi repudiandae quo, quod
                            error, consectetur assumenda non nihil veniam ad magnam dignissimos eos minus sunt sit id,
                            tempore illum quisquam.
                        </p>
                    </div>
                    <div>
                        <p class="font-bold text-lg md:text-2xl text-bleu">Professeur Albert HONLONKOU</p>
                        <p class="font-medium italic text-base text-bleu">Agrégé des facultés des sciences économiques</p>
                        <p class="font-medium italic text-base text-bleu">(Maître de conférence)</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Naviguation rapide --}}
    <div class="px-5 md:px-10 lg:px-20 my-10">
        <div class="bg-gray-200 p-5 md:p-10">
            <div class="flex items-center">
                {{-- <div class="w-2 h-16 mx-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div> --}}
                <h3 class=" text-lg md:text-3xl font-bold text-bleu"> Liens rapides</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 my-10" data-aos="fade-right" data-aos-duration="3000">
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('actualite') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Actualités </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('communiques') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Communiqués </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('depot-memoire') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Dépôt de mémoire licence & master </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('service') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Les services </h3>
                    </a>
                </div>

                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('acte-academique') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Retraits d'actes academiques </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('departement') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Les départements de formations </h3>
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Actualité à ENEAM --}}
    <div>
        <div class="my-5 px-5 md:px-10 lg:px-20 flex justify-between items-center mb-8">
            <div class="flex items-center">
                <div class="w-2 h-16 mr-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div>
                <h3 class="text-lg md:text-3xl font-bold text-bleu "> Actualités </h3>
            </div>
            <div>
                <a href="{{ route('lire-article', 1) }}" class=" inline-block px-6 py-2.5 bg-bleu_eneam text-white font-bold shadow-md hover:bg-bleu_eneam/80 hover:shadow-lg transition duration-150 ease-in-out">
                   Voir plus
                </a>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8 px-5 md:px-10 lg:px-20 mb-10">
            <div class="flex justify-center">
                <div class="rounded-lg shadow-lg hover:shadow-xl bg-white max-w-sm">
                    <a href="#!">
                        <img class="rounded-t-lg object-cover object-center"
                             src=" {{ asset('images/img_bolore2.jpg') }} " alt="" />
                    </a>
                    <div class="p-2">
                        <h5 class="text-gray-900 text-xl font-semibold mb-2">Partenariat Eneam-Bolore</h5>
                        <p class="text-gray-700 text-base mb-4">
                            Some quick example text to build on the card title and make up the bulk of the card's
                            content.
                        </p>
                        <a href="{{ route('lire-article', 1) }}"
                           class=" inline-block px-6 py-2.5 bg-blue-600 text-white font-medium text-xs leading-tight  rounded shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">Lire
                            l'article</a>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="rounded-lg shadow-lg bg-white max-w-sm">
                    <a href="#!">
                        <img class="rounded-t-lg object-cover object-center"
                             src=" {{ asset('images/img_etu1.jpg') }} " alt="" />
                    </a>
                    <div class="p-2">
                        <h5 class="text-gray-900 text-xl font-medium mb-2">Partenariat Eneam-Bolore</h5>
                        <p class="text-gray-700 text-base mb-4">
                            Some quick example text to build on the card title and make up the bulk of the card's
                            content.
                        </p>
                        <a href="{{ route('actualite', 1) }}"
                           class=" inline-block px-6 py-2.5 bg-blue-600 text-white font-medium text-xs leading-tight  rounded shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">Lire
                            l'article</a>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="rounded-lg shadow-lg bg-white max-w-sm">
                    <a href="#!">
                        <img class="rounded-t-lg object-cover object-center"
                             src=" {{ asset('images/img_bolore.jpg') }} " alt="" />
                    </a>
                    <div class="p-2">
                        <h5 class="text-gray-900 text-xl font-medium mb-2">Partenariat Eneam-Bolore</h5>
                        <p class="text-gray-700 text-base mb-4">
                            Some quick example text to build on the card title and make up the bulk of the card's
                            content.
                        </p>
                        <a href="{{ route('lire-article', 1) }}"
                           class=" inline-block px-6 py-2.5 bg-blue-600 text-white font-medium text-xs leading-tight  rounded shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">Lire
                            l'article</a>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="flex justify-center md:justify-end md:px-10 lg:px-20 mb-10">
            <a href=""
               class="inline-block px-6 py-4 bg-blue-600 text-white font-medium text-xs leading-tight uppercase shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">
                Consulter toutes les actualités
            </a>
        </div> --}}
    </div>

    {{-- Service d'inscription --}}
    <div class="px-5 md:px-10 lg:px-20">
        <div
             class="mb-10 flex flex-col md:flex-row md:items-center bg-slate-500   md:py-10 lg:py-0 space-y-16 md:space-y-0 mx">
            <div
                 class="w-full  md:w-1/2 md:mx-auto flex flex-col space-y-8 px-5 md:px-10 lg:px-20 text-white font-bold">
                <h2 class="lg:text-3xl pt-8 md:py-0">Service d'inscriptions</h2>
                <p class="border border-bleu_jaune p-3">
                    Admission à ENEAM en cycle de Licence et Master au titre de l'année de 2022-2023
                </p>
                <p class="font-normal">
                    Nous ne nous contentons pas de donner aux étudiants une éducation et des expériences qui les
                    préparent à
                    réussir dans une carrière. Nous les aidons à réussir dans leur carrière et à découvrir un domaine
                    qui les
                    passionne et à oser le diriger.
                </p>
                <a href="{{ route('admission') }}"
                   class=" lg:w-2/3 inline-block px-6 py-4 bg-green-500 text-white font-bold tracking-widest text-xs leading-tight uppercase  hover:bg-green-600 hover:shadow-lg focus:bg-green-600 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-green-700 active:shadow-lg transition duration-150 ease-in-out">Preparer
                    mon admission</a>
            </div>
            <div class="w-full  md:w-1/2 ">
                <img src=" {{ asset('images/img_etudiants.jpg') }} " alt="">
            </div>
        </div>
    </div>

    {{-- Apropos --}}
    {{-- <div class="px-5 md:px-10 lg:px-20">
        <div
             class="mb-10 flex flex-col md:flex-row md:items-center bg-slate-800 md:py-10 lg:py-0 space-y-16 md:space-y-0 ">

            <div class="w-full  md:w-1/2 order-2 md:order-1 pt-10 md:pt-0">
                <img src=" {{ asset('images/img_eneam.jpg') }} " alt="">
            </div>
            <div
                 class="w-full  md:w-1/2 md:mx-auto mb-10 md:mb-0 flex flex-col space-y-8 px-5 md:px-10 lg:px-20 text-white font-bold order-1 md:order-2">
                <h2 class="lg:text-3xl">A propos de l'ENEAM </h2>
                <p class="font-medium text-justify">
                    L'École nationale d'économie appliquée et de management de Cotonou une école qui est chargée de la
                    formation
                    professionnelle de ses étudiants dans les domaines de l’économie appliquée et du management des
                    organisations.
                </p>
                <a href="{{ route('historique') }}"
                   class=" lg:w-1/3 text-center inline-block px-6 py-4 bg-green-500 text-white font-bold tracking-widest text-xs leading-tight uppercase  hover:bg-green-600 hover:shadow-lg focus:bg-green-600 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-green-700 active:shadow-lg transition duration-150 ease-in-out">Lire
                    plus</a>
            </div>

        </div>
    </div> --}}

    <div class="px-5 md:px-10 lg:px-20 my-10">
        <div class="">
            <div class="flex items-center mb-4">
                <div class="w-2 h-16 mr-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div>
                <h3 class=" text-lg md:text-3xl font-bold text-bleu"> L' ENEAM </h3>
            </div>
            <p class="font-medium text-justify my-5">
                L'École nationale d'économie appliquée et de management de Cotonou une école qui est chargée de la
                formation
                professionnelle de ses étudiants dans les domaines de l’économie appliquée et du management des
                organisations.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 my-5" data-aos="fade-right" data-aos-duration="3000">
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('actualite') }}" class="flex items-center">
                        <h3 class="ml-2 uppercase"> Bourses d'études </h3>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-arrow-right h-5 w-5 mx-2" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                          </svg>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('actualite') }}" class="flex items-center">
                        <h3 class="ml-2 uppercase"> Pédagogie d'enseignement </h3>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-arrow-right h-5 w-5 mx-2" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                          </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Oppportunuté --}}
    {{-- <div class="px-5 md:px-10 lg:px-20">
        <div class="my-5 ">
            <h3 class="text-lg md:text-3xl font-bold  text-bleu"> Bon à savoir </h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu_jaune" data-aos="fade-down" data-aos-duration="3000"> </div>
        </div>
        <div class="mb-10 text-white grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 text-center">
            <div class="flex flex-col space-y-2 bg-bleu py-10 md:py-16 px-5 justify-center items-center">
                <h2 class="font-bold text-lg">LMD</h2>
                <p>
                    Licence - Master - Doctorat
                </p>
                <p>
                    <a href="{{ route('lmd') }}" class="underline font-bold">Tous savoir </a> sur ce système
                </p>
            </div>
            <div class="flex flex-col space-y-2 bg-green-500 py-10 md:py-16 px-5 justify-center items-center">
                <h2 class="font-bold text-lg">Diplômés et professionnels</h2>
                <p>
                    <a href="{{ route('lmd') }}" class="underline font-bold">Tous savoir </a> sur le processus de
                    certification
                </p>
            </div>
            <div class="flex flex-col space-y-2 bg-bleu py-10 md:py-16 px-5 justify-center items-center">
                <h2 class="font-bold text-lg">Bourses d'études</h2>
                <p>
                    <a href="{{ route('bourse') }}" class="underline font-bold">Tous savoir </a> sur le processus
                    d'obtention.
                </p>
            </div>
        </div>
    </div> --}}


    {{-- Statistique --}}
    <div class="mb-10 px-5 md:px-10 lg:px-20">
        <div class="flex items-center mb-4">
            <div class="w-2 h-16 mr-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div>
            <h3 class=" text-lg md:text-3xl font-bold text-bleu"> Statistiques  </h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-10">
            {{-- <div id="shiva" class="bg-bleu text-white p-5 py-10 shadow-2xl rounded-lg">

                <div class="flex items-center">

                    <span class="count font-bold text-xl text-white">1000</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Etudiants</h2>
            </div> --}}
            <div id="shiva" class="bg-bleu text-white p-5 py-10 shadow-2xl rounded-lg hidden">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-people h-10 w-10" viewBox="0 0 16 16">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
                    </svg>
                </div>
                <div class="flex items-center">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Etudiant</h2>
            </div>

            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-people h-10 w-10" viewBox="0 0 16 16">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
                    </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Etudiants</h2>
            </div>
            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-file-earmark-check h-10 w-10" viewBox="0 0 16 16">
                        <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"/>
                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                      </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Filières</h2>
            </div>
            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-person-square h-10 w-10" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1v-1c0-1-1-4-6-4s-6 3-6 4v1a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12z"/>
                      </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Enseignants</h2>
            </div>
            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-mortarboard-fill h-10 w-10" viewBox="0 0 16 16">
                        <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917l-7.5-3.5Z"/>
                        <path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466 4.176 9.032Z"/>
                      </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Formations</h2>
            </div>
        </div>
    </div>

    {{-- Pourquoi nous choisir --}}
    {{-- <div class="px-5 md:px-10 lg:px-20">
        <div class="my-5 ">
            <h3 class="text-lg md:text-3xl font-bold  text-bleu"> Pourquoi sommes-nous les premiers ?</h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu_jaune" data-aos="fade-down" data-aos-duration="3000"> </div>
        </div>
        <div
             class="mb-10 bg-blue-500 text-white px-5 md:px-10 lg:px-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 text-left gap-10 py-10 md:py-16">
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        01
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Licence et master</h2>
                <p>
                    Des diplômes d'Etat reconnus partout dans le monde avec garantie de trouver un emploi.
                </p>
            </div>
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        02
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Service d'éducation</h2>
                <p>
                    Des enseignants qualifiés et tout le matériel mis à disposition pour un suivi académique inégalable.
                </p>
            </div>
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        03
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Cours d'Anglais</h2>
                <p>
                    En partenariat avec le <span class="font-bold italic">CEBELAE</span>, l'ENEAM offre une ouverture
                    au
                    monde à ses étudiants.
                </p>
            </div>
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        04
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Vie Universitaire</h2>
                <p>
                    L'école prône le respect et l'égalité entre les étudiants pour garantir un environnement de travail
                    sain.
                </p>
            </div>
        </div>
    </div> --}}

    {{-- Inclusion de la vue des partenaires --}}
    @include('frontend.components.partenaire')
</div>
@endsection

{{-- styles --}}
@section('scripts')
<!-- Owl Carousel js-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Custom owl Javascript -->
<script>
    $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                items: 1,
                loop: true,
                nav: false,
                animateOut: 'fadeOut',
                dots: true,
                autoplay: true,
                fluidSpeed: true,
                autoplaySpeed: 2000,
                smartSpeed: 2000,
                autoplayTimeout: 9000,
                autoplayHoverPause: false,
            });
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
@endsection
