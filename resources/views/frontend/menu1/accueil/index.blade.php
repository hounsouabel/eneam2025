@extends('frontend.front-layout')

{{-- titre de la page --}}
@section('title')
Accueil
@endsection

{{-- liens --}}
@section('links')
{{-- owl carousel styles --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
@endsection

{{-- styles --}}
@section('styles')
<style>
    /* Variables CSS pour une meilleure cohérence */
    :root {
        --primary-color: #FFFFFF;
        --secondary-color: #1E40AF;
        --accent-color: #06B6D4;
        --text-primary: #ffffff;
        --overlay-dark: rgba(0, 0, 0, 0.1);
        --overlay-gradient: linear-gradient(135deg, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 100%);
        --shadow-soft: 0 20px 20px rgba(0, 0, 0, 0.1);
        --border-radius: 12px;
        --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Carousel principal */
    .hero-carousel {
        position: relative;
        overflow: hidden;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-soft);
    }

    .slide {
        position: relative;
        overflow: hidden;
    }

    .slide::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.1) 100%);;
        z-index: 20;
        transition: var(--transition);
    }

    .slide:hover::before {
        background: linear-gradient(135deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.1) 100%);
    }

    .slide-image {
        width: 100%;
        height: 80vh;
        object-fit: cover;
        object-position: center;
        transition: transform 8s ease-in-out;
    }

    .slide:hover .slide-image {
        transform: scale(1.05);
    }

    /* Contenu du slide */
    .slide-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 30;
        padding: 2rem;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.6) 50%, transparent 100%);
        transform: translateY(20px);
        opacity: 0;
        animation: slideUp 0.8s ease-out 0.5s forwards;
    }

    @keyframes slideUp {
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .slide-title {
        font-size: clamp(1.5rem, 4vw, 2.5rem);
        font-weight: 700;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 1rem;
        line-height: 1.2;
        
        background: linear-gradient(135deg, #f0f0f0 100%, #ffffff 0%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .slide-subtitle {
        font-size: clamp(0.9rem, 2vw, 1.1rem);
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 1.5rem;
        line-height: 1.5;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
    }

    .slide-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, var(--primary-color) 0%, #e6c200 100%);
        color: #1f2937;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(250, 208, 31, 0.4);
        position: relative;
        overflow: hidden;
    }

    .slide-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s ease;
    }

    .slide-btn:hover::before {
        left: 100%;
    }

    .slide-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(250, 208, 31, 0.6);
        background: linear-gradient(135deg, #e6c200 0%, var(--primary-color) 100%);
    }

    /* Navigation */
    .owl-nav button {
        border: none !important;
        outline: none !important;
        background: rgba(255, 255, 255, 0.1) !important;
        border-radius: 50% !important;
        width: 60px !important;
        height: 60px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        backdrop-filter: blur(10px) !important;
        transition: var(--transition) !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3) !important;
    }

    .owl-prev,
    .owl-next {
        position: absolute !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: var(--text-primary) !important;
        font-size: 24px !important;
        font-weight: bold !important;
        z-index: 40 !important;
    }

    .owl-prev {
        left: 2% !important;
    }

    .owl-next {
        right: 2% !important;
    }

    .owl-nav button:hover {
        background: rgba(250, 208, 31, 0.2) !important;
        transform: translateY(-50%) scale(1.1) !important;
    }

    /* Pagination dots */
    .owl-dots {
        position: absolute !important;
        bottom: 2rem !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        display: flex !important;
        gap: 0.5rem !important;
        z-index: 40 !important;
    }

    .owl-dots button {
        border: none !important;
        outline: none !important;
        background: transparent !important;
        padding: 0 !important;
    }

    .owl-dots span {
        width: 40px !important;
        height: 4px !important;
        border-radius: 2px !important;
        background: rgba(255, 255, 255, 0.4) !important;
        display: block !important;
        transition: var(--transition) !important;
        cursor: pointer !important;
    }

    .owl-dots .active span {
        background: var(--primary-color) !important;
        box-shadow: 0 2px 8px rgba(250, 208, 31, 0.6) !important;
    }

    .owl-dots button:hover span {
        background: rgba(255, 255, 255, 0.7) !important;
    }

    /* Responsive design */
    @media (min-width: 1024px) {
        .slide-image {
            height: 95vh;
        }
        
        .slide-content {
            padding: 3rem;
            max-width: 60%;
        }
    }

    @media (max-width: 768px) {
        .slide-content {
            padding: 1.5rem;
        }
        
        .owl-prev,
        .owl-next {
            display: none !important;
        }
        
        .owl-dots {
            bottom: 1rem !important;
        }
        
        .owl-dots span {
            width: 25px !important;
            height: 3px !important;
        }
    }

    /* Animations d'entrée */
    .animate-fade-in {
        opacity: 0;
        animation: fadeIn 0.8s ease-out forwards;
    }

    .animate-slide-up {
        transform: translateY(30px);
        opacity: 0;
        animation: slideUpFade 0.8s ease-out 0.3s forwards;
    }

    .animate-slide-left {
        transform: translateX(-30px);
        opacity: 0;
        animation: slideLeftFade 0.8s ease-out 0.6s forwards;
    }

    @keyframes fadeIn {
        to { opacity: 1; }
    }

    @keyframes slideUpFade {
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes slideLeftFade {
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Effet de parallaxe subtil */
    .parallax-bg {
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }

    /* Amélioration de l'accessibilité */
    .slide-btn:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Indicateur de progression */
    .progress-bar {
        position: absolute;
        top: 0;
        left: 0;
        height: 3px;
        background: var(--primary-color);
        z-index: 50;
        transform-origin: left;
        animation: progressBar 6s linear infinite;
    }

    @keyframes progressBar {
        0% { transform: scaleX(0); }
        100% { transform: scaleX(1); }
    }
</style>
@endsection

{{-- contenu de la page --}}
@section('content')
<div class="space-y-16">
    <div class="hero-carousel owl-carousel owl-theme relative mb-8">
        <!-- Slide 1 - Admission -->
        <div class="slide">
            <div class="progress-bar"></div>
            <img src="{{ asset('images/img_bolore.jpg') }}" 
                 class="slide-image" 
                 alt="École Nationale d'Économie Appliquée et de Management">
            
            <div class="slide-content">
                <h2 class="slide-title animate-slide-up">
                    École Nationale d'Économie Appliquée et de Management
                </h2>
                <p class="slide-subtitle animate-slide-up">
                    Vous êtes à la recherche des informations sur votre admission à l'ENEAM ? 
                    Découvrez toutes les modalités d'inscription et les critères d'admission.
                </p>
                <a href="{{ route('admission') }}" class="slide-btn animate-slide-left">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    Tout savoir sur l'admission
                </a>
            </div>
        </div>

        <!-- Slide 2 - Départements -->
        <div class="slide">
            <div class="progress-bar"></div>
            <img src="{{ asset('images/img_etudiants.jpg') }}" 
                 class="slide-image" 
                 alt="Étudiants ENEAM">
            
            <div class="slide-content">
                <h2 class="slide-title animate-fade-in">
                    Nos Départements de Formation
                </h2>
                <p class="slide-subtitle animate-slide-up">
                    ENEAM, la meilleure école de gestion au Bénin. Découvrez nos différents départements 
                    de formation avec leurs filières respectives et trouvez votre voie.
                </p>
                <a href="{{ route('departement') }}" class="slide-btn animate-slide-left">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Découvrir nos départements
                </a>
            </div>
        </div>

        <!-- Slide 3 - Distinctions -->
        <div class="slide">
            <div class="progress-bar"></div>
            <img src="{{ asset('images/img_etu1.jpg') }}" 
                 class="slide-image" 
                 alt="Excellence ENEAM">
            
            <div class="slide-content">
                <h2 class="slide-title animate-fade-in">
                    ENEAM, Un Centre d'Excellence
                </h2>
                <p class="slide-subtitle animate-slide-up">
                    Leader dans le domaine de la gestion et du management au Bénin et sur le plan 
                    international depuis plusieurs années. Découvrez nos distinctions.
                </p>
                <a href="{{ route('distinction') }}" class="slide-btn animate-slide-left">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    Nos distinctions
                </a>
            </div>
        </div>

        <!-- Slide 4 - Témoignages -->
        <div class="slide">
            <div class="progress-bar"></div>
            <img src="{{ asset('images/img_bolore.jpg') }}" 
                 class="slide-image" 
                 alt="Témoignages anciens étudiants">
            
            <div class="slide-content">
                <h2 class="slide-title animate-fade-in">
                    Témoignages de nos Anciens
                </h2>
                <p class="slide-subtitle animate-slide-up">
                    Découvrez ce que disent les anciens étudiants au sujet de la formation 
                    dans notre prestigieuse école et leurs parcours professionnels.
                </p>
                <a href="{{ route('temoignage') }}" class="slide-btn animate-slide-left">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                    </svg>
                    Lire les témoignages
                </a>
            </div>
        </div>
    </div>
</div>
    {{-- Mot du directeur --}}
    <div class="px-5 md:px-10 lg:px-20">
        <div class="bg-sky-100 rounded-md">
            <div class="flex flex-col md:flex-row">
                <div class="relative">
                    <img src="{{ asset('images/img_directeur.png') }}" alt=""
                         class="  w-96 h-96 object-cover object-center">
                </div>
                <div class="md:flex md:flex-col md:justify-end p-2 md:w-2/3 md:m-10 relative">
                    <div>
                        <p class="font-bold text-xl md:text-4xl text-green-800 mb-4">Mot du Directeur</p>
                    </div>
                    <div>
                        <p class="text-justify mb-4">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi eligendi repudiandae quo, quod
                            error, consectetur assumenda non nihil veniam ad magnam dignissimos eos minus sunt sit id,
                            tempore illum quisquam.
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi eligendi repudiandae quo, quod
                            error, consectetur assumenda non nihil veniam ad magnam dignissimos eos minus sunt sit id,
                            tempore illum quisquam.
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi eligendi repudiandae quo, quod
                            error, consectetur assumenda non nihil veniam ad magnam dignissimos eos minus sunt sit id,
                            tempore illum quisquam.
                        </p>
                    </div>
                    <div>
                        <p class="font-bold text-lg md:text-2xl text-bleu">Professeur Albert HONLONKOU</p>
                        <p class="font-medium italic text-base text-bleu">Agrégé des facultés des sciences économiques</p>
                        <p class="font-medium italic text-base text-bleu">(Maître de conférence)</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Naviguation rapide --}}
    <div class="px-5 md:px-10 lg:px-20 my-10">
        <div class="bg-gray-200 p-5 md:p-10">
            <div class="flex items-center">
                {{-- <div class="w-2 h-16 mx-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div> --}}
                <h3 class=" text-lg md:text-3xl font-bold text-bleu"> Liens rapides</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 my-10" data-aos="fade-right" data-aos-duration="3000">
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('actualite') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Actualités </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('communiques') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Communiqués </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('etudiants.memoires.index') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Dépôt de mémoire licence & master </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('service') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Les services </h3>
                    </a>
                </div>

                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('acte-academique') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Retraits d'actes academiques </h3>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('departement') }}" class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                             class="bi bi-link-45deg h-16 w-16 fill-bleu_jaune" viewBox="0 0 16 16">
                            <path
                                  d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                            <path
                                  d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                        </svg>
                        <h3 class="ml-2"> Les départements de formations </h3>
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Actualité à ENEAM --}}
    <div>
        <div class="my-5 px-5 md:px-10 lg:px-20 flex justify-between items-center mb-8">
            <div class="flex items-center">
                <div class="w-2 h-16 mr-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div>
                <h3 class="text-lg md:text-3xl font-bold text-bleu "> Actualités </h3>
            </div>
            <div>
                <a href="{{ route('lire-article', 1) }}" class=" inline-block px-6 py-2.5 bg-bleu_eneam text-white font-bold shadow-md hover:bg-bleu_eneam/80 hover:shadow-lg transition duration-150 ease-in-out">
                   Voir plus
                </a>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8 px-5 md:px-10 lg:px-20 mb-10">
            <div class="flex justify-center">
                <div class="rounded-lg shadow-lg hover:shadow-xl bg-white max-w-sm">
                    <a href="#!">
                        <img class="rounded-t-lg object-cover object-center"
                             src=" {{ asset('images/img_bolore2.jpg') }} " alt="" />
                    </a>
                    <div class="p-2">
                        <h5 class="text-gray-900 text-xl font-semibold mb-2">Partenariat Eneam-Bolore</h5>
                        <p class="text-gray-700 text-base mb-4">
                            Some quick example text to build on the card title and make up the bulk of the card's
                            content.
                        </p>
                        <a href="{{ route('lire-article', 1) }}"
                           class=" inline-block px-6 py-2.5 bg-blue-600 text-white font-medium text-xs leading-tight  rounded shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">Lire
                            l'article</a>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="rounded-lg shadow-lg bg-white max-w-sm">
                    <a href="#!">
                        <img class="rounded-t-lg object-cover object-center"
                             src=" {{ asset('images/img_etu1.jpg') }} " alt="" />
                    </a>
                    <div class="p-2">
                        <h5 class="text-gray-900 text-xl font-medium mb-2">Partenariat Eneam-Bolore</h5>
                        <p class="text-gray-700 text-base mb-4">
                            Some quick example text to build on the card title and make up the bulk of the card's
                            content.
                        </p>
                        <a href="{{ route('actualite', 1) }}"
                           class=" inline-block px-6 py-2.5 bg-blue-600 text-white font-medium text-xs leading-tight  rounded shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">Lire
                            l'article</a>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="rounded-lg shadow-lg bg-white max-w-sm">
                    <a href="#!">
                        <img class="rounded-t-lg object-cover object-center"
                             src=" {{ asset('images/img_bolore.jpg') }} " alt="" />
                    </a>
                    <div class="p-2">
                        <h5 class="text-gray-900 text-xl font-medium mb-2">Partenariat Eneam-Bolore</h5>
                        <p class="text-gray-700 text-base mb-4">
                            Some quick example text to build on the card title and make up the bulk of the card's
                            content.
                        </p>
                        <a href="{{ route('lire-article', 1) }}"
                           class=" inline-block px-6 py-2.5 bg-blue-600 text-white font-medium text-xs leading-tight  rounded shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">Lire
                            l'article</a>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="flex justify-center md:justify-end md:px-10 lg:px-20 mb-10">
            <a href=""
               class="inline-block px-6 py-4 bg-blue-600 text-white font-medium text-xs leading-tight uppercase shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">
                Consulter toutes les actualités
            </a>
        </div> --}}
    </div>

    {{-- Service d'inscription --}}
    <div class="px-5 md:px-10 lg:px-20">
        <div
             class="mb-10 flex flex-col md:flex-row md:items-center bg-slate-500   md:py-10 lg:py-0 space-y-16 md:space-y-0 mx">
            <div
                 class="w-full  md:w-1/2 md:mx-auto flex flex-col space-y-8 px-5 md:px-10 lg:px-20 text-white font-bold">
                <h2 class="lg:text-3xl pt-8 md:py-0">Service d'inscriptions</h2>
                <p class="border border-bleu_jaune p-3">
                    Admission à ENEAM en cycle de Licence et Master au titre de l'année de 2022-2023
                </p>
                <p class="font-normal">
                    Nous ne nous contentons pas de donner aux étudiants une éducation et des expériences qui les
                    préparent à
                    réussir dans une carrière. Nous les aidons à réussir dans leur carrière et à découvrir un domaine
                    qui les
                    passionne et à oser le diriger.
                </p>
                <a href="{{ route('admission') }}"
                   class=" lg:w-2/3 inline-block px-6 py-4 bg-green-500 text-white font-bold tracking-widest text-xs leading-tight uppercase  hover:bg-green-600 hover:shadow-lg focus:bg-green-600 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-green-700 active:shadow-lg transition duration-150 ease-in-out">Preparer
                    mon admission</a>
            </div>
            <div class="w-full  md:w-1/2 ">
                <img src=" {{ asset('images/img_etudiants.jpg') }} " alt="">
            </div>
        </div>
    </div>

    {{-- Apropos --}}
    {{-- <div class="px-5 md:px-10 lg:px-20">
        <div
             class="mb-10 flex flex-col md:flex-row md:items-center bg-slate-800 md:py-10 lg:py-0 space-y-16 md:space-y-0 ">

            <div class="w-full  md:w-1/2 order-2 md:order-1 pt-10 md:pt-0">
                <img src=" {{ asset('images/img_eneam.jpg') }} " alt="">
            </div>
            <div
                 class="w-full  md:w-1/2 md:mx-auto mb-10 md:mb-0 flex flex-col space-y-8 px-5 md:px-10 lg:px-20 text-white font-bold order-1 md:order-2">
                <h2 class="lg:text-3xl">A propos de l'ENEAM </h2>
                <p class="font-medium text-justify">
                    L'École nationale d'économie appliquée et de management de Cotonou une école qui est chargée de la
                    formation
                    professionnelle de ses étudiants dans les domaines de l’économie appliquée et du management des
                    organisations.
                </p>
                <a href="{{ route('historique') }}"
                   class=" lg:w-1/3 text-center inline-block px-6 py-4 bg-green-500 text-white font-bold tracking-widest text-xs leading-tight uppercase  hover:bg-green-600 hover:shadow-lg focus:bg-green-600 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-green-700 active:shadow-lg transition duration-150 ease-in-out">Lire
                    plus</a>
            </div>

        </div>
    </div> --}}

    <div class="px-5 md:px-10 lg:px-20 my-10">
        <div class="">
            <div class="flex items-center mb-4">
                <div class="w-2 h-16 mr-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div>
                <h3 class=" text-lg md:text-3xl font-bold text-bleu"> L' ENEAM </h3>
            </div>
            <p class="font-medium text-justify my-5">
                L'École nationale d'économie appliquée et de management de Cotonou une école qui est chargée de la
                formation
                professionnelle de ses étudiants dans les domaines de l’économie appliquée et du management des
                organisations.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 my-5" data-aos="fade-right" data-aos-duration="3000">
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('actualite') }}" class="flex items-center">
                        <h3 class="ml-2 uppercase"> Bourses d'études </h3>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-arrow-right h-5 w-5 mx-2" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                          </svg>
                    </a>
                </div>
                <div class="p-5 rounded-lg bg-bleu text-white hover:font-bold">
                    <a href="{{ route('actualite') }}" class="flex items-center">
                        <h3 class="ml-2 uppercase"> Pédagogie d'enseignement </h3>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-arrow-right h-5 w-5 mx-2" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                          </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Oppportunuté --}}
    {{-- <div class="px-5 md:px-10 lg:px-20">
        <div class="my-5 ">
            <h3 class="text-lg md:text-3xl font-bold  text-bleu"> Bon à savoir </h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu_jaune" data-aos="fade-down" data-aos-duration="3000"> </div>
        </div>
        <div class="mb-10 text-white grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 text-center">
            <div class="flex flex-col space-y-2 bg-bleu py-10 md:py-16 px-5 justify-center items-center">
                <h2 class="font-bold text-lg">LMD</h2>
                <p>
                    Licence - Master - Doctorat
                </p>
                <p>
                    <a href="{{ route('lmd') }}" class="underline font-bold">Tous savoir </a> sur ce système
                </p>
            </div>
            <div class="flex flex-col space-y-2 bg-green-500 py-10 md:py-16 px-5 justify-center items-center">
                <h2 class="font-bold text-lg">Diplômés et professionnels</h2>
                <p>
                    <a href="{{ route('lmd') }}" class="underline font-bold">Tous savoir </a> sur le processus de
                    certification
                </p>
            </div>
            <div class="flex flex-col space-y-2 bg-bleu py-10 md:py-16 px-5 justify-center items-center">
                <h2 class="font-bold text-lg">Bourses d'études</h2>
                <p>
                    <a href="{{ route('bourse') }}" class="underline font-bold">Tous savoir </a> sur le processus
                    d'obtention.
                </p>
            </div>
        </div>
    </div> --}}


    {{-- Statistique --}}
    <div class="mb-10 px-5 md:px-10 lg:px-20">
        <div class="flex items-center mb-4">
            <div class="w-2 h-16 mr-2 bg-bleu_jaune " data-aos="fade-right" data-aos-duration="3000"> </div>
            <h3 class=" text-lg md:text-3xl font-bold text-bleu"> Statistiques  </h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-10">
            {{-- <div id="shiva" class="bg-bleu text-white p-5 py-10 shadow-2xl rounded-lg">

                <div class="flex items-center">

                    <span class="count font-bold text-xl text-white">1000</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Etudiants</h2>
            </div> --}}
            <div id="shiva" class="bg-bleu text-white p-5 py-10 shadow-2xl rounded-lg hidden">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-people h-10 w-10" viewBox="0 0 16 16">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
                    </svg>
                </div>
                <div class="flex items-center">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Etudiant</h2>
            </div>

            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-people h-10 w-10" viewBox="0 0 16 16">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
                    </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Etudiants</h2>
            </div>
            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-file-earmark-check h-10 w-10" viewBox="0 0 16 16">
                        <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"/>
                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                      </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Filières</h2>
            </div>
            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-person-square h-10 w-10" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1v-1c0-1-1-4-6-4s-6 3-6 4v1a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12z"/>
                      </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Enseignants</h2>
            </div>
            <div id="shiva" class="bg-bleu text-white p-5 py-5 shadow-2xl rounded-lg ">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-mortarboard-fill h-10 w-10" viewBox="0 0 16 16">
                        <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917l-7.5-3.5Z"/>
                        <path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466 4.176 9.032Z"/>
                      </svg>
                </div>
                <div class="flex items-center my-2">
                    <span class="count font-bold text-xl text-white">20</span>
                    <span class="font-bold text-xl">+</span>
                </div>
                <h2 class="text-xl ">Formations</h2>
            </div>
        </div>
    </div>

    {{-- Pourquoi nous choisir --}}
    {{-- <div class="px-5 md:px-10 lg:px-20">
        <div class="my-5 ">
            <h3 class="text-lg md:text-3xl font-bold  text-bleu"> Pourquoi sommes-nous les premiers ?</h3>
            <div class="w-20 h-2 md:h-4  my-2 bg-bleu_jaune" data-aos="fade-down" data-aos-duration="3000"> </div>
        </div>
        <div
             class="mb-10 bg-blue-500 text-white px-5 md:px-10 lg:px-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 text-left gap-10 py-10 md:py-16">
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        01
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Licence et master</h2>
                <p>
                    Des diplômes d'Etat reconnus partout dans le monde avec garantie de trouver un emploi.
                </p>
            </div>
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        02
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Service d'éducation</h2>
                <p>
                    Des enseignants qualifiés et tout le matériel mis à disposition pour un suivi académique inégalable.
                </p>
            </div>
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        03
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Cours d'Anglais</h2>
                <p>
                    En partenariat avec le <span class="font-bold italic">CEBELAE</span>, l'ENEAM offre une ouverture
                    au
                    monde à ses étudiants.
                </p>
            </div>
            <div class="flex flex-col space-y-5">
                <div class="rounded-full h-16 w-16 p-5 ring-4 ring-bleu_jaune flex justify-center items-center"
                     data-aos="fade-left" data-aos-duration="3000">
                    <h1 class="font-bold text-2xl">
                        04
                    </h1>
                </div>
                <h2 class="font-bold text-lg">Vie Universitaire</h2>
                <p>
                    L'école prône le respect et l'égalité entre les étudiants pour garantir un environnement de travail
                    sain.
                </p>
            </div>
        </div>
    </div> --}}

    {{-- Inclusion de la vue des partenaires --}}
    @include('frontend.components.partenaire')
