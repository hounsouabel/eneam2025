@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Annuaire des enseignants permanants de l'ENEAM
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
    Service-Informatique
@endsection

{{-- liens --}}
@section('links')
@endsection

{{-- styles --}}
@section('styles')
<style>
    .h-80 {
    height: 23rem !important/* 320px */;
}
    .w-80 {
    width: 330px !important/* 320px */;
}
</style>
@endsection


{{-- contenu de la page --}}
@section('content')
    <div>
        <div class=" px-5 md:px-10 lg:px-20">
            <div class="bg-green-200 rounded-md">
                <div class="flex flex-col md:flex-row">
                    <div class="bottom-5 relative">
                        <img src="{{ asset('images/img_directeur.png') }}" alt="" class="w-80 h-80 p-3 rounded-2xl object-cover object-center">
                    </div>
                    <div class="md:flex md:flex-col md:justify-end p-2 md:w-2/3 bottom-5 md:bottom-20 relative">
                        <p class="font-bold text-lg md:text-2xl text-bleu">M. Donnatien ZOSSOUMGBO</p>
                        <p class="italic text-xl font-bold text-bleu">Chef Service Comptabilité </p>
                        <p class="font-medium italic text-base text-bleu">(Gestionnaire comptable)</p>

                    </div>
                </div>
            </div>
        </div>
        <div class="px-5 md:px-10 lg:px-20">
            <div class="">
                <div class=" text-gray-700  my-10">
                    <div class="mb-10">
                         <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3  gap-10">
                            {{-- 2021 à ce jour --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/img_directeur.png') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu">Pr. Albert N. HONLONKOU</p>
                                        <p class="font-medium italic text-sm text-bleu">Agrégé des facultés des sciences économiques</p>
                                        <p class="font-medium italic text-sm text-bleu">(Maître de Conférence)</p>
                                        <p class="font-bold  text-bleu">De 2021 à ce jour</p>

                                    </div>
                                </div>
                            </div>
                            {{-- 2016 à 2021  --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_worou.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu">Pr. Rosaline D. WOROU HOUNDEKON</p>
                                        <p class="font-medium italic text-sm text-bleu">Agrégé des facultés des sciences économiques</p>
                                        <p class="font-bold  text-bleu">2016 à 2021 </p>

                                    </div>
                                </div>
                            </div>
                            {{--  2012 - 2015--}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_honlonkou2.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu">Pr. Albert N.HONLONKOU</p>
                                        <p class="font-medium italic text-sm text-bleu">Agrégé des facultés des sciences économiques</p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-bold  text-bleu">2012 - 2015</p>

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
    </div>
    @endsection

    {{-- styles --}}
    @section('scripts')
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
