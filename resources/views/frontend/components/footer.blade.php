    {{-- <div class="bg-bleugouv py-10 grid grid-cols-1 md:grid-cols-2 md:gap-5 items-center px-10 sm:px-16 lg:px-24">
        <div class="flex justify-center md:justify-start" data-aos="fade-left"   data-aos-duration="3000">
            <img src=" {{ asset('images/logo_cbrsi.png') }} " alt="" class="bg-white md:object-cover md:h-64 object-center">
        </div>
        <div class="">
            <h2 class="uppercase text-base md:text-3xl font-bold font-Montserrat text-white flex items-center"><span>newsletter</span> <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-envelope-plus mx-10" viewBox="0 0 16 16">
                <path d="M2 2a2 2 0 0 0-2 2v8.01A2 2 0 0 0 2 14h5.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-.966-.741l5.64-3.471L8 9.583l7-4.2V8.5a.5.5 0 0 0 1 0V4a2 2 0 0 0-2-2H2Zm3.708 6.208L1 11.105V5.383l4.708 2.825ZM1 4.217V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v.217l-7 4.2-7-4.2Z"/>
                <path d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Zm-3.5-2a.5.5 0 0 0-.5.5v1h-1a.5.5 0 0 0 0 1h1v1a.5.5 0 0 0 1 0v-1h1a.5.5 0 0 0 0-1h-1v-1a.5.5 0 0 0-.5-.5Z"/>
              </svg>
            </h2>
            <p class="font-Poppins text-white/95 my-3">{{ __('newslettertxt') }}</p>
            <div class="">

                <form action=" {{ route('cbrsi-newsletter') }} " method="post" class="flex flex-col md:flex-row">
                    @if (session()->has('success'))
                            <div class="p-4 my-10 text-md text-green-700 bg-green-200 rounded-lg dark:bg-green-200 dark:text-green-800 text-center"
                                role="alert">
                                <span class="font-medium">
                                    {{ session()->get('success') }}
                                </span>
                            </div>
                        @endif
                    @csrf
                    <div class="relative md:w-2/3">
                        <input type="text" id="floating_outlined" class="block px-2.5 pb-2.5 pt-4 w-full text-sm text-white/95 bg-transparent border-2 border-white appearance-none dark:text-white dark:border-gray-600 dark:focus:border-white focus:outline-none focus:ring-0 focus:border-white peer" placeholder=" " />
                        <label for="floating_outlined" class="absolute text-base text-white/95 dark:text-gray-400 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-bleugouv px-5 peer-focus:px-2 peer-focus:text-white/95 peer-focus:dark:text-white/95 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 left-1">Email</label>
                    </div>
                    <button class="bg-white text-green_cbrs px-5 py-3 uppercase font-Poppins font-bold hover:font-Montserrat">{{ __('newsletterBtn') }}</button>
                </form>
            </div>
        </div>
    </div> --}}
<footer>
    <div class="px-5 md:px-10 lg:px-20 py-5  bg-gray-900 text-white">
        <div class="grid gap-8 pt-10 md:pt-24 grid-cols-1 md:grid-cols-2 lg:grid-cols-4 text-sm ">
            <div>
                <h2 class="mb-6 text-sm font-semibold uppercase"> ENEAM</h2>
                    <ul class="">
                    <li class="mb-4">
                        <a href=" {{ route('historique') }} " class="hover:underline">Historique</a>
                    </li>
                    <li class="mb-4">
                        <a href=" {{ route('mission') }} " class=" hover:underline">Mission</a>
                    </li>
                    <li class="mb-4">
                        <a href=" {{ route('administration') }} " class="hover:underline">Administration</a>
                    </li>
                    <li class="mb-4">
                        <a href=" {{ route('departement') }} " class="hover:underline">Les départements</a>
                    </li>
                    <li class="mb-4">
                        <a href=" {{ route('bibliothèque') }} " class="hover:underline">Bibliothèque</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-semibold uppercase">Liens rapides </h2>
                    <ul class="">
                    <li class="mb-4">
                        <a href=" " class="hover:underline">Cream</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class=" hover:underline">Publications</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class="hover:underline">Doctorants</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class="hover:underline">Frais de mémoires</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class="hover:underline">Dépôt de mémoires</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-semibold uppercase">Autres liens </h2>
                    <ul class="">
                    <li class="mb-4">
                        <a href=" " class="hover:underline">uac</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class=" hover:underline">Club des Alumni</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class="hover:underline">E-learning</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class="hover:underline">Nos partenaires</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class="hover:underline">Bue & Bcs</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-semibold uppercase"> CONTACTS </h2>
                    <ul class="">
                    <li class="mb-4">
                        03BP 1079 - Gbégamey
                    </li>
                    <li class="mb-4">
                        Cotonou - Bénin
                    </li>
                    <li class="mb-4">
                       Tél: +229-21-30-41-68
                    </li>
                    <li class="mb-4">
                        Email : <a href="mailto:eneam.uac@eneam.uac.bj">eneam.uac@eneam.uac.bj</a>
                    </li>
                    <li class="mb-4">
                        <a href=" " class="hover:underline">Localisation</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="flex flex-col justify-center items-center">
            <h2 class="my-10 font-bold">Suivez-nous sur les réseaux sociaux !</h2>
            <div class="flex mt-4 space-x-10 sm:justify-center md:mt-0">
                <a href="#" class="hover:text-white">
                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"></path></svg>
                </a>
                <a href="#" class="hover:text-white">
                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd"></path></svg>
                </a>
                <a href="#" class="hover:text-white">
                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                </a>
            </div>
        </div>
        <div class="bg-gray-900 text-center mt-4 ">
            <span class="text-sm  text-center">© 2022   | <a href="">ENEAM</a> | Tous droits réservés.</span>
        </div>
    </div>
</footer>
