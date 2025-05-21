@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Les doctorants de l'ENEAM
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
    Doctorants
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
        <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-8 text-justify">
            <div class="my-5">
                <h3 class="text-lg md:text-3xl font-bold text-bleu">Cette page arrive bientôt</h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
            </div>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci natus
            consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est, beatae
            rem.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci natus
            consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est, beatae
            rem.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci natus
            consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est, beatae
            rem.
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni, nesciunt tempora vel adipisci natus
            consectetur? Eos delectus, tenetur sed ex amet possimus tempora reiciendis, fuga voluptas ea est, beatae
            rem.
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
