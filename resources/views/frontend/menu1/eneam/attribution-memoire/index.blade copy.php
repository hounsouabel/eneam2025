<!-- @extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Dépot de mémoire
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
    Dépots-Mémoires
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
    <div class="">
        <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
            {{-- <div class="my-5">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Cette page arrive bientôt</h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
        </div> --}}
            <div class="flex-col justify-around items-center ">
                <a href="{{ route('form-licence') }}"
                    class="inline-block px-4 w-full text-center mx-4 my-3 py-4 bg-green-500 text-white md:text-xl text-xs font-bold  leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                    data-mdb-ripple="true" data-mdb-ripple-color="light">
                    Mémoire de Licence
                </a>
                <a href=" {{ route('form-master') }} "
                    class="inline-block px-4  w-full text-center mx-4 my-3 py-4 bg-bleu_jaune text-white md:text-xl text-xs font-bold leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                    data-mdb-ripple="true" data-mdb-ripple-color="light">
                    Mémoire de Master
                </a>
            </div>
            {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10">
                <div class="flex items-center justify-center pl-4 rounded border border-gray-200 dark:border-gray-700">
                    <input id="bordered-radio-1" type="radio" value="" name="bordered-radio"
                        class="w-8 h-8 text-bleu bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="bordered-radio-1" class="py-4 ml-2 w-full text-xl font-medium dark:text-gray-300">Default
                        radio</label>
                </div>
                <div class="flex items-center pl-4 rounded border border-gray-200 dark:border-gray-700">
                    <input checked="" id="bordered-radio-2" type="radio" value="" name="bordered-radio"
                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="bordered-radio-2"
                        class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">Checked state</label>
                </div>
            </div> --}}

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
@endsection -->

@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Dépot de mémoire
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
            background-image: url(" {{ asset('images/img_bolore2.jpg') }} ");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }
    </style>
@endsection

{{-- titre de la page dans le lien --}}
@section('title')
    Dépots-Mémoires
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
@endsection


{{-- contenu de la page --}}
@section('content')
    <div class="">
        <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
            {{-- <div class="my-5">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Cette page arrive bientôt</h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
        </div> --}}
            <div class="flex-col justify-around items-center ">
                <a href="{{ route('form-licence') }}"
                    class="inline-block px-4 w-full text-center mx-4 my-3 py-4 bg-green-500 text-white md:text-xl text-xs font-bold  leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                    data-mdb-ripple="true" data-mdb-ripple-color="light">
                    Mémoire de Licence
                </a>
                <a href=" {{ route('form-master') }} "
                    class="inline-block px-4  w-full text-center mx-4 my-3 py-4 bg-bleu_jaune text-white md:text-xl text-xs font-bold leading-tight uppercase rounded shadow-md  hover:shadow-lg  focus:shadow-lg focus:outline-none focus:ring-0  active:shadow-lg transition duration-150 ease-in-out"
                    data-mdb-ripple="true" data-mdb-ripple-color="light">
                    Mémoire de Master
                </a>
            </div>
            {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10">
                <div class="flex items-center justify-center pl-4 rounded border border-gray-200 dark:border-gray-700">
                    <input id="bordered-radio-1" type="radio" value="" name="bordered-radio"
                        class="w-8 h-8 text-bleu bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="bordered-radio-1" class="py-4 ml-2 w-full text-xl font-medium dark:text-gray-300">Default
                        radio</label>
                </div>
                <div class="flex items-center pl-4 rounded border border-gray-200 dark:border-gray-700">
                    <input checked="" id="bordered-radio-2" type="radio" value="" name="bordered-radio"
                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="bordered-radio-2"
                        class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">Checked state</label>
                </div>
            </div> --}}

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

