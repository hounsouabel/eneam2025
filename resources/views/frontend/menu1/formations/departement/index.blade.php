@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Les Deépartements de formation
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
    Départements
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
<div>
    <div>
        <div class="px-5 md:px-10 lg:px-20">
            <div class="mb-10 grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-10 text-white text-justify">
                <div class="w-full flex flex-col space-y-4 bg-bleugouv p-5 lg:p-10" data-aos="fade-down" data-aos-duration="3000">
                    <div>
                        <h2 class="md:text-3xl md:py-0 text-white font-bold">Département de la Statistique</h2>
                    </div>
                    <p class="font-normal text-sm">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <p>Chef Département : <span class="font-bold">Dr. Maurice COMLAN</span></p>
                    <a href="{{ route('statistique') }}"
                        class="inline-block px-4 lg:w-1/3 py-4 mt-4 bg-green-500 text-white font-bold text-sm leading-tight  rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Voir  les filières
                    </a>
                </div>
                <div class="w-full flex flex-col space-y-4 bg-bleugouv p-5 lg:p-10" data-aos="fade-down" data-aos-duration="3000">
                    <div>
                        <h2 class="md:text-3xl md:py-0 text-white font-bold">Département de l'Informatique</h2>
                    </div>
                    <p class="font-normal text-sm">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <p>Chef Département : <span class="font-bold">Dr. Maurice COMLAN</span></p>
                    <a href="{{ route('informatique') }}"
                        class="inline-block px-4 lg:w-1/3 py-4 mt-4 bg-green-500 text-white font-bold text-sm leading-tight  rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Voir  les filières
                    </a>
                </div>
                <div class="w-full flex flex-col space-y-4 bg-bleugouv p-5 lg:p-10" data-aos="fade-down" data-aos-duration="3000">
                    <div>
                        <h2 class="md:text-3xl md:py-0 text-white font-bold">Département de la Planification du Développement</h2>
                    </div>
                    <p class="font-normal text-sm">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <p>Chef Département : <span class="font-bold">Dr. Maurice COMLAN</span></p>
                    <a href="{{ route('planification') }}"
                        class="inline-block px-4 lg:w-1/3 py-4 mt-4 bg-green-500 text-white font-bold text-sm leading-tight  rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Voir  les filières
                    </a>
                </div>
                <div class="w-full flex flex-col space-y-4 bg-bleugouv p-5 lg:p-10" data-aos="fade-down" data-aos-duration="3000">
                    <div>
                        <h2 class="md:text-3xl md:py-0 text-white font-bold">Département du Management des Organisations</h2>
                    </div>
                    <p class="font-normal text-sm">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <p>Chef Département : <span class="font-bold">Dr. Maurice COMLAN</span></p>
                    <a href="{{ route('planification') }}"
                        class="inline-block px-4 lg:w-1/3 py-4 mt-4 bg-green-500 text-white font-bold text-sm leading-tight  rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Voir  les filières
                    </a>
                </div>
                <div class="w-full flex flex-col space-y-4 bg-bleugouv p-5 lg:p-10" data-aos="fade-down" data-aos-duration="3000">
                    <div>
                        <h2 class="md:text-3xl md:py-0 text-white font-bold">Département de l'Expertise Comptable</h2>
                    </div>
                    <p class="font-normal text-sm">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat laudantium repudiandae similique
                        dolores! Vitae, possimus consequatur? Facilis sed, dignissimos repudiandae blanditiis laborum quasi
                        cupiditate nam? Labore, tempore? Quae, adipisci reprehenderit.
                    </p>
                    <p>Chef Département : <span class="font-bold">Dr. Maurice COMLAN</span></p>
                    <a href="{{ route('statistique') }}"
                        class="inline-block px-4 lg:w-1/3 py-4 mt-4 bg-green-500 text-white font-bold text-sm leading-tight  rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                        data-mdb-ripple="true" data-mdb-ripple-color="light"> Voir  les filières
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- styles --}}
@section('hrefipts')
@endsection
