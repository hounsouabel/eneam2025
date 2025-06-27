<!DOCTYPE html>
<!-- saved from url=(0046)https://www.globalinnovation.fund/our-approach -->
<html xmlns="http://www.w3.org/1999/xhtml" lang="en-US" data-cm-hook="1">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/">

    <meta content="Industrie Béninoises de Granite et Services (IBGS)" name="description"/>
    <meta content="IBGS" name="author"/>
    <!-- App favicon -->
    <link rel="icon" href="{{ asset('logo/logomini.png') }}">

    <link rel="mask-icon" href="https://www.globalinnovation.fund/assets/safari-pinned-tab.svg" color="#000000">
    <meta name="msapplication-TileColor" content="#000000">
    <meta name="theme-color" content="#000000">
    <meta name="msapplication-TileColor" content="#000000">
    <meta name="theme-color" content="#000000">

    <link href="{{ asset('assets/frontend/css2')}}" rel="stylesheet">
    <link href="{{ asset('assets/frontend/styles.css')}}" rel="stylesheet">

    <style>
        @font-face {
            font-family: Silka;
            src: url('assets/frontend/silka-regular-webfont.woff2') format('woff2');
            font-weight: normal;
            font-display: swap;
            font-style: normal;
        }

        @font-face {
            font-family: Silka;
            src: url('assets/frontend/silka-medium-webfont.woff2') format('woff2');
            font-weight: 500;
            font-display: swap;
            font-style: normal;
        }

        @font-face {
            font-family: Silka;
            src: url('assets/frontend/silka-semibold-webfont.woff2') format('woff2');
            font-weight: 600;
            font-display: swap;
            font-style: normal;
        }

        @font-face {
            font-family: Silka;
            src: url('assets/frontend/silka-bold-webfont.woff2') format('woff2');
            font-weight: 700;
            font-display: swap;
            font-style: normal;
        }
    </style>
    
    <title>IBGS | Accueil</title>
    <meta name="generator" content="SEOmatic">
    <meta name="description"
        content="Industrie Béninoise de Granite et Service">
    <meta name="referrer" content="no-referrer-when-downgrade">
    <meta name="robots" content="all">
    <meta content="fr_FR" property="og:locale">
    <meta content="Industrie Béninoise de Granite et Service" property="og:site_name">
    <meta content="website" property="og:type">
    <meta
        content="Gravier, Granite, Concassé"
        property="og:description">
    <style>
        /**
        * Simple fade transition,
        */
        .mfp-fade.mfp-bg {
            opacity: 0;
            -webkit-transition: all 0.15s ease-out;
            -moz-transition: all 0.15s ease-out;
            transition: all 0.15s ease-out;
        }

        .mfp-fade.mfp-bg.mfp-ready {
            opacity: 0.8;
        }

        .mfp-fade.mfp-bg.mfp-removing {
            opacity: 0;
        }

        .mfp-fade.mfp-wrap .mfp-content {
            opacity: 0;
            -webkit-transition: all 0.15s ease-out;
            -moz-transition: all 0.15s ease-out;
            transition: all 0.15s ease-out;
        }

        .mfp-fade.mfp-wrap.mfp-ready .mfp-content {
            opacity: 1;
        }

        .mfp-fade.mfp-wrap.mfp-removing .mfp-content {
            opacity: 0;
        }
    </style>
    <style type="text/css" id="CookieConsentStateDisplayStyles">
        .cookieconsent-optin,
        .cookieconsent-optin-preferences,
        .cookieconsent-optin-statistics,
        .cookieconsent-optin-marketing {
            display: block;
            display: initial;
        }

        .cookieconsent-optout-preferences,
        .cookieconsent-optout-statistics,
        .cookieconsent-optout-marketing,
        .cookieconsent-optout {
            display: none;
        }
    </style>
</head>


