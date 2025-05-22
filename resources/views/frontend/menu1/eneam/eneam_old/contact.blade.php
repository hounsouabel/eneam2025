@extends('frontend.front-layout')
@extends('frontend.components.top-page')
{{-- titre de la page dans le lien --}}
@section('top-title')
    contacts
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
            background-image: url(' {{ asset('images/img_eneam.jpg') }} ');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }
    </style>
@endsection

{{-- titre de la page dans le lien --}}
@section('title')
    contacts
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
            {{-- formulaire & addresse --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 w-full gap-10 md:gap-20 items-center">
                <div class="">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-10 md:gap-8 text-gray-700">
                        <div class="flex flex-col items-center  py-8 shadow-md rounded-md zoom cursor-pointer bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-geo-alt fill-blue-500 h-16 w-auto my-5"
                                viewBox="0 0 16 16">
                                <path
                                    d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z" />
                                <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                            </svg>
                            <h2 class="font-bold">
                                @if (App::getLocale() == 'fr')
                                    Adresse
                                @else
                                    Address
                                @endif
                            </h2>
                            <div class="text-xs text-center">
                                <p>Gbegamey</p>
                                <p>Cotonou, Benin</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center  py-8 shadow-md rounded-md zoom cursor-pointer bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-telephone fill-blue-500 h-16 w-auto my-5"
                                viewBox="0 0 16 16">
                                <path
                                    d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                            </svg>
                            <h2 class="font-bold">
                                @if (App::getLocale() == 'fr')
                                    contacte-nous
                                @else
                                    contacts -us
                                @endif

                            </h2>
                            <div class="text-xs text-center">
                                <p>(+229) 21 30 41 68</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center  py-8 shadow-md rounded-md zoom cursor-pointer bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-envelope fill-blue-500 h-16 w-auto my-5"
                                viewBox="0 0 16 16">
                                <path
                                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z" />
                            </svg>
                            <h2 class="font-bold">
                                @if (App::getLocale() == 'fr')
                                    Envoyer un mail
                                @else
                                    Send an mail
                                @endif
                            </h2>
                            <div class="text-xs">
                                <p><a href="mailto:eneam.uac@eneam.uac.bj">eneam.uac@eneam.uac.bj</a> </p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center  py-8 shadow-md rounded-md zoom cursor-pointer bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-clock fill-blue-500 h-16 my-5 w-auto"
                                viewBox="0 0 16 16">
                                <path
                                    d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z" />
                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z" />
                            </svg>
                            <h2 class="font-bold">
                                @if (App::getLocale() == 'fr')
                                    Heures d'ouvertures
                                @else
                                    Opening hours
                                @endif

                            </h2>
                            <div class="text-xs text-center">
                                <p>
                                    @if (App::getLocale() == 'fr')
                                        Lundi au Vendredi
                                    @else
                                        Monday to Friday
                                    @endif
                                </p>
                                <p>8h-12h</p>
                                <p>15h-16h30</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="">
                    <form action="" method="post" class="space-y-10 font-Poppins">
                        @csrf
                        @error('general')
                            <div class="p-4 my-4 text-md text-red-700 bg-red-200 rounded-lg dark:bg-green-200 dark:text-green-800 text-center"
                                role="alert">
                                <span class="font-medium">
                                    {{ $message }}
                                </span>
                            </div>
                        @enderror
                        @if (session()->has('error'))
                            <div class="p-4 my-4 text-md text-red-700 bg-red-200 rounded-lg dark:bg-green-200 dark:text-green-800 text-center"
                                role="alert">
                                <span class="font-medium">
                                    {{ session()->get('error') }}
                                </span>
                            </div>
                        @endif
                        @if (session()->has('success'))
                            <div class="p-4 my-4 text-md text-green-700 bg-green-200 rounded-lg dark:bg-green-200 dark:text-green-800 text-center"
                                role="alert">
                                <span class="font-medium">
                                    {{ session()->get('success') }}
                                </span>
                            </div>
                        @endif
                        <div class="relative z-0 w-full mb-6 group">
                            <input type="text" name="nom"
                                class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-blue-500 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                                placeholder=" ">
                            <label for="floating_name"
                                class="peer-focus:font-medium absolute text-sm text-blue-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6"
                                value="{{ old('nom') }}">
                                @if (App::getLocale() == 'fr')
                                    Nom
                                @else
                                    Name
                                @endif

                            </label>
                            @error('nom')
                                <div class="text-red-500 my-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="relative z-0 w-full mb-6 group">
                            <input type="text" name="prenom"
                                class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-blue-500 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                                placeholder=" ">
                            <label for="floating_name"
                                class="peer-focus:font-medium absolute text-sm text-blue-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                                @if (App::getLocale() == 'fr')
                                    Prénom
                                @else
                                    First Name
                                @endif

                            </label>
                            @error('prenom')
                                <div class="text-red-500 my-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="relative z-0 w-full mb-6 group">
                            <input type="email" name="email"
                                class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-blue-500 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                                placeholder=" ">
                            <label for="floating_name"
                                class="peer-focus:font-medium absolute text-sm text-blue-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email</label>
                            @error('email')
                                <div class="text-red-500 my-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="relative z-0 w-full mb-6 group">
                            <textarea type="text" name="message"
                                class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-blue-500 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                                placeholder=" " rows="5"></textarea>
                            <label for="floating_name"
                                class="peer-focus:font-medium absolute text-sm text-blue-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                                @if (App::getLocale() == 'fr')
                                    Message
                                @else
                                    Message
                                @endif

                            </label>
                            @error('message')
                                <div class="text-red-500 my-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" value="Envoyer"
                            class="px-3 py-2 bg-bleu text-white rounded-sm font-bold hover:bg-blue-600 cursor-pointer">
                            @if (App::getLocale() == 'fr')
                                Envoyer
                            @else
                                Send
                            @endif

                        </button>
                    </form>
                </div>
            </div>

            {{-- localisation map --}}
            <div class="my-10">
                <iframe
                    src=" https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.229754334677!2d2.4063428147698622!3d6.3643046953946385!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x102355b22d4a54eb%3A0x78acee32e604e2d3!2sEcole%20Nationale%20d&#39;Economie%20Appliqu%C3%A9e%20et%20de%20Management%20(ENEAM)!5e0!3m2!1sfr!2sbj!4v1664194262857!5m2!1sfr!2sbj "
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="flex font-Poppins my-5">
                <a href=" {{ route('welcome') }} "
                    class="bg-bleu text-white text-center rounded-sm px-4 py-3 transition duration-500 ease select-none hover:bg-blue-600 focus:outline-none focus:shadow-outline">
                    Retour </a>
            </div>
        </div>
    </div>
@endsection

{{-- styles --}}
@section('scripts')
@endsection
