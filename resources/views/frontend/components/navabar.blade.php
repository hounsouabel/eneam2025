<nav class="">
    <div class=" sm:px-10 md:px-8 lg:py-0 lg:pl-0 flex items-center bg-gray-200  md:bg-white  w-full shadow-md z-50 text-bleu top-0 fixed">
        <div class="flex flex-wrap md:flex-nowrap items-center justify-between py-5  md:py-0 w-full">
            {{-- <div class="lg:hidden">
                <a href="{{ route('welcome') }}" class="bg-bleu py-6 text-white font-bold px-4">ENEAM</a>
            </div> --}}
            <div class="hidden w-full lg:block  bg-bleu text-white font-bold text-base  justify-center items-center">
                <div class="py-6 pl-2">
                    <a href="{{ route('welcome') }}" class="mb-1">Ecole Nationale D'Economie Appliquée et de
                        Management</a> <br>
                    <a href="{{ route('welcome') }}" class="">The Benin School of Applied Economics and
                        Management</a>
                </div>
            </div>

            <div class="flex justify-end items-center">
                <button data-collapse-toggle="mobile-menu" type="button"
                    class=" text-green_cbrs ml-5 rounded-lg md:hidden " aria-controls="mobile-menu-2"
                    aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-grid-3x3-gap-fill h-8 fill-bleu"
                        viewBox="0 0 16 16">
                        <path
                            d="M1 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2zM1 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V7zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V7zM1 12a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-2z" />
                    </svg>
                    <svg class="hidden h-8" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
                {{-- Bouton pour ouvrir les liens secondaires --}}
                <div class="relative self-start  md:inset-y-10 pr-14 md:mx-0 block md:hidden">
                    <div id="btn_recherche1" class=" absolute -inset-y-2 w-full">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="bi bi-filter-left font-bold h-12 md:h-8 fill-bleu" viewBox="0 0 16 16">
                            <path
                                d="M2 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="hidden w-full md:block md:w-auto mt-5 md:mt-0  bg-white  md:py-0" id="mobile-menu">
                <ul
                    class="flex flex-col md:flex-row  md:items-center md:mt-0 md:font-bold md:text-xs lg:text-base tracking-widest uppercase">
                    <li class="my-2 md:my-0">
                        <a href=" {{ route('welcome') }}"
                            class="block py-2 px-2 md:py-9 md:px-3 hover:bg-bleu mx-2 md:mx-1 lg:mx-2 hover:text-white">
                            Accueil </a>
                    </li>
                    <li class="dropdown my-3 md:my-0">
                        <div class="flex items-center py-2 px-2 md:py-9 md:px-3 dropbtn hover:bg-bleu  hover:text-white cursor-pointer "
                            id="try">
                            <span class="mx-2 md:mx-1 lg:mx-2">L'ENEAM</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-chevron-down w-4 h-4 fill-current"
                                viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </div>
                        <div class="dropdown-content  md:text-xs dr bg-bleu">
                            <a href=" {{ route('historique') }} " class="hover:bg-gray-600">Historique & Anciens
                                directeurs</a>
                            <a href=" {{ route('mission') }} " class="hover:bg-gray-600">Mission & Vocation</a>
                            <a href=" {{ route('fonctionnement') }} " class="hover:bg-gray-600">Fonctionnement</a>
                            <a href=" {{ route('service') }} " class="hover:bg-gray-600">Les Services</a>
                            <a href=" {{ route('administration') }} " class="hover:bg-gray-600">L'Administration</a>
                            <a href=" {{ route('enseignant') }} " class="hover:bg-gray-600">Annuaire des
                                enseignants</a>
                            <a href=" {{ route('bibliothèque') }} " class="hover:bg-gray-600">Bibliothèque</a>
                            <a href=" {{ route('partenaire') }} " class="hover:bg-gray-600">Partenaires</a>
                            <a href=" {{ route('contact') }} " class="hover:bg-gray-600">Contact</a>
                        </div>
                    </li>
                    <li class="dropdown my-3 md:my-0">
                        <div class="flex items-center  py-2 px-2 md:py-9 md:px-3 dropbtn hover:bg-bleu  hover:text-white cursor-pointer"
                            id="activite">
                            <span class="mx-2 md:mx-1 lg:mx-2">FORMATION</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-chevron-down w-4 h-4 fill-current"
                                viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </div>
                        <div class="dropdown-content  md:text-xs bg-bleu ">
                            {{-- <a href=" {{ route('cbrsi-jrsa') }}" class="hover:bg-bleu">JRSA</a> --}}
                            <a href=" {{ route('lmd') }} " class="hover:bg-gray-600">Système LMD</a>
                            <a href=" {{ route('departement') }} " class="hover:bg-gray-600"> Les DEPARTEMENTS de
                                formation</a>
                        </div>
                    </li>
                    <li class="dropdown my-3 md:my-0">
                        <div class=" flex items-center py-2 px-2  md:py-9 md:px-3 dropbtn hover:bg-bleu  hover:text-white cursor-pointer"
                            id="publication">
                            <span class="mx-2 md:mx-1 lg:mx-2">RECHERCHES</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-chevron-down w-4 h-4 fill-current"
                                viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z" />
                            </svg>

                        </div>
                        <div class="dropdown-content  md:text-xs bg-bleu ">
                            <a href=" {{ route('cream') }} " class="hover:bg-gray-600">CREAM</a>
                            <a href=" {{ route('publication') }} " class="hover:bg-gray-600">PUBLICATIONS</a>
                            <a href=" {{ route('doctorant') }}" class="hover:bg-gray-600">DOCTORANTS</a>
                        </div>
                    </li>
                    <li class="dropdown my-3 md:my-0">
                        <div class="flex items-center py-2 px-2 md:py-9 md:px-3 hover:bg-bleu  hover:text-white cursor-pointer"
                            id="bibliotheque">
                            <span class="mx-2 md:mx-1 lg:mx-2">ETUDIANTS</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-chevron-down w-4 h-4 fill-current"
                                viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </div>
                        <div class="dropdown-content  md:text-xs bg-bleu ">
                            <a href=" {{ route('bue') }} " class="hover:bg-gray-600">BUE</a>
                            <a href=" {{ route('bcs') }} " class="hover:bg-gray-600">BCS</a>
                            <a href=" {{ route('club') }} " class="hover:bg-gray-600">CLUBS & ASSOCIATIONS</a>
                            <a href=" {{ route('cous-uac') }} " class="hover:bg-gray-600">COUS-UAC</a>
                            <a href=" {{ route('infirmerie') }} " class="hover:bg-gray-600">INFIRMERIE</a>
                        </div>
                    </li>
                    {{-- Bouton pour ouvrir les liens secondaires --}}
                    <div class="relative self-start inset-y-5 md:inset-y-10 mx-3 md:mx-0 hidden md:block bg-white ">
                        <div id="btn_recherche" class=" absolute -inset-y-2 w-full h-full bg-white">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="bi bi-filter-left font-bold h-12 md:h-8 fill-bleu " viewBox="0 0 16 16">
                                <path
                                    d="M2 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z" />
                            </svg>
                        </div>
                    </div>
                </ul>

            </div>
        </div>



    </div>

    {{-- Lien secondaires --}}
    <div class="fixed top-0 z-30 w-full">
        <div id="recherche" class="hidden">
            <div class="w-full flex flex-col bg-white-200  text-bleu animationRecherche overflow-auto md:overflow-hidden"
                id="close">
                <nav class="flex flex-col h-screen justify-center bg-white">
                    <div class="flex items-center justify-between  px-10 sm:px-16 lg:px-24">
                        <div class="flex items-center">
                            <h3 class="text-xs md:text-3xl font-bold hidden">Liens secondaires</h3>
                        </div>
                        <div id="fermer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                class="bi bi-x-octagon w-10 h-10 cursor-pointer" viewBox="0 0 16 16">
                                <path
                                    d="M4.54.146A.5.5 0 0 1 4.893 0h6.214a.5.5 0 0 1 .353.146l4.394 4.394a.5.5 0 0 1 .146.353v6.214a.5.5 0 0 1-.146.353l-4.394 4.394a.5.5 0 0 1-.353.146H4.893a.5.5 0 0 1-.353-.146L.146 11.46A.5.5 0 0 1 0 11.107V4.893a.5.5 0 0 1 .146-.353L4.54.146zM5.1 1 1 5.1v5.8L5.1 15h5.8l4.1-4.1V5.1L10.9 1H5.1z" />
                                <path
                                    d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </div>
                    </div>
                    <div class="px-10 sm:px-16 lg:px-24 py-10  text-slate-800 overflow-auto">
                        <div class="grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-4 text-lg font-medium ">

                            <div>
                                <h2 class="mb-6 text-3xl font-bold ">Dépôts </h2>
                                <ul class="space-y-8">
                                    <li class="mb-4">
                                        <a href="{{ route('admission') }}" class="hover:text-bleu">Admission Licence & Master</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('etudiants.memoires.index') }}" class="hover:text-bleu">Memoires Licence & Master</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('acte-academique') }}" class="hover:text-bleu">Retrait Bulletin & Attestation</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('depot-plainte') }}" class="hover:text-bleu">Plaintes & suggestions</a>
                                        <hr class="my-2">
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <h2 class="mb-6 text-3xl font-bold ">Consultations</h2>
                                <ul class="space-y-8">
                                    <li class="mb-4">
                                        <a href="{{ route('consultation') }}" class="hover:text-bleu">Procès Verbal (PV)</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('consultation') }}" class="hover:text-bleu ">Reprises</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('reclamation') }}" class="hover:text-bleu">Réclamations</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('deliberation.resultats') }}" class="hover:text-bleu">Délibérations</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('front-evaluations') }}" class="hover:text-bleu">Formulaires d'évalutaion d'enseignement</a>
                                        <hr class="my-2">
                                    </li>
                                    {{-- <li class="mb-4">
                                        <a href=" " class="">Bue & Bcs</a>
                                        <hr class="my-2">
                                    </li> --}}
                                </ul>
                            </div>
                            <div>
                                <h2 class="mb-6  text-3xl font-bold  "> Communiqués </h2>
                                <ul class="space-y-8">
                                    <li class="mb-4">
                                        <a href="{{ route('communiques') }}" class=" hover:text-bleu ">DESCOGEF 2020</a>
                                        <hr class="my-2">

                                    </li>

                                    <li class="mb-4">
                                        <a href="{{ route('communiques') }}" class=" hover:text-bleu">DESCOGEF 2021</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href="{{ route('communiques') }}" class="hover:text-bleu">RESA 2020-2021</a>
                                        <hr class="my-2">
                                    </li>
                                    <div class="my-5">
                                        <a href="{{ route('communiques') }}"
                                            class="inline-block px-6 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase shadow-md hover:bg-green-700 hover:shadow-lg focus:bg-green-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-green-800 active:shadow-lg transition duration-150 ease-in-out">
                                            Voir plus
                                        </a>
                                    </div>
                                    {{-- <li class="mb-4">
                                        <a href=" " class="">Bibliothèque</a>
                                        <hr class="my-2">
                                    </li> --}}
                                </ul>
                            </div>
                            <div class="">
                                <h2 class="mb-6  text-3xl font-bold "> Alumni Etudiant </h2>
                                <div class="text-xs text-justify">
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tenetur enim ea, dolorem
                                    aspernatur maxime adipisci veniam incidunt mollitia magnam perspiciatis eaque
                                    voluptates assumenda delectus vero alias labore? Sunt, officia nostrum?
                                </div>
                                <div class="my-5">
                                    <a href="{{ route('alumni') }}"
                                        class="inline-block px-6 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">
                                        S'inscrire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    {{-- Liens secondaires --}}
    {{-- <div class="fixed top-0 z-30 w-full">
        <div id="recherche1" class="hidden">
            <div
                class=" h-screen w-full flex flex-col bg-white-200  text-bleu animationRecherche mt-10 md:mt-20  overflow-auto md:overflow-hidden">
                <nav>
                    <div class="px-10 sm:px-16 lg:px-24 py-10  bg-slate-800  text-white h-screen overflow-auto">
                        <div class="flex items-center justify-between ">
                            <div class="flex items-center mt-20 ">
                                <h3 class="text-xs md:text-3xl font-bold hidden md:block">Liens secondaires</h3>
                            </div>
                            <div id="fermer1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-x-octagon w-10 h-10 cursor-pointer" viewBox="0 0 16 16">
                                    <path
                                        d="M4.54.146A.5.5 0 0 1 4.893 0h6.214a.5.5 0 0 1 .353.146l4.394 4.394a.5.5 0 0 1 .146.353v6.214a.5.5 0 0 1-.146.353l-4.394 4.394a.5.5 0 0 1-.353.146H4.893a.5.5 0 0 1-.353-.146L.146 11.46A.5.5 0 0 1 0 11.107V4.893a.5.5 0 0 1 .146-.353L4.54.146zM5.1 1 1 5.1v5.8L5.1 15h5.8l4.1-4.1V5.1L10.9 1H5.1z" />
                                    <path
                                        d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                </svg>
                            </div>
                        </div>
                        <div class="grid gap-8  md:pt-24 grid-cols-1 md:grid-cols-2 lg:grid-cols-4 text-lg ">
                            <div>
                                <h2 class="mb-6  text-xl font-bold  "> Liens rapides </h2>
                                <ul class="">
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">DESCOGEF 2020</a>
                                        <hr class="my-2">

                                    </li>

                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu ">DESCOGEF 2021</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">RESA 2020-2021</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">FRAIS DE MEMOIRE</a>
                                        <hr class="my-2">
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <h2 class="mb-6  text-xl font-bold ">Dépôts </h2>
                                <ul class="">
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Dossier Master</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class=" hover:text-bleu">Memoire Master</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Mémoire Licence</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Plaintes ou suggestions</a>
                                        <hr class="my-2">
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <h2 class="mb-6 text-xl font-bold ">Consultations</h2>
                                <ul class="">
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Procès Verbal (PV)</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class=" hover:text-bleu">Reprises</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Réclamations</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Fiches de notes</a>
                                        <hr class="my-2">
                                    </li>
                                </ul>
                            </div>
                            <div class="">
                                <h2 class="mb-6  text-xl font-bold "> Club Alumni </h2>
                                <div class="text-md text-justify">
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tenetur enim ea, dolorem
                                    aspernatur maxime adipisci veniam incidunt mollitia magnam perspiciatis eaque
                                    voluptates assumenda delectus vero alias labore? Sunt, officia nostrum?
                                </div>
                                <div class="my-5">
                                    <a href=""
                                        class="inline-block px-6 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">
                                        S'inscrire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div> --}}
    <div class="fixed top-0 z-30 w-full">
        <div id="recherche1" class="hidden">
            <div
                class="w-full flex flex-col bg-white-200  text-bleu animationRecherche overflow-auto md:overflow-hidden">
                <nav class="flex flex-col h-screen justify-center pt-24 bg-white ">
                    <div class="flex items-center justify-between  px-10 sm:px-16 lg:px-24">
                        <div class="flex items-center">
                            <h3 class="text-xs md:text-3xl font-bold hidden">Liens secondaires</h3>
                        </div>
                        <div id="fermer1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                class="bi bi-x-octagon w-10 h-10 cursor-pointer" viewBox="0 0 16 16">
                                <path
                                    d="M4.54.146A.5.5 0 0 1 4.893 0h6.214a.5.5 0 0 1 .353.146l4.394 4.394a.5.5 0 0 1 .146.353v6.214a.5.5 0 0 1-.146.353l-4.394 4.394a.5.5 0 0 1-.353.146H4.893a.5.5 0 0 1-.353-.146L.146 11.46A.5.5 0 0 1 0 11.107V4.893a.5.5 0 0 1 .146-.353L4.54.146zM5.1 1 1 5.1v5.8L5.1 15h5.8l4.1-4.1V5.1L10.9 1H5.1z" />
                                <path
                                    d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </div>
                    </div>
                    <div class="px-10 sm:px-16 lg:px-24 py-10  text-slate-800 overflow-auto">
                        <div class="grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-4 text-lg font-medium ">

                            <div>
                                <h2 class="mb-6 text-3xl font-bold ">Dépôts </h2>
                                <ul class="space-y-8">
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Admission Licence/Master</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Memoires Licence/Master</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Retrait Bulletin/Attestation</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Plaintes ou suggestions</a>
                                        <hr class="my-2">
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <h2 class="mb-6 text-3xl font-bold ">Consultations</h2>
                                <ul class="space-y-8">
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Procès Verbal (PV)</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu ">Reprises</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">Réclamations</a>
                                        <hr class="my-2">
                                    </li>
                                    {{-- <li class="mb-4">
                                        <a href=" " class="">Bue & Bcs</a>
                                        <hr class="my-2">
                                    </li> --}}
                                </ul>
                            </div>
                            <div>
                                <h2 class="mb-6  text-3xl font-bold  "> Communiqués </h2>
                                <ul class="space-y-8">
                                    <li class="mb-4">
                                        <a href=" " class=" hover:text-bleu ">DESCOGEF 2020</a>
                                        <hr class="my-2">

                                    </li>

                                    <li class="mb-4">
                                        <a href=" " class=" hover:text-bleu">DESCOGEF 2021</a>
                                        <hr class="my-2">
                                    </li>
                                    <li class="mb-4">
                                        <a href=" " class="hover:text-bleu">RESA 2020-2021</a>
                                        <hr class="my-2">
                                    </li>
                                    <div class="my-5">
                                        <a href=""
                                            class="inline-block px-6 py-4 bg-green-500 text-white font-medium text-xs leading-tight uppercase shadow-md hover:bg-green-700 hover:shadow-lg focus:bg-green-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-green-800 active:shadow-lg transition duration-150 ease-in-out">
                                            Voir plus
                                        </a>
                                    </div>
                                    {{-- <li class="mb-4">
                                        <a href=" " class="">Bibliothèque</a>
                                        <hr class="my-2">
                                    </li> --}}
                                </ul>
                            </div>
                            <div class="">
                                <h2 class="mb-6  text-3xl font-bold "> Alumni Etudiant </h2>
                                <div class="text-xs text-justify">
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Tenetur enim ea, dolorem
                                    aspernatur maxime adipisci veniam incidunt mollitia magnam perspiciatis eaque
                                    voluptates assumenda delectus vero alias labore? Sunt, officia nostrum?
                                </div>
                                <div class="my-5">
                                    <a href=""
                                        class="inline-block px-6 py-4 bg-bleu text-white font-medium text-xs leading-tight uppercase shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">
                                        S'inscrire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</nav>

<script>
    let cbrsi = document.getElementsByClassName('dropdown-content')[0];
    cbrsi.addEventListener("mouseover", () => {
        document.getElementById('try').className =
            "flex items-center  py-2 px-2 md:py-9 md:px-3 dropbtn bg-bleu text-white cursor-pointer"
    });
    cbrsi.addEventListener("mouseout", () => {
        document.getElementById('try').className =
            "flex items-center  py-2 px-2 md:py-9 md:px-3 dropbtn hover:bg-bleu  hover:text-white cursor-pointer"
    });

    let activite = document.getElementsByClassName('dropdown-content')[1];
    activite.addEventListener("mouseover", () => {
        document.getElementById('activite').className =
            "flex items-center py-2 px-2 md:py-9 md:px-3 dropbtn bg-bleu text-white cursor-pointer"
    });
    activite.addEventListener("mouseout", () => {
        document.getElementById('activite').className =
            "flex items-center py-2 px-2 md:py-9 md:px-3 dropbtn hover:bg-bleu  hover:text-white cursor-pointer"
    });

    let publication = document.getElementsByClassName('dropdown-content')[2];
    publication.addEventListener("mouseover", () => {
        document.getElementById('publication').className =
            "flex items-center py-2 px-2 md:py-9 md:px-3 dropbtn bg-bleu text-white cursor-pointer"
    });
    publication.addEventListener("mouseout", () => {
        document.getElementById('publication').className =
            "flex items-center py-2 px-2 md:py-9 md:px-3 dropbtn hover:bg-bleu  hover:text-white cursor-pointer"
    });

    let bibliotheque = document.getElementsByClassName('dropdown-content')[3];
    bibliotheque.addEventListener("mouseover", () => {
        document.getElementById('bibliotheque').className =
            "flex items-center py-2 px-2 md:py-9 md:px-3 dropbtn bg-bleu text-white cursor-pointer"
    });
    bibliotheque.addEventListener("mouseout", () => {
        document.getElementById('bibliotheque').className =
            "flex items-center py-2 px-2 md:py-9 md:px-3 dropbtn hover:bg-bleu  hover:text-white cursor-pointer"
    });
    let btn = document.getElementById('btn_recherche')
    btn.addEventListener('click', () => {
        document.getElementById('recherche').className = "block"
    });
    let btnFermer = document.getElementById('fermer')
    btnFermer.addEventListener('click', () => {
        document.getElementById('recherche').className = "hidden"
    });
    let btn1 = document.getElementById('btn_recherche1')
    btn1.addEventListener('click', () => {
        document.getElementById('recherche1').className = "block"
    });
    let btnFermer1 = document.getElementById('fermer1')
    btnFermer1.addEventListener('click', () => {
        document.getElementById('recherche1').className = "hidden"
    });
</script>
<style lang="css" scoped>
    .h-screen {
        height: 99vh !important;
    }

    /* .ici {
    width: 100%;
      max-width: 1536px;
      margin: auto;
} */
    .alumni {
        background-image: url('{{ asset('images/img_etudiants.jpg') }}');
        background-size: cover;
        background-repeat: no-repeat;
    }

    .h-96 {
        height: 30rem
            /* 384px */
        ;
    }

    .dropdown {
        position: relative;
        display: inline-block;
    }

    @keyframes slideInLeft {
        0% {
            transform: translateY(-5%);
        }

        100% {
            transform: translateX(0%);
        }
    }

    @keyframes slideInTop {
        0% {
            transform: translateY(-60%);
        }

        100% {
            transform: translateX(0%);
        }
    }

    @keyframes reslideInTop {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateY(-60%);
        }
    }

    .animationRecherche {
        animation-duration: 0.5s;
        animation-timing-function: ease-in-out;
        animation-delay: 0s;
        animation-iteration-count: 0.5s;
        animation-name: slideInTop;
    }

    .animationRechercheFermer {
        animation-duration: 0.5s;
        animation-timing-function: ease-in-out;
        animation-delay: 0s;
        animation-iteration-count: 0.5s;
        animation-name: reslideInTop;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        min-width: 300px;
        z-index: 9999;
        animation-duration: 0.5s;
        animation-timing-function: ease-in-out;
        animation-delay: 0s;
        animation-iteration-count: 1;
        animation-name: slideInLeft;
    }

    @media (max-width:768px) {
        .dropdown-content {
            display: none;
            position: relative;
        }
    }

    .dropdown-content a {
        color: #fff;
        padding: 10px 15px;
        text-decoration: none;
        display: block;
    }

    .dropdown-content a:hover {
        /* background-color: red; */
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

    /* .nav {
    width: 100%;
      max-width: 1536px;
      margin: auto;
} */
    /* .dropdown:hover .dropbtn {background-color: #3e8e41;} */
</style>
{{-- <script>
        let main = document.getElementsByClassName('dropdown-content')[0];
        main.addEventListener("mouseover", () => {
            document.getElementsByClassName('try')[0].style.backgroundColor = "green"
        })
        main.addEventListener("mouseout", () => {
            document.getElementsByClassName('try')[0].style.backgroundColor = "white"
        })
    </script> --}}
