<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg">

<head>

    <meta charset="utf-8" />
    <title> {{ config('app.name')  }} | @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Industrie Béninoises de Granite et Services (IBGS)" name="description"/>
    <meta content="IBGS" name="author"/>
    <!-- App favicon -->
    <link rel="icon" href="{{ asset('logo/logomini.png') }}">

    <!-- Layout config Js -->
    @include('layouts.head-css')
    <link href="{{ URL::asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />


</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header" style="background : #f3f3f9;">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="index.html" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="{{ URL::asset('logo/logo.png')}}" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ URL::asset('logo/logo.png')}}" alt="" height="17">
                        </span>
                    </a>

                    <a href="index.html" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="{{ URL::asset('logo/logo.png')}}" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ URL::asset('logo/logo.png')}}" alt="" height="17">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none"
                    id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <!-- App Search-->
                <div data-toggle="tooltip" data-placement="top" class="d-flex  text-left justify-items-start align-items-center">
                    <h3 class="mb-0 " style="font-weight: bold; font-size: 20px; text-transform: uppercase">
                        ECOLE NATIONALE D'ÉCONOMIE APPLIQUÉE ET DE MANAGEMENT
                    </h3>
                </div>
                <form class="app-search d-none d-md-block">
                    <div class="position-relative">
                        <input type="hidden" class="form-control" placeholder="Search..." autocomplete="off"
                            id="search-options" value="">
                        <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
                            id="search-close-options"></span>
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center">

                <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user" src="{{ URL::asset('assets/images/users/avatar-1.jpg')}}"
                                        alt="Header Avatar">
                                     <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ Auth::user() ?  Auth::user()->prenom . " " . Auth::user()->nom : "IBGS" }}</span>
                                        <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ Auth::user()?->getRoleByName(Auth::user()->getRoleNames()->first())->display_name }} 
                                            {{-- | {{ session('year')}} --}}
                                        </span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Bienvenue {{ Auth::user() ?  Auth::user()->prenom : 'IBGS'}}!</h6>
                                <a class="dropdown-item" href="pages-profile.html"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Profile</span></a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('logout') }}"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Déconnexion</span></a>
                            </div>
                        </div>
            </div>
        </div>
    </div>
</header>
        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box" style="background : #f3f3f9;">
                <!-- Dark Logo-->
                <a href="{{ route('dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ URL::asset('images/logo.png')}}" alt="" height="50">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ URL::asset('images/logo.png')}}" alt="" height="50">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="{{ route('dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">logo
                        <img src="{{ URL::asset('images/logo.png')}}" alt="" height="50">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ URL::asset('images/logo.png')}}" alt="" height="50">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            @if (Auth::user()->hasRole('ROLE_CD'))
                @include('layouts.nav-cd')
            @endif
            @if (Auth::user()->hasRole('ROLE_PERSONNEL'))
                @include('layouts.nav-personnel')
            @endif
            @if (Auth::user()->hasRole('ROLE_INSCRIPTION'))
                @include('layouts.nav-inscription')
            @endif
            @if (Auth::user()->hasRole('ROLE_BIBLIOTHECAIRE'))
                @include('layouts.nav-bibliothecaire')
            @endif
            @if (Auth::user()->hasRole('ROLE_EVALUATION'))
                @include('layouts.nav-evaluation')
            @endif
            @if (Auth::user()->hasRole('ROLE_   PROGRAMATION'))
                @include('layouts.nav-programmation')
            @endif
            @if (Auth::user()->hasRole('ROLE_SECRETAIRE_DES_DEPARTEMENTS'))
                @include('layouts.nav-resultat')
            @endif
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                        
                    <!-- end page title -->
                        @include('layouts.flash')
                        @yield('content')

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © Velzon.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by Themesbrand
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->

    <!-- JAVASCRIPT -->
    <div id="removeNotificationModal"></div>


@include('layouts.vendor-scripts')

{{--@livewireScripts--}}


<script>
        window.addEventListener("load", function() {
            if (document.getElementById("topnav-hamburger-icon")) {
                document.getElementById("topnav-hamburger-icon").addEventListener("click", toggleHamburgerMenu);
            }
        })

        function toggleHamburgerMenu() {
            var windowSize = document.documentElement.clientWidth;

            if (windowSize > 767)
                document.querySelector(".hamburger-icon").classList.toggle("open");

            //For collapse horizontal menu
            if (document.documentElement.getAttribute("data-layout") === "horizontal") {
                document.body.classList.contains("menu") ? document.body.classList.remove("menu") : document.body.classList
                    .add("menu");
            }

            //For collapse vertical menu
            if (document.documentElement.getAttribute("data-layout") === "vertical") {
                if (windowSize < 1025 && windowSize > 767) {
                    document.body.classList.remove("vertical-sidebar-enable");
                    document.documentElement.getAttribute("data-sidebar-size") == "sm" ?
                        document.documentElement.setAttribute("data-sidebar-size", "") :
                        document.documentElement.setAttribute("data-sidebar-size", "sm");
                } else if (windowSize > 1025) {
                    document.body.classList.remove("vertical-sidebar-enable");
                    document.documentElement.getAttribute("data-sidebar-size") == "lg" ?
                        document.documentElement.setAttribute("data-sidebar-size", "sm") :
                        document.documentElement.setAttribute("data-sidebar-size", "lg");
                } else if (windowSize <= 767) {
                    document.body.classList.add("vertical-sidebar-enable");
                    document.documentElement.setAttribute("data-sidebar-size", "lg");
                }
            }

            //Two column menu
            if (document.documentElement.getAttribute("data-layout") == "twocolumn") {
                document.body.classList.contains("twocolumn-panel") ?
                    document.body.classList.remove("twocolumn-panel") :
                    document.body.classList.add("twocolumn-panel");
            }
        };
</script>
<script>
    // Disparition automatique après 5 secondes
    setTimeout(function() {
        let alertElement = document.getElementById('successAlert');
        if (alertElement) {
            alertElement.classList.remove('show');
            alertElement.classList.add('fade');
            setTimeout(() => alertElement.remove(), 2000);
        }
    }, 5000);
</script>
</body>

</html>
