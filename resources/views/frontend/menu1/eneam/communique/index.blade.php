@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    ENEAM - Communiqués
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
    communiqués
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
        <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-md font-normal leading-8 md:text-justify">
            <div class="my-5">
                <h3 class="text-lg md:text-3xl font-bold text-bleu">Tous les communiqués</h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 ">
                <div class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <div class="my-2 flex items-center">
                            <div class=" font-medium text-sm px-2 py-1 bg-green-700 text-white">
                                <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                            </div>
                            <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                        </div>
                        <hr class="bg-gray-800 h-1 mb-2">
                        <div class="flex items-center">
                            <div
                                class="my-2 bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 flex items-center">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                    </svg>
                                </div>
                                <a class=" select-none mx-1" data-mdb-ripple="true" data-mdb-ripple-color="bold"
                                    href=" {{ route('welcome') }}">
                                    Télecharger </a>
                            </div>
                            <div class="my-2 mx-5">
                                <a class="bg-green-500 hover:bg-green-600 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('lire-communiques',1) }}">
                                    Tout lire</a>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <div class="my-2 flex items-center">
                            <div class=" font-medium text-sm px-2 py-1 bg-green-700 text-white">
                                <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                            </div>
                            <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                        </div>
                        <hr class="bg-gray-800 h-1 mb-2">
                        <div class="flex items-center">
                            <div
                                class="my-2 bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 flex items-center">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                    </svg>
                                </div>
                                <a class=" select-none mx-1" data-mdb-ripple="true" data-mdb-ripple-color="bold"
                                    href=" {{ route('welcome') }}">
                                    Télecharger </a>
                            </div>
                            <div class="my-2 mx-5">
                                <a class="bg-green-500 hover:bg-green-600 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}">
                                    Tout lire</a>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <div class="my-2 flex items-center">
                            <div class=" font-medium text-sm px-2 py-1 bg-green-700 text-white">
                                <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                            </div>
                            <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                        </div>
                        <hr class="bg-gray-800 h-1 mb-2">
                        <div class="flex items-center">
                            <div
                                class="my-2 bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 flex items-center">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                    </svg>
                                </div>
                                <a class=" select-none mx-1" data-mdb-ripple="true" data-mdb-ripple-color="bold"
                                    href=" {{ route('welcome') }}">
                                    Télecharger </a>
                            </div>
                            <div class="my-2 mx-5">
                                <a class="bg-green-500 hover:bg-green-600 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}">
                                    Tout lire</a>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <div class="my-2 flex items-center">
                            <div class=" font-medium text-sm px-2 py-1 bg-green-700 text-white">
                                <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                            </div>
                            <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                        </div>
                        <hr class="bg-gray-800 h-1 mb-2">
                        <div class="flex items-center">
                            <div
                                class="my-2 bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 flex items-center">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                    </svg>
                                </div>
                                <a class=" select-none mx-1" data-mdb-ripple="true" data-mdb-ripple-color="bold"
                                    href=" {{ route('welcome') }}">
                                    Télecharger </a>
                            </div>
                            <div class="my-2 mx-5">
                                <a class="bg-green-500 hover:bg-green-600 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}">
                                    Tout lire</a>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <div class="my-2 flex items-center">
                            <div class=" font-medium text-sm px-2 py-1 bg-green-700 text-white">
                                <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                            </div>
                            <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                        </div>
                        <hr class="bg-gray-800 h-1 mb-2">
                        <div class="flex items-center">
                            <div
                                class="my-2 bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 flex items-center">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                    </svg>
                                </div>
                                <a class=" select-none mx-1" data-mdb-ripple="true" data-mdb-ripple-color="bold"
                                    href=" {{ route('welcome') }}">
                                    Télecharger </a>
                            </div>
                            <div class="my-2 mx-5">
                                <a class="bg-green-500 hover:bg-green-600 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}">
                                    Tout lire</a>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="flex flex-col  rounded-md items-center bg-white border shadow-md md:flex-row md:w-full justify-between cursor-pointer dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <div class="flex flex-col justify-between leading-normal w-full p-5">
                        <h5 class="mb-2 font-medium tracking-tight text-gray-900 dark:text-white">Lorem ipsum dolor sit amet
                            consectetur, adipisicing elit. Blanditiis explicabo cum quo earum recusandae quam! Ab iste
                            laborum dolores necessitatibus eligendi aliquid illo officiis, soluta earum accusantium qui in
                            ducimus!</h5>
                        <div class="my-2 flex items-center">
                            <div class=" font-medium text-sm px-2 py-1 bg-green-700 text-white">
                                <span class="italic"> 08 Juin 2022</span> à <span class="italic">12:24</span>
                            </div>
                            <div class="w-2 h-2 bg-bleu_jaune rounded-full mx-1"></div>
                        </div>
                        <hr class="bg-gray-800 h-1 mb-2">
                        <div class="flex items-center">
                            <div
                                class="my-2 bg-gray-800 hover:bg-gray-700 font-medium text-xs text-white rounded-sm px-2.5 py-2 flex items-center">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-file-earmark-arrow-down-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm-1 4v3.793l1.146-1.147a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-2-2a.5.5 0 0 1 .708-.708L7.5 11.293V7.5a.5.5 0 0 1 1 0z" />
                                    </svg>
                                </div>
                                <a class=" select-none mx-1" data-mdb-ripple="true" data-mdb-ripple-color="bold"
                                    href=" {{ route('welcome') }}">
                                    Télecharger </a>
                            </div>
                            <div class="my-2 mx-5">
                                <a class="bg-green-500 hover:bg-green-600 font-medium text-xs text-white rounded-sm px-2.5 py-2 select-none"
                                    data-mdb-ripple="true" data-mdb-ripple-color="bold" href=" {{ route('welcome') }}">
                                    Tout lire</a>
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
