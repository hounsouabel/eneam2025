@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    ENEAM-Services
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
    services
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
                <h3 class="text-lg md:text-3xl font-bold text-bleu"> Les services de l'ENEAM </h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 my-10">
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700"> La Comptabilité </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700"> Le secrétariat administratif </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700">Le service de la scolarité</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700"> Le service des examens et diplômes  </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700">Le service de la documentation et des archives </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700"> Le service du matériel et de la maintenance</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700">Le service de la coopération, de la communication, de l'orientation et des relations extérieurs </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700"> Sécrétariat des départements  </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700"> Le Service Informatique  </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
                        </div>
                    </div>
                    <div class="bg-gray-200 p-5 rounded-md cursor-pointer text-black " data-aos="fade-right"
                        data-aos-duration="3000">
                        <div class="flex justify-between items-center my-2">
                            <h3 class="text-2xl font-bold text-green-700"> Le Service du Personel  </h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-link-45deg h-10 w-10 fill-green-700"
                                viewBox="0 0 16 16">
                                <path
                                    d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                <path
                                    d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                            </svg>
                        </div>
                        <p class="text-base font-medium my-5">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore sint cumque corporis atque
                            doloribus nisi corrupti explicabo eum quasi? Numquam voluptatum porro quod reiciendis fugiat
                            voluptatem, error officia provident minus.
                        </p>
                        <div class="my-2 space-y-3  md:space-y-0 md:space-x-3">
                            <a href=" {{ route('attribution') }} " class="inline-block px-4 py-4 bg-yellow-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les attribution du service
                            </a>
                            <a href=" {{ route('membre-service') }} " class="inline-block px-4 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                            data-mdb-ripple="true" data-mdb-ripple-color="light">
                                Les membres du service
                            </a>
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
    </div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
