<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg">

<head>

    <meta charset="utf-8" />
    <title> {{ config('app.name')  }} | @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Industrie Béninoises de Granite et Services (IBGS)" name="description" />
    <meta content="IBGS" name="author" />
    <!-- App favicon -->
    <link rel="icon" href="{{ asset('logo/logomini.png') }}">

    <!-- Layout config Js -->
    @include('layouts.head-css')
    <link href="{{ URL::asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />


</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar" style="border-bottom: 10px solid white">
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

                        <button type="button"
                            class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none"
                            id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>

                        <!-- App Search-->
                        <div data-toggle="tooltip" data-placement="top"
                            class="d-flex  text-left justify-items-start align-items-center">
                            <h3 class="mb-0 " style="font-weight: bold; font-size: 20px; text-transform: uppercase">
                                ÉCOLE NATIONALE D'ÉCONOMIE APPLIQUÉE ET DE MANAGEMENT
                            </h3>
                        </div>
                        <form class="app-search d-none d-md-block">
                            <div class="position-relative">
                                <input type="hidden" class="form-control" placeholder="Search..." autocomplete="off"
                                    id="search-options" value="">
                                <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
                                    id="search-close-options"></span>
                            </div>

                            <div class="d-flex ">

                                <div class="dropdown  header-item topbar-user">

                                    <div class="" style="width: 150px">
                                        <select hx-post="" hx-target="#year" hx-trigger="change"
                                            class="form-control w-100" data-choices data-choices-search-false
                                            name="annee" id="annee">
                                            @for($i = now()->year; $i >= 2024; $i--)
                                                <option @selected(old('annee', session('year')) == $i) value="{{$i}}">{{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>

                                    <button type="button" class="btn shadow-none" id="page-header-user-dropdown"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="d-flex align-items-center">
                                            @php
                                                $nom_complet = '';
                                                if (Auth::check()) {
                                                    $user = Auth::user();
                                                    $nom_complet = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));
                                                }
                                                $nom_complet = $nom_complet ?: 'Utilisateur';
                                                $nom_encoded = urlencode($nom_complet);

                                            @endphp
                                            <img class="rounded-circle header-profile-user"
                                                src="{{ Auth::check() && Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : "https://ui-avatars.com/api/?name={$nom_encoded}&background=random&color=ffffff&size=40" }}"
                                                alt="Avatar de {{ $nom_complet }}" style="width: 32px; height: 32px;">
                                            <span class="text-start ms-xl-2">
                                                <span
                                                    class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ Auth::user() ? Auth::user()->prenom . " " . Auth::user()->nom : "ENEAM" }}</span>
                                                @auth
                                                    <span
                                                        class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">
                                                        {{ Auth::user() && Auth::user()->roles->first() ? Auth::user()->roles->first()->display_name : 'Aucun rôle' }}
                                                    </span>
                                                @endauth </span>
                                        </span>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <!-- item-->
                                        <h6 class="dropdown-header">Bienvenue
                                            {{ Auth::user() ? Auth::user()->prenom : 'ENEAM'}}
                                            !
                                        </h6>
                                        <a class="dropdown-item" href="pages-profile.html"><i
                                                class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                                            <span class="align-middle">Profile</span></a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#" id="logout-btn">
                                            <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                            <span class="align-middle" data-key="t-logout">Déconnexion</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex align-items-center">

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn shadow-none" id="page-header-user-dropdown"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    @php
                                        $nom_complet = '';
                                        if (Auth::check()) {
                                            $user = Auth::user();
                                            $nom_complet = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));
                                        }
                                        $nom_complet = $nom_complet ?: 'IBGS';
                                        $nom_encoded = urlencode($nom_complet);
                                    @endphp
                                    <img class="rounded-circle header-profile-user"
                                        src="{{ Auth::check() && Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : "https://ui-avatars.com/api/?name={$nom_encoded}&background=random&color=ffffff&size=40" }}"
                                        alt="Avatar de {{ $nom_complet }}">
                                    <span class="text-start ms-xl-2">
                                        <span
                                            class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ Auth::user() ? Auth::user()->prenom . " " . Auth::user()->nom : "IBGS" }}</span>
                                        <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">
                                            @if(Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION'))
                                                Service Déliberation
                                            @else
                                                {{ Auth::user() ? (Auth::user()->getRoleNames()->first() ?? 'Utilisateur') : 'Utilisateur' }}
                                            @endif
                                        </span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Bienvenue
                                    {{ Auth::user() ? Auth::user()->prenom : 'IBGS'}}!</h6>
                                <a class="dropdown-item" href="pages-profile.html"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Profile</span></a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); this.closest('form').submit();"><i
                                            class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                            class="align-middle" data-key="t-logout">Déconnexion</span></a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        </header>
        <hr>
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
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            @if (Auth::user()->hasRole('ROLE_CD'))
                @include('layouts.nav-cd')
            @endif
            @if (Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ASSISTANT_PERSONNEL'))
                @include('layouts.nav-personnel')
            @endif
            @if (Auth::user()->hasRole('ROLE_PROGRAMMATION') || Auth::user()->hasRole('ROLE_ASSISTANT_PROGRAMMATION'))
                @include('layouts.nav-programmation')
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
            @if (Auth::user()->hasRole('ROLE_SECRETAIRE_DES_DEPARTEMENTS'))
                @include('layouts.nav-resultat')
            @endif

            @if(Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION'))

                @include('layouts.nav-resultat')

            @endif
            <!--    <div id="scrollbar">
            
                <div class="container-fluid">
            
                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link ">
                                <i class="mdi mdi-speedometer"></i> <span data-key="t-dashboards">Tableau de bord</span>
                            </a>
                        </li>
                        @if(Auth::user()->hasRole('ROLE_PRODUCTION'))
                            <li class="nav-item">
                                <a class="nav-link menu-link {{ (request()->is('*presence*')) ? 'active' : ''  }}" href="{{ route('presence.index')  }}">
                                    <i class="mdi mdi-clock-outline"></i> <span data-key="t-authentication">Gestion des présences</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link {{ (request()->is('*productions*')) ? 'active' : ''  }}" href="{{ route('productions.index')  }}">
                                    <i class="ri-dashboard-2-line"></i> <span data-key="t-authentication">Production</span>
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link menu-link {{ (request()->is('*livraison*')) ? 'active' : ''  }}" href="{{ route('livraisons.index')  }}">
                                    <i class="mdi mdi-truck-minus"></i> <span data-key="t-authentication">Livraison</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*materiel*')) active @endif" href="{{ route('materiel.index') }}" >
                                    <i class="mdi mdi-database-settings-outline"></i> Liste de matériel
                                </a>
                            </li>

                        @endif
                        @if(Auth::user()->hasRole('ROLE_COMMERCIAL'))
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*clients*')) active @endif" href="{{ route('clients.index') }}" >
                                    <i class="mdi mdi-person"></i> Clients
                                </a>
                            </li>
            
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*produits*')) active @endif" href="{{ route('produits.index') }}" >
                                    <i class="bx bxs-dashboard"></i> Produits
                                </a>
                            </li>
            
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*produits*')) active @endif" href="{{ route('commandes.index') }}" >
                                    <i class="mdi mdi-cart-outline"></i> Commandes
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*produits*')) active @endif" href="{{ route('admin.livraison') }}" >
                                    <i class="mdi mdi-truck-minus"></i> Livraison
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*fournisseurs*')) active @endif" href="{{ route('fournisseurs.index') }}" >
                                    <i class="mdi mdi-book-settings-outline"></i> Fournisseurs
                                </a>
                            </li>
                        @endif
                        @if(Auth::user()->hasRole('ROLE_ACHAT'))    
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*materiels*')) active @endif" href="{{ route('materiel.index') }}" >
                                    <i class="mdi mdi-database-settings-outline"></i> Liste de matériel
                                </a>
                            </li>
            
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*achats*')) active @endif" href="{{ route('achats.index') }}" >
                                    <i class="mdi mdi-dolly"></i> Achats
                                </a>
                            </li>
                        @endif
                        @if(Auth::user()->hasRole('ROLE_ASSISTANT'))   
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*courriers/arrivee*')) active @endif" href="{{ route('courriers.index', 'arrivee')}}" >
                                    <i class="mdi mdi-email-open-outline"></i> Courriers arrivées
                                </a>
                            </li> 
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*courriers/depart*')) active @endif" href="{{ route('courriers.index', 'depart')}}" >
                                    <i class="mdi  mdi-email-outline"></i> Courriers départs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*clients*')) active @endif" href="{{ route('clients.index') }}" >
                                    <i class="ri-customer-service-line"></i> Clients
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*fournisseurs*')) active @endif" href="{{ route('fournisseurs.index') }}" >
                                    <i class="mdi mdi-book-settings-outline"></i> Fournisseurs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link menu-link @if (request()->is('*materiel*')) active @endif" href="{{ route('materiel.index') }}" >
                                    <i class="mdi mdi-database-settings-outline"></i> Liste de matériel
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                <a class="nav-link menu-link" href="{{ route('reclamations.formulaires.index') }}">
                    <i class="mdi mdi-form-select"></i>
                    <span data-key="t-nestable-list">Formulaires</span>
                </a>
            </li>

                    </ul>
                </div>
                
            </div> -->
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->



        <div class="main-content" style="margin-top: -20px">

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


    <script type="text/javascript">
        function confirmTaskDone(event, message) {
            Swal.fire({
                title: event.target.dataset.action,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonClass: "btn btn-primary",
                cancelButtonClass: "btn btn-danger ms-1",
                confirmButtonText: "Oui, confirmer",
                cancelButtonText: "Annuler",
                confirmButtonColor: "#3085d6",
            }).then((answer) => {
                if (answer.isConfirmed) {
                    htmx.trigger(event.target, "confirmed")
                }
            });
        }
    </script>
    <script>
        // Disparition automatique après 5 secondes
        setTimeout(function () {
            let alertElement = document.getElementById('successAlert');
            if (alertElement) {
                alertElement.classList.remove('show');
                alertElement.classList.add('fade');
                setTimeout(() => alertElement.remove(), 2000);
            }
        }, 5000);
    </script>

    <form id="logout-form-alt" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        
        document.addEventListener('DOMContentLoaded', function () {
            console.log('DOM chargé');

            const logoutBtn = document.getElementById('logout-btn');
            const logoutForm = document.getElementById('logout-form-alt');

            console.log('Bouton logout trouvé:', logoutBtn);
            console.log('Formulaire logout trouvé:', logoutForm);

            if (logoutBtn) {
                logoutBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    console.log('Clic sur le bouton de déconnexion');

                    const form = document.getElementById('logout-form-alt');
                    console.log('Formulaire au moment du clic:', form);

                    if (form) {
                        console.log('Soumission du formulaire');
                        form.submit();
                    } else {
                        console.error('Formulaire non trouvé au moment du clic');
                        // Solution de secours : créer le formulaire dynamiquement
                        const newForm = document.createElement('form');
                        newForm.method = 'POST';
                        newForm.action = '{{ route("logout") }}';

                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';

                        newForm.appendChild(csrfToken);
                        document.body.appendChild(newForm);
                        newForm.submit();
                    }
                });
            } else {
                console.error('Bouton logout non trouvé');
            }
        });
    </script>
</body>

</html>