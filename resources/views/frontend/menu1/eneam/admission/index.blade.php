@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    Admission à l'ENENAM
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
    Admission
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
        <div class="px-5 md:px-10 lg:px-20 mb-10 md:text-lg font-normal leading-7">
            <div class="my-5">
                <h3 class="text-lg md:text-3xl font-bold text-bleu">Préalabre</h3>
                <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                <p>
                    L’admission dans les différentes formations de l’Ecole Nationale d'Econnomie Appliquée
                    est conditionnée au préalable par une préinscription. En effet, la préinscription est la phase au cours
                    de laquelle l’apprenant manifeste sa volonté de suivre une formation. Elle doit être suivie peu de temps
                    après par une inscription car en général, le nombre d’apprenants admis dans chaque formation est très
                    limité. Pour les informations relatives à la préinscription veuillez envoyer un message électronique à
                    l’adresse : contact@eneam.uac.bj L’admission à ENEAM se fait sur étude de dossier.
                </p>
            </div>
            <div class="licence">
                <div class="my-5 md:my-10">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">Admission au cycle licence</h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                </div>

                <div id="accordion-open" data-accordion="open">
                    <h2 id="accordion-open-heading-1">
                        <button type="button"
                            class="flex items-center justify-between w-full p-5 font-medium text-left border border-b-0 border-gray-200 rounded-t-xl"
                            data-accordion-target="#accordion-open-body-1" aria-expanded="true"
                            aria-controls="accordion-open-body-1">
                            <span class="flex items-center text-black font-semibold text-xl"><svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                        clip-rule="evenodd"></path>
                                </svg> Condition Générales</span>
                            <svg data-accordion-icon="" class="w-6 h-6 rotate-180 shrink-0" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-open-body-1" class="" aria-labelledby="accordion-open-heading-1">
                        <div class="p-5  border border-b-0 border-gray-200 dark:border-gray-700 dark:bg-gray-900">
                            <p class="mb-2  dark:text-gray-400">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                            </p>
                        </div>
                    </div>
                    <h2 id="accordion-open-heading-2">
                        <button type="button"
                            class="flex items-center justify-between w-full p-5 font-medium text-left  border border-b-0 border-gray-200   dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover: dark:hover:bg-gray-800"
                            data-accordion-target="#accordion-open-body-2" aria-expanded="false"
                            aria-controls="accordion-open-body-2">
                            <span class="flex items-center text-black font-semibold text-xl"><svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                        clip-rule="evenodd"></path>
                                </svg>Dossier de candidature</span>
                            <svg data-accordion-icon="" class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-open-body-2" class="hidden" aria-labelledby="accordion-open-heading-2">
                        <div class="p-5  border border-b-0 border-gray-200 dark:border-gray-700">
                            <p class="mb-2  dark:text-gray-400">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                            </p>
                        </div>
                    </div>
                    <h2 id="accordion-open-heading-3">
                        <button type="button"
                            class="flex items-center justify-between w-full p-5 font-medium text-left   border border-gray-200   dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover: dark:hover:bg-gray-800"
                            data-accordion-target="#accordion-open-body-3" aria-expanded="false"
                            aria-controls="accordion-open-body-3">
                            <span class="flex items-center text-black font-semibold text-xl"><svg class="w-5 h-5 mr-2 shrink-0 fill-black" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                        clip-rule="evenodd"></path>
                                </svg> <span class="text-black font-semibold text-xl">Procedure de séléction</span> </span>
                            <svg data-accordion-icon="" class="w-6 h-6 shrink-0 fill-black " fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-open-body-3" class="hidden" aria-labelledby="accordion-open-heading-3">
                        <div class="p-5  border border-t-0 border-gray-200 dark:border-gray-700">
                            <p class="mb-2  dark:text-gray-400">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores
                                amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint
                                dignissimos neque necessitatibus optio odio dolor?
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="master">
                <div class="my-5 md:my-10">
                    <h3 class="text-lg md:text-3xl font-bold text-bleu">Admission au cycle Master</h3>
                    <div class="w-20 h-2 md:h-4  my-2 bg-bleu" data-aos="fade-down" data-aos-duration="3000"> </div>
                </div>

                <div id="accordion-flush" data-accordion="collapse"
                    data-active-classes="dark:bg-gray-900 dark:text-white"
                    data-inactive-classes="dark:text-gray-400">
                    <h2 id="accordion-flush-heading-1">
                        <button type="button"
                            class="flex items-center justify-between w-full py-5 font-medium text-left border-b border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-gray-900 dark:text-white"
                            data-accordion-target="#accordion-flush-body-1" aria-expanded="false"
                            aria-controls="accordion-flush-body-1">
                            <span class="text-black font-semibold text-xl">Conditions Générales</span>
                            <svg data-accordion-icon="" class="w-6 h-6 rotate-180 shrink-0" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-flush-body-1" class="" aria-labelledby="accordion-flush-heading-1">
                        <div class="py-5 font-normal border-b border-gray-200 dark:border-gray-700">
                            <p class="mb-2  dark:text-gray-400">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                             </p>
                        </div>
                    </div>
                    <h2 id="accordion-flush-heading-2">
                        <button type="button"
                            class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400"
                            data-accordion-target="#accordion-flush-body-2" aria-expanded="false"
                            aria-controls="accordion-flush-body-2">
                            <span class="text-black font-semibold text-xl">Dossier de candidature</span>
                            <svg data-accordion-icon="" class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-flush-body-2" class="hidden" aria-labelledby="accordion-flush-heading-2">
                        <div class="py-5 font-light border-b border-gray-200 dark:border-gray-700">
                            <p class="mb-2  dark:text-gray-400">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                             </p>
                        </div>
                    </div>
                    <h2 id="accordion-flush-heading-3">
                        <button type="button"
                            class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400"
                            data-accordion-target="#accordion-flush-body-3" aria-expanded="false"
                            aria-controls="accordion-flush-body-3">
                            <span class="text-black font-semibold text-xl">Procedure de séléction</span>
                            <svg data-accordion-icon="" class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-flush-body-3" class="hidden" aria-labelledby="accordion-flush-heading-3">
                        <div class="py-5 font-light border-b border-gray-200 dark:border-gray-700">
                            <p class="mb-2  dark:text-gray-400">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nihil explicabo magni asperiores amet ut molestiae saepe impedit numquam cumque! Nisi natus praesentium earum sint dignissimos neque necessitatibus optio odio dolor?
                             </p>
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
