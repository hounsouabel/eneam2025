@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    vocation et mission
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
    mission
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
            <div class=" text-gray-700 my-10 grid grid-cols-1 gap-5 ">
                <div class="mb-5 md:mb-10 bg-gray-300 p-2 md:p-5 lg:p-10">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">Vocation</h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            L'Ecole Nationale d'Economie Appliquée et de Management (ENEAM) est un établissement public de
                            formation professionnelle dans les domaines de l'Economie Appliquée et du Management des
                            Organisations.
                        </p>
                        <p>
                            L'Ecole a pour vocation d'être un <span class="font-bold">Centre de Référence</span> tant pour
                            les établissements privés de l'intérieur que pour les établissements à vocation similaire de la
                            région.
                        </p>
                        <p>
                            Concrètement la vocation première de l'Ecole est de mettre à la disposition du marché, les
                            meilleurs cadres dont les entreprises, les administrations et les autres organisations
                            nationales et internationales ont besoin pour participer effectivement et efficacement au
                            développement économique et social du Bénin et des autres pays de la sous-région et de
                            l'Afrique.
                        </p>
                    </div>
                </div>
                <div class="mb-5 md:mb-10   min-h-min">
                    <div class="bg-gray-300 p-2 md:p-5 lg:p-10">
                        <h3 class="text-lg md:text-3xl font-bold text-bleu">Notre vision </h3>
                        <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                        <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                            <p>
                                L’ENEAM est une grande école multi site, leader des formations d’élites en économie
                                appliquée et
                                en management, véritable pôle d’excellence dans la sous-région de l’Afrique et dans le reste
                                du
                                monde.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="mb-5 md:mb-10 bg-gray-300 p-2 md:p-5 lg:p-10">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">Notre Mission </h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            La mission de l’ENEAM est de mettre sur le marché du travail des cadres compétents dont les
                            entreprises, les administrations et les autres organisations nationales et internationales ont
                            besoin pour participer efficacement au développement du Bénin, de la sous-région, de l’Afrique
                            et du reste du monde.
                        </p>
                    </div>
                </div>
                <div class="mb-5 md:mb-10 bg-gray-300 p-2 md:p-5 lg:p-10">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">Nos valeurs </h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                    <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                        <p>
                            Les valeurs partagées par l’ensemble des acteurs de l’ENEAM sont:
                        </p>
                        <p class="font-medium">
                            - L’esprit d’équipe et d’engagement <br>
                            - L’excellence <br>
                            - Le partenariat <br>
                            - La reddition des comptes <br>
                        </p>
                    </div>
                </div>

            </div>
            <div class="mb-5 md:mb-10 p-2 md:p-5 lg:p-10 bg-gray-300">
                <h3 class="text-lg md:text-3xl font-bold text-bleu">Nos objectifs </h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                <div class="md:text-lg font-normal leading-8 text-justify space-y-5">
                    <p>
                        Les objectifs partagés par l’ensemble des acteurs de l’ENEAM sont :
                    </p>
                    <p class="font-medium">
                        - Promouvoir les offres de formation et développer les méthodes d’enseignement novatrices <br>
                        - Développer la recherche <br>
                        - Améliorer la gouvernance de l’ENEAM <br>
                        - Renforcer et promouvoir le partenariat <br>
                        - Développer et moderniser la communication <br>
                        - Instaurer une vie estudiantine de qualité <br>
                    </p>
                    <p>
                        Pour accomplir cette mission, l'ENEAM dispose de deux niveaux ou cycles de formation des cadres.
                    </p>
                    <div>
                        <h2 class="font-bold text-lg">Cycle 1</h2>
                        <p>
                            - Formation des cadres ingénieurs des travaux <br>
                        </p>
                    </div>
                    <div>
                        <h2 class="font-bold text-lg">Cycle 2</h2>
                        <p>
                            - Formation d'ingénieurs de conception et d'administrateurs <br>
                        </p>
                    </div>
                    <div>
                        <h2 class="font-bold text-lg">Cycles de programmes spéciaux</h2>
                        <p>
                            - Formations diplomantes ou non. <br>
                        </p>
                    </div>
                    <p class="font-bold text-lg">
                        A la fin de chaque cycle, il est délivré un diplôme portant mention de la filière et de la
                        spécialité.
                    </p>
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