</div>
@endsection

{{-- styles --}}
@section('scripts')
<!-- Owl Carousel js-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Custom owl Javascript -->
<script>
    $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                items: 1,
                loop: true,
                nav: false,
                animateOut: 'fadeOut',
                dots: true,
                autoplay: true,
                fluidSpeed: true,
                autoplaySpeed: 2000,
                smartSpeed: 2000,
                autoplayTimeout: 9000,
                autoplayHoverPause: false,
            });
        });
</script>

<script>
// Initialisation du carousel avec des options améliorées
$(document).ready(function() {
    $('.hero-carousel').owlCarousel({
        loop: true,
        margin: 0,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 6000,
        autoplayHoverPause: true,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        smartSpeed: 1000,
        responsive: {
            0: {
                items: 1,
                nav: false
            },
            768: {
                items: 1,
                nav: true
            }
        }
    });
    
    // Ajouter des effets de parallaxe subtils
    $(window).scroll(function() {
        var scrollTop = $(window).scrollTop();
        $('.slide-image').css('transform', 'translateY(' + scrollTop * 0.5 + 'px)');
    });
});
</script>


{{-- Script pour animer les statistique --}}
<script>
    $('.count').each(function() {
            $(this).prop('Counter', 0).animate({
                Counter: $(this).text()
            }, {
                duration: 4000,
                easing: 'swing',
                step: function(now) {
                    $(this).text(Math.ceil(now));
                }
            });
        });
</script>
@endsection