<body data-aos-easing="ease" data-aos-duration="500" data-aos-delay="0" cz-shortcut-listen="true">
    <nav class="navbar navbar-expand-lg position-absolute z-3 w-100 text-white  navbar-solid ">
        <div class="container">

            <a class="navbar-brand me-auto" href="{{ route('accueil') }}">
                <img src="{{ asset('logo/logo.png') }}" height="50px"
                    alt="Logo IBGS">
            </a>

            <div class="flex-grow-0 d-none d-lg-flex" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item top-level position-relative">
                        <a class="nav-link fw-md text-white pb-0 mb-2 px-0 mx-3" href="{{ route('accueil') }}">
                            Accueil
                        </a>
                    </li>
                    <li class="nav-item top-level position-relative">
                        <a class="nav-link fw-md text-white pb-0 mb-2 px-0 mx-3" href="">
                            Qui sommes-nous?
                        </a>
                    </li>
                    <li class="nav-item top-level position-relative">
                        <a class="nav-link fw-md text-white pb-0 mb-2 px-0 mx-3" href="">
                            Nos produits
                        </a>
                    </li>
                    <li class="nav-item top-level position-relative">
                        <a class="nav-link fw-md text-white pb-0 mb-2 px-0 mx-3" href="">
                            Actualités
                        </a>
                    </li>
                    <li class="nav-item top-level position-relative">
                        <a class="nav-link fw-md text-white pb-0 mb-2 px-0 mx-3" href="">
                            Ressourses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="p-2 text-white d-block" href="{{ route('login') }}">
                            <span class="material-symbols-outlined">
                                Person
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
            <a class="p-2 text-white d-block" href="{{ route('login') }}">
                <button class="btn d-flex d-lg-none text-white">
                    <span class="material-symbols-outlined">
                        Person
                    </span>
                </button>
            </a>
            <button class="btn d-flex d-lg-none text-white" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <span class="material-symbols-outlined">
                    menu
                </span>
            </button>
        </div>
    </nav>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasMenuLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item top-level position-relative">
                    <a class="nav-link text-md fw-md text-dark pb-0 mb-2 px-0 mx-3"
                        href="{{ route('accueil') }}">
                        Accueil
                    </a>
                </li>
                <li class="nav-item top-level position-relative">
                    <a class="nav-link text-md fw-md text-dark pb-0 mb-2 px-0 mx-3"
                        href="">
                        Qui sommes-nous?
                    </a>
                </li>
                <li class="nav-item top-level position-relative">
                    <a class="nav-link text-md fw-md text-dark pb-0 mb-2 px-0 mx-3"
                        href="">
                        Nos produits
                    </a>
                </li>
                <li class="nav-item top-level position-relative">
                    <a class="nav-link text-md fw-md text-dark pb-0 mb-2 px-0 mx-3"
                        href="Actualités">
                        Actualités
                    </a>
                </li>
                <li class="nav-item top-level position-relative">
                    <a class="nav-link text-md fw-md text-dark pb-0 mb-2 px-0 mx-3"
                        href="">
                        Ressourses
                    </a>
                </li>
            </ul>
        </div>

        <div class="offcanvas-footer text-center">
            <div>
                <img src="{{ asset('assets/images/frontend/logo1.png') }}" width="100"
                    alt="Plateforme d'administration numérique des services de l'ENEAM" class="offcanvas-logo mb-2">
            </div>
            <div>
                <span class="d-block small mb-3 opacity-50">© IBGS <script> document.write(new Date().getFullYear()) </script> - Tous droits réservés</span>
            </div>

        </div>
    </div>
    <main>
        <section>
            <div class="jumbotron jumbotron-fluid position-relative d-flex align-content-center flex-wrap"
                style="background-color: #e6392f;">
                <img src="{{ asset('assets/images/frontend/carriere2.jpeg') }}"
                    class="media position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-0"
                    alt="Rice stalks e1678146146241">
                <div class="container z-1 position-relative">
                    <div class="row">
                        <div class="col-12 col-lg-12">
                            <h1 class="display-4 title-xl text-white mb-0">
                                Industrie Béninoise de Granite et Service <em>IBGS</em>
                            </h1>
                        </div>
                    </div>
                </div>
                <div class="overlay"></div>
            </div>
        </section>
        <section>
            <div class="spacer position-relative overflow-hidden pb-0 ">
                <div class="container aos-init" data-aos="fade-up">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-12 col-lg-6 
                                    order-last
                ">

                            <h2 class="title-lg mb-0">
                                Notre entreprise
                            </h2>
                            <div class="py-3">
                                <h3 class="lh-base h3 fw-normal">
                                    Industrie Béninoise de Granite et Service (IBGS) est une entreprise spécialisée dans
                                    l’extraction, la transformation et la distribution de granite concassé de haute
                                    qualité. Basée au Bénin, notre société s’engage à fournir des agrégats répondant aux
                                    normes les plus strictes pour les secteurs de la construction, des travaux publics
                                    et des infrastructures routières.
                                </h3>
                            </div>
                        </div>
                        <div class="col-12 col-md-12 col-lg-6 position-relative ">
                            <div class="colour-block-image mb-4 mb-md-5 mb-lg-0 me-auto aos-init" data-aos="fade-up">
                                <img src="{{asset('assets/images/frontend/carriere.webp')}}"
                                    class="media object-fit-cover z-1">
                            </div>
                        </div>
                    </div>

                    <div class="row pb-0">
                        <div class="col-12 justify-content-center d-flex d-md-none">
                            <svg width="19" height="243" viewBox="0 0 19 243" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M18.1601 234L9.49989 242.66L0.839637 234L7.99989 226.84L7.9999 15.8596C4.29861 15.1575 1.4999 11.9056 1.4999 8C1.4999 3.58172 5.08162 -5.71681e-07 9.4999 -3.78552e-07C13.9182 -1.85423e-07 17.4999 3.58172 17.4999 8C17.4999 11.9056 14.7012 15.1575 10.9999 15.8596L10.9999 226.84L18.1601 234Z"
                                    fill="#E6392F"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="spacer">
                <div class="container aos-init aos-animate" data-aos="fade-up">
                    <div class="row gx-md-5 py-5 justify-content-between">
                        
                        <div class="col-12 col-md-5">
                            <h2 class="title-lg">
                                Nos produits ...
                            </h2>
                        </div>
                        <div>
                            <h3 class="lh-base h3 fw-normal">
                                Grâce à une expertise éprouvée et des équipements de pointe, nous proposons une large gamme de granulats adaptés à divers besoins :
                                <ul>
                                    <li>Granite concassé de différentes granulométries pour les chantiers de construction</li>
                                    <li>Gravillons et sable de concassage pour le béton et l’asphalte</li>
                                    <li>Roches brutes et blocs de granite pour les ouvrages spécifiques</li>
                                    <li>Transport et livraison sur site pour assurer une logistique efficace</li>
                                </ul>
                            </h3>
                        </div>
                        <div class="col-12 col-md-6">
                            <p></p>
                        </div>
                    </div>
                </div>

                <div class="container">
                    <div class="row justify-content-center py-5">
                        @foreach ($produits as $produit )
                            <div class="col-6 col-md-3 aos-init" data-aos="fade-up" data-aos-delay="300">
                                <a href="" title="{{ $produit->name }}">
                                    <div class="bauble position-relative text-center mx-auto mb-4">
                                        <h3
                                            class="title-sm position-absolute top-50 start-50 translate-middle z-2 text-white mb-0">
                                            <span>{{ $produit->name }}</span>
                                        </h3>
                                        <img src="{{ asset('assets/images/produits/')}}/{{ $produit->image }}"
                                            class="media position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-0">
                                        <div class="grow-circle position-absolute top-50 start-50 translate-middle"
                                            style="background-color:#f18c20">
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </section>


        <section>
            <div class="position-relative overflow-hidden pb-0 pb-5">
                <div class="container aos-init" data-aos="fade-up">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-12 col-lg-6 position-relative ">
                            <div class="colour-block-image mb-4 mb-md-5 mb-lg-0 me-auto aos-init" data-aos="fade-up">
                                <img src="{{asset('assets/images/frontend/environnement.jpeg')}}"
                                    class="media object-fit-cover z-1">
                            </div>
                        </div>
                        <div class="col-12 col-md-12 col-lg-6 
                                    order-last">
                            <h2 class="title-lg mb-0">
                                Engagement qualité et environnemental
                            </h2>
                            <div class="py-3">
                                <h3 class="lh-base h3 fw-normal">
                                    Chez IBGS, nous mettons un point d'honneur à garantir la qualité de
                                    nos produits tout en adoptant des pratiques respectueuses de l’environnement. Nous
                                    optimisons nos procédés d’extraction pour réduire notre empreinte écologique et
                                    assurons une gestion responsable des ressources naturelles.
                                </h3>
                            </div>
                        </div>
                        
                    </div>

                    <div class="row pb-0">
                        <div class="col-12 justify-content-center d-flex d-md-none">
                            <svg width="19" height="243" viewBox="0 0 19 243" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M18.1601 234L9.49989 242.66L0.839637 234L7.99989 226.84L7.9999 15.8596C4.29861 15.1575 1.4999 11.9056 1.4999 8C1.4999 3.58172 5.08162 -5.71681e-07 9.4999 -3.78552e-07C13.9182 -1.85423e-07 17.4999 3.58172 17.4999 8C17.4999 11.9056 14.7012 15.1575 10.9999 15.8596L10.9999 226.84L18.1601 234Z"
                                    fill="#E6392F"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer style="background-color: #12101b">
        <section class="spacer">
            <div class="container">
                <div class="row gx-md-5 justify-content-between text-white">
                    <div class="col-12 col-md-5">
                        <h2 class="title-sm">
                            Newsletter
                        </h2>
                    </div>
                    <div class="col-12 col-md-6">
                        <p></p>
                    </div>
                </div>

                <div>


                    <div class="row py-3">
                        <form class="js-cm-form row" id="subForm"
                            action="" method="post">
                            <div class="col-7 col-md-9">
                                <div class="form-floating">
                                    <input autocomplete="Email" aria-label="Email"
                                        class="js-cm-email-input qa-input-email form-control" id="fieldEmail"
                                        maxlength="200" name="cm-jikrhit-jikrhit" required="" type="email">
                                    <label for="floatingInput">Email address</label>
                                </div>
                            </div>
                            <div class="col-5 col-md-3">
                                <button type="submit" class="btn btn-lg h-100 btn-primary w-100">Souscrire</button>
                            </div>
                        </form>
                    </div>
                    <small class="text-white opacity-50 fw-md">
                        En entrant votre mail, vous acceptez notre politique de confidentialité
                    </small>
                </div>
            </div>
        </section>
        <section class="border-top border-dark spacer">
            <div class="container text-white">
                <div class="row gx-md-5 justify-content-between">
                    <div class="col-12 col-md-4">
                        <img src="{{ asset('assets/images/frontend/logo1.png') }}" width="160"
                            alt="Global Innovation Fund Logo" class="d-block">
                        <span class="fw-md d-block my-4 small">© IBGS <script> document.write(new Date().getFullYear()) </script> - Tous droits réservés.</span>
                        <p class="opacity-75 small">
                            
                        </p>
                    </div>
                    <div class="col-12 col-md-5">
                        <ul class="list-unstyled" style="columns: 2;-webkit-columns: 2;-moz-columns: 2;">
                            <li>
                                <a href="https://iatiregistry.org/user/global-innovation-fund"
                                    class="text-white opacity-75 small text-decoration-none">
                                    IATI
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/resources"
                                    class="text-white opacity-75 small text-decoration-none">
                                    GIF Resources
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/cookies"
                                    class="text-white opacity-75 small text-decoration-none">
                                    Cookies
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/privacy-policy"
                                    class="text-white opacity-75 small text-decoration-none">
                                    Privacy Policy
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/assets/uploads/PDF-Documents/Governance-Documents/Investment-Privacy-Notice-reviewed-June-2024.pdf"
                                    class="text-white opacity-75 small text-decoration-none">
                                    Investment Privacy Notice
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/reporting-concerns"
                                    class="text-white opacity-75 small text-decoration-none">
                                    Reporting Concerns
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/contact"
                                    class="text-white opacity-75 small text-decoration-none">
                                    Our Locations
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/governance-and-policy-documents"
                                    class="text-white opacity-75 small text-decoration-none">
                                    GIF Terms, Governance and Policy Information
                                </a>
                            </li>
                            <li>
                                <a href="https://www.globalinnovation.fund/careers"
                                    class="text-white opacity-75 small text-decoration-none">
                                    Careers
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="d-flex social-icons justify-content-md-end">
                            <a href="https://twitter.com/GlobalInnovFund" target="_blank" title="Go to Social Profile"
                                class="ms-2">
                                <img src="./Global Innovation Fund _ Our Approach_files/logo-black.svg"
                                    alt="Social Profile Icon">
                            </a>
                            <a href="https://www.youtube.com/channel/UCZRh6mhfq7aj1avWnxL7RvA" target="_blank"
                                title="Go to Social Profile" class="ms-2">
                                <img src="./Global Innovation Fund _ Our Approach_files/bxl-youtube.svg"
                                    alt="Social Profile Icon">
                            </a>
                            <a href="https://www.linkedin.com/company/global-innovation-fund" target="_blank"
                                title="Go to Social Profile" class="ms-2">
                                <img src="./Global Innovation Fund _ Our Approach_files/bxl-linkedin.svg"
                                    alt="Social Profile Icon">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </footer>

    <script src="{{ asset('assets/frontend/scripts.min.js')}}"></script>
    <script src="{{ asset('assets/frontend/aos.js') }}"></script>
    <script>
        AOS.init({
            // Settings that can be overridden on per-element basis, by `data-aos-*` attributes:
            offset: 80, // offset (in px) from the original trigger point
            duration: 500, // values from 0 to 3000, with step 50ms
            easing: 'ease', // default easing for AOS animations
            once: false, // whether animation should happen only once - while scrolling down
            mirror: false, // whether elements should animate out while scrolling past them
        });
    </script>


    <script
        type="application/ld+json">{"@context":"http://schema.org","@graph":[{"@type":"WebSite","author":{"@id":"#identity"},"copyrightHolder":{"@id":"#identity"},"copyrightYear":"2023","creator":{"@id":"#creator"},"dateCreated":"2023-03-02T04:07:46-08:00","dateModified":"2024-10-29T09:49:37-07:00","datePublished":"2023-03-02T04:12:00-08:00","description":"The Global Innovation Fund is a non-profit, impact-first investment fund that improves lives by funding social innovations.","headline":"Our Approach","inLanguage":"en-us","mainEntityOfPage":"https://www.globalinnovation.fund/our-approach","name":"Our Approach","publisher":{"@id":"#creator"},"url":"https://www.globalinnovation.fund/our-approach"},{"@id":"#identity","@type":"LocalBusiness","alternateName":"GIF","name":"Global Innovation Fund","priceRange":"$"},{"@id":"#creator","@type":"Organization"},{"@type":"BreadcrumbList","description":"Breadcrumbs list","itemListElement":[{"@type":"ListItem","item":"https://www.globalinnovation.fund/","name":"Homepage","position":1},{"@type":"ListItem","item":"https://www.globalinnovation.fund/our-approach","name":"Our Approach","position":2}],"name":"Breadcrumbs"}]}</script>
    <script>const mySuperMarquee = new SuperMarquee(
            document.getElementById("supermarquee"),
            {
                "content": "Addressing key development problems."
            }
        );
        $(document).ready(function () {
            $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
                disableOn: 700,
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,

                fixedContentPos: false
            });
        });</script>

    <style id="CookiebotWidgetStylesheet">
        @keyframes CookiebotWidgetFadeIn {
            0% {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        #CookiebotWidget {
            word-wrap: break-word;
            left: 10px;
            bottom: 10px;
            animation: CookiebotWidgetFadeIn .3s ease-in;
            background-color: #141414;
            border-radius: 40px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .15);
            font-family: Helvetica, Arial, sans-serif;
            line-height: 1.5;
            min-height: 48px;
            min-width: 48px;
            opacity: 0;
            pointer-events: none;
            position: fixed;
            transition: all .2s ease-in;
            word-break: break-word;
            z-index: 2147483631
        }

        #CookiebotWidget,
        #CookiebotWidget * {
            background: transparent;
            box-sizing: border-box;
            color: #FFFFFF;
            font-size: 15px;
            letter-spacing: .1px;
            margin: 0;
            outline: 0;
            padding: 0
        }

        #CookiebotWidget * {
            font-family: inherit
        }

        #CookiebotWidget button,
        #CookiebotWidget li,
        #CookiebotWidget strong,
        #CookiebotWidget svg,
        #CookiebotWidget ul {
            border: none;
            cursor: inherit;
            font-weight: inherit;
            line-height: 1.5
        }

        #CookiebotWidget:not(.CookiebotWidget-inactive) {
            opacity: 1;
            pointer-events: all;
            transition: opacity .3s ease-in, border-radius .2s ease-in
        }

        #CookiebotWidget.CookiebotWidget-open {
            overflow: hidden
        }

        #CookiebotWidget:not(.CookiebotWidget-open):hover {
            box-shadow: 0 4px 18px rgba(0, 0, 0, .3)
        }

        #CookiebotWidget+#CookiebotWidgetUnderlay {
            background: #000;
            height: 100vh;
            left: 0;
            opacity: 0;
            pointer-events: none;
            position: fixed;
            top: 0;
            visibility: hidden;
            width: 100vw;
            z-index: 2147483630
        }

        #CookiebotWidget:not(.CookiebotWidget-open) .CookiebotWidget-logo {
            cursor: pointer
        }

        #CookiebotWidget .CookiebotWidget-logo {
            display: block;
            transition: opacity .3s, transform .3s
        }

        #CookiebotWidget .CookiebotWidget-logo svg {
            display: block;
            height: 44px;
            transition: all .3s;
            width: 44px
        }

        #CookiebotWidget:not(.CookiebotWidget-open) button.CookiebotWidget-logo svg {
            height: 48px;
            transition: all 0s ease;
            transition-delay: .2s;
            width: 48px
        }

        #CookiebotWidget .CookiebotWidget-logo svg circle {
            fill: #141414
        }

        #CookiebotWidget .CookiebotWidget-logo svg path {
            fill: #FFFFFF
        }

        #CookiebotWidget #CookiebotWidget-widgetContent {
            display: flex;
            max-height: 0;
            max-width: 0;
            overflow: hidden;
            transition: all .2s ease-in
        }

        #CookiebotWidget.CookiebotWidget-open #CookiebotWidget-widgetContent {
            max-height: 1000px;
            max-width: 1000px
        }

        #CookiebotWidget.CookiebotWidget-open .CookiebotWidget-contents {
            max-height: calc(100vh - 10px);
            min-height: 360px
        }

        #CookiebotWidget :focus-visible,
        #CookiebotWidget:not(.CookiebotWidget-open) .Cookiebotwidget-logo {
            outline: 2px solid #1032CF;
            outline-offset: 1px
        }

        @media screen and (max-width:600px) {
            #CookiebotWidget:not(.CookiebotWidget-inactive) {
                bottom: 10px;
                left: 10px
            }

            #CookiebotWidget :focus-visible,
            #CookiebotWidget:not(.CookiebotWidget-open) .Cookiebotwidget-logo {
                outline: 0
            }
        }

        @media screen and (min-width:601px) {
            #CookiebotWidget+#CookiebotWidgetUnderlay {
                display: none
            }
        }
    </style>
</body>

</html>