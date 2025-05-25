@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Partenaires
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
    Partenaires
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
    {{-- UAC --}}
    <div class="space-y-24 mt-20 md:mt-0">
        <div class="px-5 md:px-10 lg:px-20">
            <div class="mb-10 flex flex-col md:flex-row md:items-center  md:py-10 lg:py-0 space-y-16 md:space-y-0 mx">
                <div class="w-full  md:w-1/2 md:mx-auto flex flex-col space-y-4 lg:px-20 text-gray-700 font-bold text-justify" data-aos="fade-right" data-aos-duration="3000">
                    <div>
                        <h2 class="text-3xl lg:text-5xl md:py-0 text-bleu">UAC</h2>
                        <p class="text-bleu">Universite d'Abomey-Calavi</p>
                    </div>
                    <p class="font-normal">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <button type="button"
                        class="inline-block px-4 py-4 lg:w-2/4 mt-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Allez vers son site
                    </button>
                </div>
                <div class="w-full  md:w-1/2 flex justify-center">
                    <img src=" {{ asset('images/partenaires/logo_uac.png') }} " alt="">
                </div>
            </div>
        </div>
    </div>
    {{-- UAC --}}
    <div class="space-y-8">
        <div class="px-5 md:px-10 lg:px-20">
            <div class="mb-10 flex flex-col md:flex-row md:items-center  md:py-10 lg:py-0 space-y-16 md:space-y-0 mx">
                <div class="w-full  md:w-1/2 flex justify-center order-2 md:order-1 py-10">
                    <img src=" {{ asset('images/partenaires/logo_uemoa.png') }} " alt="">
                </div>
                <div class="w-full  md:w-1/2 md:mx-auto flex flex-col space-y-4 lg:px-20 text-gray-700 font-bold text-justify order-1 md:order-2" data-aos="fade-left" data-aos-duration="3000">
                    <div>
                        <h2 class="text-3xl lg:text-5xl md:py-0 text-bleu">UEMOA</h2>
                        <p class="text-bleu">Union Economique des Etats de l'Afrique de l'Ouest</p>
                    </div>
                    <p class="font-normal">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <button type="button"
                        class="inline-block px-4 py-4 lg:w-2/4 mt-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Allez vers son site
                    </button>
                </div>

            </div>
        </div>
    </div>
    {{-- UAC --}}
    <div class="space-y-24 mt-20 md:mt-0">
        <div class="px-5 md:px-10 lg:px-20">
            <div class="mb-10 flex flex-col md:flex-row md:items-center  md:py-10 lg:py-0 space-y-16 md:space-y-0 mx">
                <div class="w-full  md:w-1/2 md:mx-auto flex flex-col space-y-4 lg:px-20 text-gray-700 font-bold text-justify" data-aos="fade-right" data-aos-duration="3000">
                    <div>
                        <h2 class="text-3xl lg:text-5xl md:py-0 text-bleu">MESRS</h2>
                        <p class="text-bleu">Ministère de l'Enseignement Supérieure et de la Recherche Scientifique </p>
                    </div>
                    <p class="font-normal">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <button type="button"
                        class="inline-block px-4 py-4 lg:w-2/4 mt-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Allez vers son site
                    </button>
                </div>
                <div class="w-full  md:w-1/2 flex justify-center">
                    <img src=" {{ asset('images/partenaires/logo_mesrs.png') }} " alt="">
                </div>
            </div>
        </div>
    </div>
    {{-- UAC --}}
    <div class="space-y-8">
        <div class="px-5 md:px-10 lg:px-20">
            <div class="mb-10 flex flex-col md:flex-row md:items-center  md:py-10 lg:py-0 space-y-16 md:space-y-0 mx">
                <div class="w-full  md:w-1/2 flex justify-center order-2 md:order-1 py-10">
                    <img src=" {{ asset('images/partenaires/logo_oecca.png') }} " alt="">
                </div>
                <div class="w-full  md:w-1/2 md:mx-auto flex flex-col space-y-4 lg:px-20 text-gray-700 font-bold text-justify order-1 md:order-2" data-aos="fade-left" data-aos-duration="3000">
                    <div>
                        <h2 class="text-3xl lg:text-5xl md:py-0 text-bleu">OECCA</h2>
                        <p class="text-bleu">Union Economique des Etats de l'Afrique de l'Ouest</p>
                    </div>
                    <p class="font-normal">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <button type="button"
                        class="inline-block px-4 py-4 lg:w-2/4 mt-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Allez vers son site
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
