@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Département de la Planification et du développement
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
    Planification et Développement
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
        <div class="px-5 md:px-10 lg:px-20">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Filières disponible pour le Cycle I</h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
            <div class=" text-gray-700 my-10 grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-10">
                <div class="mb-5 md:mb-10 bg-gray-300 p-2 md:p-5 lg:p-10">
                    <h3 class="text-base md:text-xl font-bold text-bleu"> Spécialités en Licence classique (Bac+3)</h3>
                    <div class="w-40 h-1  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            Planification et Gestion des Projets (PGP) ;
                        </p>
                        <p>
                            Développement Local et Régional (DLR) ;
                        </p>
                        <p>
                            Economie et Gestion de l’Environnement (EGE).
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="px-5 md:px-10 lg:px-20">
            <h3 class="text-lg md:text-3xl font-bold text-bleu">Filières disponible pour le Cycle II</h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
            <div class=" text-gray-700 my-10 grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-10">
                <div class="mb-5 md:mb-10 bg-gray-300 p-2 md:p-5 lg:p-10">
                    <h3 class="text-base md:text-xl font-bold text-bleu">Spécialité en Master professionnel (Licence +2)</h3>
                    <div class="w-40 h-1  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            Planification et Gestion des Projets (PGP).
                        </p>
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
