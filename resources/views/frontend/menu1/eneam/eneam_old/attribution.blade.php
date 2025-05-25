@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    ATTRIBUTION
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
    Attributions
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
            <div class="grid grid-cols-1 md:grid-cols-1  ">
                <div class="w-full md:w-2/3 p-5 md:p-10 bg-white flex flex-col space-y-4 mb-5  text-gray-700">
                    <p >
                        - Coordonner l'élaboration continue des statistiques en ce qui concerne : les étudiants (inscription,
                        résultats, diplômes, etc.), les enseignants et le personnel administratif (qualifications et plan de
                        formation du personnel administratif) ;<br>

                    </p>
                    <p>
                        - Coordonner les opérations d’enquêtes et les études ;
                    </p>
                    <p >
                        - Assurer l’analyse des performances ;
                    </p>
                     <p >
                       - Assurer le développement des TIC au sein de chaque service ;
                    </p>
                    <p >
                        - Mettre en place des logiciels dans le but d'optimiser le rendement de tous les services ;
                    </p>
                    <p >
                        - Administrer le réseau interne de l’ENEAM ;
                    </p>
                    <p>
                        Assurer la maintenance des machines et du système de vidéo surveillance.
                    </p>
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
