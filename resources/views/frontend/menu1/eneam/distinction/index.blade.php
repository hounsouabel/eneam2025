@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    les distinctions de l'ENEAM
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
    Distinctions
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
        <div class="px-5 md:px-10 lg:px-20 mb-10 font-normal text-justify">
            <div class="">
                <div class="flex flex-col md:flex-row justify-between items-center bg-white p-4 md:p-10 rounded-lg shadow-lg mb-5 md:mb-10">
                    <div class="w-full md:w-2/3 order-2 md:order-1">
                        <div class=" flex flex-col justify-center ">
                            <h3 class="text-lg md:text-3xl font-bold text-bleu mt-3 md:mt-0">2022</h3>
                            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                        </div> Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci
                        natus
                        consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est,
                        beatae
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci natus
                        consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est,
                        beatae
                    </div>
                    <div class="w-full md:w-1/3 order-1 md:order-2">
                        <img src="{{ asset('images/directeurs/img_worou.jpg') }}" alt=""
                            class="p-2 md:p-5 rounded-lg object-center object-cover">
                    </div>
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center bg-white p-4 md:p-10 rounded-lg shadow-lg mb-5 md:mb-10">
                    <div class="w-full md:w-2/3 order-2 md:order-1">
                        <div class=" flex flex-col justify-center ">
                            <h3 class="text-lg md:text-3xl font-bold text-bleu mt-3 md:mt-0">2022</h3>
                            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                        </div> Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci
                        natus
                        consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est,
                        beatae
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci natus
                        consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est,
                        beatae
                    </div>
                    <div class="w-full md:w-1/3 order-1 md:order-2">
                        <img src="{{ asset('images/directeurs/img_worou.jpg') }}" alt=""
                            class="p-2 md:p-5 rounded-lg object-center object-cover">
                    </div>
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center bg-white p-4 md:p-10 rounded-lg shadow-lg mb-5 md:mb-10">
                    <div class="w-full md:w-2/3 order-2 md:order-1">
                        <div class=" flex flex-col justify-center ">
                            <h3 class="text-lg md:text-3xl font-bold text-bleu mt-3 md:mt-0">2022</h3>
                            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                        </div> Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci
                        natus
                        consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est,
                        beatae
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci natus
                        consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est,
                        beatae
                    </div>
                    <div class="w-full md:w-1/3 order-1 md:order-2">
                        <img src="{{ asset('images/directeurs/img_worou.jpg') }}" alt=""
                            class="p-2 md:p-5 rounded-lg object-center object-cover">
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
