@extends('frontend.front-layout')
@extends('frontend.components.top-page')

@section('top-title')
    Bibliothèque Universitaire
@endsection

@section('top-image')
<style>
    .haut {
        background-image: url('{{ asset('images/bibliothèque/livre.jpg') }}');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>
@endsection

@section('title')
    Bibliothèque Universitaire
@endsection

@section('content')
<div class="px-5 md:px-10 lg:px-20 my-10">
    <div class="grid grid-cols-3 lg:grid-cols-3 gap-5 md:gap-10 mb-10">
        <div id="shiva" class="text-bleu rounded-lg md:mx-5">
            <div class="flex items-center">
                <span class="count font-bold md:text-9xl text-bleu">400</span> <span
                    class="font-bold md:text-5xl">+</span>
            </div>
            <h2 class="md:text-xl font-bold">Mémoires de Licence</h2>
        </div>
        <div id="shiva" class="text-bleu rounded-lg md:mx-5">
            <div class="flex items-center">
                <span class="count font-bold md:text-9xl text-bleu">200</span> <span
                    class="font-bold md:text-5xl">+</span>
            </div>
            <h2 class="md:text-xl font-bold">Mémoires de Master</h2>
        </div>
        <div id="shiva" class="text-bleu rounded-lg md:mx-5">
            <div class="flex items-center">
                <span class="count font-bold md:text-9xl text-bleu">2000</span> <span
                    class="font-bold md:text-5xl">+</span>
            </div>
            <h2 class="md:text-xl font-bold">Ouvrages & Publications</h2>
        </div>
    </div>
    <div class="flex flex-col lg:flex-row space-y-10 md:space-y-0" data-aos="fade-up" data-aos-duration="3000">
        <div class="lg:w-1/3 flex flex-col justify-center items-center lg:mx-4 space-y-4">
            <img src="{{ asset('images/img_doc.webp') }}" alt="Consultation des documents" class="w-64 h-64 rounded-full object-cover object-center">
            <p class="text-justify text-base">
                Accédez à notre collection complète de mémoires, thèses et ouvrages de référence. Notre catalogue en ligne vous permet de trouver facilement les ressources pour vos recherches.
            </p>
            <div class="my-2">
                <a href='{{ route('bibliothèque-memoires')}}' class="inline-block px-4 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md hover:shadow-lg focus:shadow-lg focus:outline-none focus:ring-0 active:shadow-lg transition duration-150 ease-in-out"
                data-mdb-ripple="true" data-mdb-ripple-color="light">
                   Consulter le catalogue
                </a>
            </div>
        </div>
        <div class="lg:w-1/3 flex flex-col justify-center items-center lg:mx-4 space-y-4">
            <img src="{{ asset('images/img_alumni.jpg') }}" alt="Service aux alumni" class="w-64 h-64 rounded-full object-cover object-center">
            <p class="text-justify">
                Anciens étudiants, bénéficiez d'un accès privilégié à nos ressources. Nous proposons des services dédiés pour vous accompagner dans vos projets professionnels et vos recherches.
            </p>
            <div class="my-2">
                <a href="#" class="inline-block px-4 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md hover:shadow-lg focus:shadow-lg focus:outline-none focus:ring-0 active:shadow-lg transition duration-150 ease-in-out"
                data-mdb-ripple="true" data-mdb-ripple-color="light">
                   Services Alumni
                </a>
            </div>
        </div>
        <div class="lg:w-1/3 flex flex-col justify-center items-center lg:mx-4 space-y-4">
            <img src="{{ asset('images/img_docteur.jpg') }}" alt="Espace chercheurs" class="w-64 h-64 rounded-full object-cover object-center">
            <p class="text-justify">
                Espace dédié aux chercheurs et doctorants avec des ressources spécialisées, des services d'accompagnement à la publication et un accès aux bases de données scientifiques.
            </p>
            <div class="my-2">
                <a href="#" class="inline-block px-4 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase rounded shadow-md hover:shadow-lg focus:shadow-lg focus:outline-none focus:ring-0 active:shadow-lg transition duration-150 ease-in-out"
                data-mdb-ripple="true" data-mdb-ripple-color="light">
                   Espace Recherche
                </a>
            </div>
        </div>
    </div>
</div>
@endsection