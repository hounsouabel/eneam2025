@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    ENEAM-historique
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
    historique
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
        <div class="px-5 md:px-10 lg:px-20 flex flex-col md:flex-row justify-center md:justify-center items-center">
            <div id="shiva" class=" text-bleu rounded-lg md:mx-5">
                <div class="flex items-center">
                    <span class="count font-bold text-9xl text-bleu">40</span> <span class="font-bold text-5xl">+</span>
                </div>
                <h2 class="text-xl  font-bold">ans d'expertise</h2>
            </div>
            <div class="md:w-1/2 text-justify lg:mx-5 font-medium">
                L'École nationale d'économie appliquée et de management de Cotonou une école qui est chargée de la formation
                professionnelle de ses étudiants dans les domaines de l’économie appliquée et du management des
                organisations. </div>
        </div>
        <div class="px-5 md:px-10 lg:px-20">
            <div class="bg-white text-gray-700 p-5 md:p-10 my-10">
                <div class="mb-10">
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8">
                        <p class="mb-5">
                            <span class="font-bold">L'École Nationale d'Économie Appliquée et de Management</span> (ex-
                            Institut National d'Économie) est une entité de l'université d'Abomey -Calavi chargée de la
                            formation professionnelle. Elle a été créée en 1980, sous le nom d'<span
                                class="font-bold">Institut National d'Économie (INE)</span>. Cependant, elle changera
                            d'appellation pour devenir (ENEAM) en <span class="font-bold">2002</span>.
                        </p>
                        <p class="mb-5">
                            À sa création en <span class="font-bold">1980</span>, l'École Nationale d'Économie Appliquée et
                            de Management a été dirigée par un comité ad'hoc composé de trois membres :
                        <div class="font-semibold">
                            <h3> → Dr. BANKOLE Antoine : <span class="font-normal">Président</span> </h3>
                            <h3> → Dr. AGBOGBA A. Paul : <span class="font-normal">Chargé des affaires académiques</span>
                            </h3>
                            <h3> → Pr AMOUSSOUGA GERO Fulbert : <span class="font-normal">Chargé des affaires financières et
                                    administratives</span> </h3>
                        </div>
                        </p>
                    </div>
                </div>
            </div>
            <div class="">
                <div class=" text-gray-700  my-10">
                    <div class="mb-10">
                        <h3 class="text-lg md:text-3xl mb-10 md:mb-20 font-bold text-bleu uppercase p-3 border text-center min-w-min bg-green-200 "> Les directeurs de 1982 à nos jours
                        </h3>
                        {{-- <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div> --}}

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
                            {{-- 2009 - 2012 --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_avatar.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu">Dr. PRINCE-AGBODJAN L. Joseph</p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-bold  text-bleu">2009 - 2012</p>

                                    </div>
                                </div>
                            </div>
                            {{-- 2003 - 2009 --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_avatar.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu"> Dr. DADO Codjo</p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-bold  text-bleu">2003 - 2009</p>

                                    </div>
                                </div>
                            </div>
                            {{-- 1998 - 2003 --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_avatar.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu">Dr. FAGNISSE Siméon</p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-bold  text-bleu">1998 - 2003</p>

                                    </div>
                                </div>
                            </div>
                            {{-- 1997 - 1998 --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_avatar.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu">  Dr. AGOSSA Laurent</p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-bold  text-bleu">1997 - 1998 </p>

                                    </div>
                                </div>
                            </div>
                            {{-- 1991 - 1997 --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_avatar.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu">Dr. AGBOGBA A. Paul</p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-bold  text-bleu">1991 - 1997</p>

                                    </div>
                                </div>
                            </div>
                            {{-- 1982 - 1991 --}}
                            <div class="bg-green-200 rounded-md">
                                <div class="flex flex-col">
                                    <div class=" bottom-5 left-4 md:left-5 relative">
                                        <img src="{{ asset('images/directeurs/img_avatar.jpg') }}" alt="" class="  w-80 h-80 rounded-2xl object-cover object-center" data-aos="zoom-in" data-aos-duration="1000">
                                    </div>
                                    <div class="p-3 text-center bottom-5 relative">
                                        <p class="font-bold text-bleu"> Dr. DANSOU E. Félix</p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-medium italic text-sm text-bleu"></p>
                                        <p class="font-bold  text-bleu">1982 - 1991 </p>

                                    </div>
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
