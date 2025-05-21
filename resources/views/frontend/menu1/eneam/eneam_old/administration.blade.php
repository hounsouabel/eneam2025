@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Administration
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
    Administration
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
        <div class="px-5 md:px-10 lg:px-20 ">
            <div class=" text-gray-700  my-10 grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-10 ">
                <div class="mb-5 md:mb-10 bg-gray-200 p-2 md:p-5 lg:p-10" data-aos="fade-up-right" data-aos-duration="3000">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">1°) La Direction de l'ENEAM </h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            La Direction est l’organe exécutif de l’ENEAM et à ce titre, elle comprend :
                        </p>
                        <p>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Président :</span> <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Directeur-Ajoint :</span> <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Sécrétaire-Général-d'Entité</span> <br>
                        </p>
                        <div class="mb-5">
                            <div>
                                <h3 class="text-base md:text-xl font-bold text-bleu">Attributions du Directeur</h3>
                                <div class="w-5 h-2 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                            </div>
                            <p>
                                Le Directeur est le garant des intérêts de l’École.
                            </p>
                        </div>
                        <div class="mb-5">
                            <div>
                                <h3 class="text-base md:text-xl font-bold text-bleu">Attributions du Directeur-Ajoint</h3>
                                <div class="w-5 h-2 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                            </div>
                            <p>
                                Le Directeur-Adjoint est chargé de la Coordination des Affaires académiques et pédagogiques de l'École. Dans l'exercice de sa fonction, il se fait régulièrement assister par les Chefs de Départements.
                            </p>
                        </div>
                        <div class="mb-5">
                            <div>
                                <h3 class="text-base md:text-xl font-bold text-bleu">Attributions du Sécrétaire-Général-d'Entité</h3>
                                <div class="w-5 h-2 my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                            </div>
                            <p>
                                Le Secrétaire Général d'Entité se charge de l’organisation, de la planification et de la coordination des activités des services administratifs et techniques de l'entité, de la définition et de l’application des procédures de gestion administrative et financière, de la gestion des actes administratifs et des affaires disciplinaires.                            </p>
                        </div>
                    </div>
                </div>
                <div class="mb-5 md:mb-10 bg-gray-200 p-2 md:p-5 lg:p-10" data-aos="fade-up-left" data-aos-duration="3000">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">2°) Le Conseil de Direction de l'ENEAM </h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            Le Conseil de Direction assiste le Directeur dans sa gestion courante de l’école. Il se réunit au moins une fois par semaine. Le Conseil de Direction est composé ainsi qu'il suit :
                        </p>
                        <p>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Président :</span> Le Directeur de l'ENEAM <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Vice-Président :</span> Le Directeur-Adjoint de l'ENEAM <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Rapporteur :</span> Le Secrétaire Général d'Entité de l'ENEAM <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Les Membres :</span>  Les Chefs de Service et les personnes ressources en cas de besoin. <br>
                        </p>
                    </div>
                </div>
                <div class="mb-5 md:mb-10 bg-gray-200 p-2 md:p-5 lg:p-10" data-aos="fade-up-right" data-aos-duration="3000">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">3°) Le Comité de Direction de l'ENEAM </h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            Le Comité de Direction est un organe consultatif. Il est composé comme suit :                        </p>
                        <p>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Président :</span> Le Directeur de l'ENEAM <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Vice-Président :</span> Le Directeur-Adjoint de l'ENEAM <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Le Rapporteur :</span> Le Secrétaire Général d'Entité de l'ENEAM <br>
                            <span class="text-bleu font-bold text-3xl">→</span> <span class="font-bold">Les Membres :</span>
                            <ul class="m-0 p-0">
                                <li>- Les Chefs de Service et les personnes ressources en cas de besoin</li>
                                <li>- Un Représentant par syndicat du personnele enseignant</li>
                                <li>- Un Représentant par syndicat du personnel administratif et technique</li>
                                <li>- Deux Représentants des étudiants de l'ENEAM</li>
                            </ul>
                        </p>
                    </div>
                </div>
                <div class="mb-5 md:mb-10 bg-gray-200 p-2 md:p-5 lg:p-10" data-aos="fade-up-left" data-aos-duration="3000">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">4°) Le Conseil de Gestion de l'ENEAM </h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal text-justify ">
                        <p>
                            Le Conseil de gestion de l’ENEAM comprend :
                        </p>
                        <div class="flex md:items-center ">
                           -
                              Le Représentant du Ministre chargé de l’Enseignement Supérieur (Président)
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Le Représentant du Recteur de l’UAC (1er Vice-Président)
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Le Directeur de l’ENEAM (2ème Vice-Président)
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Le Directeur-Adjoint de l’ENEAM
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Le Secrétaire Général d’Entité de l’ENEAM (Secrétaire de Séance)
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Les Chefs de Départements
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Deux (02) Représentants des Enseignants permanents de l'École
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Deux (02) Représentants du Bureau des Étudiants de l'École
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Le Représentant du personnel administratif et technique
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Le Représentant de l’Organisation des employeurs du Bénin
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Le Représentant de la Chambre de Commerce et de l’Industrie du Bénin
                        </div>
                        <div class="flex md:items-center ">
                           -
                              Deux (02) Représentants des anciens étudiants de l’ENEAM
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
