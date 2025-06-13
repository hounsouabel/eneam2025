@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    ENEAM - Actualités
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
    Actualités
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
<style>
    @media (min-width: 768px) {
    .md\:h-96 {
        height: 35rem !important/* 384px */;
    }
}
</style>
@endsection


{{-- contenu de la page --}}
@section('content')
    <div>
        <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-md font-normal leading-8 md:text-justify">
            <div class="flex flex-col bg-white p-5 md:p-10">
                <div>
                    <div class="my-5">
                        <h3 class="text-lg md:text-3xl font-bold text-bleu">
                            Expedita! Sit iure itaque, architecto praesentium, incidunt veniam rem quae quisquam odit
                            aliquam commodi aliquid laboriosam quas eveniet repudiandae doloremque pariatur?
                        </h3>
                        <hr class="h-1  my-1 bg-gray-800" data-aos="fade-down" data-aos-duration="3000">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center bg-green-700 text-white px-2 py-1">
                                <div class=" font-medium text-sm ">
                                    <span class=""> 08 Juin 2022</span> à <span class="">12:24</span>
                                </div>
                                <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                            </div>
                            <div class="flex items-center">
                                <div class=" font-medium text-sm ">
                                    <span class="">Publié par ENEAM</span></span>
                                </div>
                                <div class="w-2 h-2 bg-green-800 rounded-full mx-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-5 font-medium">
                    <p>
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                    </p>
                    <p>
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                    </p>
                    <p>
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Libero quis neque officia voluptatum vel doloremque, ab atque tempora maxime ullam? Suscipit odio fugiat provident, laboriosam quisquam modi repudiandae doloribus tenetur.
                    </p>
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">Images</h3>
                    <img src="{{ asset('images/img_bolore2.jpg') }}" alt="" class="object-cover object-center w-full h-72 md:h-96 rounded-lg">
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                        <img src="{{ asset('images/img_bolore.jpg') }}" alt="" class="object-cover object-center h-40 w-40 md:h-56 md:w-56 rounded-lg">
                        <img src="{{ asset('images/img_etu1.jpg') }}" alt="" class="object-cover object-center h-40 w-40 md:h-56 md:w-56 rounded-lg">
                        <img src="{{ asset('images/img_etu2.jpg') }}" alt="" class="object-cover object-center h-40 w-40 md:h-56 md:w-56 rounded-lg">
                        <img src="{{ asset('images/img_etu3.jpg') }}" alt="" class="object-cover object-center h-40 w-40 md:h-56 md:w-56 rounded-lg">
                    </div>
                </div>
                <div>

                </div>
            </div>
            <div class="flex items-center justify-between mt-5 md:mt-10">
                <div class="my-5">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">Actualités à la une</h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                </div>
                <div class="my-5 border p-2 md:p-5 cursor-pointer bg-green-800 hover:bg-green-700">
                    <a href="{{ route('actualite') }}" class="text-lg md:text-2xl font-bold text-white">Plus d'actualiés</a>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div
                    class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">
                            <hr class="bg-gray-800 h-1 mb-2">
                        </p>
                        <div class="flex justify-between items-center">
                            <div class="my-2 flex items-center">
                                <div class=" font-medium text-sm ">
                                    <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                                </div>
                                <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                            </div>
                            <div class="my-2">
                                <a class="bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}"> Lire
                                    l'article </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">
                            <hr class="bg-gray-800 h-1 mb-2">
                        </p>
                        <div class="flex justify-between items-center">
                            <div class="my-2 flex items-center">
                                <div class=" font-medium text-sm ">
                                    <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                                </div>
                                <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                            </div>
                            <div class="my-2">
                                <a class="bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}"> Lire
                                    l'article </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">
                            <hr class="bg-gray-800 h-1 mb-2">
                        </p>
                        <div class="flex justify-between items-center">
                            <div class="my-2 flex items-center">
                                <div class=" font-medium text-sm ">
                                    <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                                </div>
                                <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                            </div>
                            <div class="my-2">
                                <a class="bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}"> Lire
                                    l'article </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex font-Poppins my-5">
                <a href=" {{ route('welcome') }} "
                    class="bg-bleu text-white text-center rounded-sm px-6 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                    Retour
                </a>
            </div>
        </div>
    </div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
