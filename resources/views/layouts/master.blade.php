<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg">

<head>

    <meta charset="utf-8" />
    <title> {{ config('app.name')  }} | @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Ecole Nationale d'Economie Appliquée et de Management (ENEAM)" name="description" />
    <meta content="ENEAM" name="author" />
    <!-- App favicon -->
    <link rel="icon" href="{{ asset('logo/logomini.png') }}">

    <!-- Layout config Js -->
    @include('layouts.head-css')
    <link href="{{ URL::asset('assets/css/app.css') }}" rel="stylesheet" type="text/css" />


</head>

<body hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}" }'>
    <style>
        .app-menu {
            height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .app-menu .navbar-brand-box {
            flex-shrink: 0 !important;
        }

        #scrollbar {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            height: calc(100vh - 120px);
        }

        #scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        #scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        #scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        #scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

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
                                    <img src="{{ URL::asset('assets/images/logo-sm.png')}}" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ URL::asset('assets/images/logo-dark.png')}}" alt="" height="17">
                                </span>
                            </a>

                            <a href="index.html" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ URL::asset('assets/images/logo-sm.png')}}" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ URL::asset('assets/images/logo-light.png')}}" alt="" height="17">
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
                                Ecole Nationale d'Economie Appliquée et de Management (ENEAM)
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

                    <div class="d-flex ">

                        <div class="dropdown  header-item topbar-user">

                            <div class="" style="width: 150px">
                                <select hx-post="" hx-target="#year" hx-trigger="change" class="form-control w-100"
                                    data-choices data-choices-search-false name="annee" id="annee">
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
                                            <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">
                                                {{ Auth::user()->getRoleNames()->first() ?? 'Aucun rôle' }}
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
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Profile</span></a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Déconnexion</span></a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<<<<<<< HEAD
        <ul class="menuhorizontal d-flex" style="margin-bottom: 5px !important;">
            <li>
                <a href="#"
                   class="nav-link menu-link {{ (request()->is('*commercial*') || request()->is('*livraison*')) ? 'activeshow' : '' }}">
                    <i class="mdi mdi-cart-outline"></i>
                    <span data-key="t-dashboards">Service inscription</span>
                </a>
                <ul class="dropdownhorizontal">
                    <li><a href="">Gestion des étudiants</a></li>
                    <li><a href="">Importer les étudiants</a></li>
                </ul>
            </li>
            <li>
                <a href="#"
                   class="nav-link menu-link {{ (request()->is('*achat*')||request()->is('*besoins*')) ? 'activeshow' : '' }}">
                    <i class="mdi mdi-dolly"></i>
                    <span data-key="t-dashboards">Service achat</span>
                </a>
                <ul class="dropdownhorizontal">
                    <li><a href="">Expression des besoins</a></li>
                    <li><a href="">Bons de commandes</a></li>
                    <li><a href="">Liste du matériel</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="nav-link menu-link {{ (request()->is('*courriers*')) ? 'activeshow' : '' }}">
                    <i class="mdi  mdi-email-outline"></i>
                    <span data-key="t-dashboards">Gestion des courriers</span>
                </a>
                <ul class="dropdownhorizontal">
                    <li><a href="">Courriers arrivées</a></li>
                    <li><a href="">Courriers départs</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="nav-link menu-link {{ (request()->is('*rapports*')) ? 'activeshow' : '' }}">
                    <i class="mdi mdi-printer-outline"></i>
                    <span data-key="t-dashboards">Rapports</span>
                </a>
                <ul class="dropdownhorizontal">
                    <li><a href="">Productions</a></li>
                    <li><a href="">Livraisons</a></li>
                </ul>
            </li>
=======
            <ul class="menuhorizontal d-flex" style="margin-bottom: 5px !important;">
                <li>
                    <a href="#"
                        class="nav-link menu-link {{ (request()->is('*commercial*') || request()->is('*livraison*')) ? 'activeshow' : '' }}">
                        <i class="mdi mdi-cart-outline"></i>
                        <span data-key="t-dashboards">Service inscription</span>
                    </a>
                    <ul class="dropdownhorizontal">
                        <li><a href="{{ route('etudiants.index') }}">Gestion des étudiants</a></li>
                        <li><a href="{{ route('etudiants.import') }}">Importer les étudiants</a></li>
                        <li><a href="{{ route('etudiants.import') }}">Gestion de la présence</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"
                        class="nav-link menu-link {{ (request()->is('*achat*') || request()->is('*besoins*')) ? 'activeshow' : '' }}">
                        <i class="mdi mdi-dolly"></i>
                        <span data-key="t-dashboards">Résultas</span>
                    </a>
                    <ul class="dropdownhorizontal">
                        <li><a href="">Gestion des délibérations</a></li>
                        <li><a href="">Gestion des réclammations</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="nav-link menu-link {{ (request()->is('*courriers*')) ? 'activeshow' : '' }}">
                        <i class="mdi  mdi-email-outline"></i>
                        <span data-key="t-dashboards">Gestion des contrats</span>
                    </a>
                    <ul class="dropdownhorizontal">
                        <li><a href="">Tables de spécification</a></li>
                        <li><a href="">Transféré les TS</a></li>
                        <li><a href="">Programmation des cours</a></li>
                        <li><a href="">Contrats</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="nav-link menu-link {{ (request()->is('*rapports*')) ? 'activeshow' : '' }}">
                        <i class="mdi mdi-printer-outline"></i>
                        <span data-key="t-dashboards">Mémoires</span>
                    </a>
                    <ul class="dropdownhorizontal">
                        <li><a href="">Jurys</a></li>
                        <li><a href="">Programmation</a></li>
                    </ul>
                </li>
>>>>>>> origin/aurel_jordy


            </ul>

        </header>

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">

            <!-- LOGO -->
            <div class="navbar-brand-box" style="background : #f3f3f9;">
                <!-- Dark Logo-->
                <a href="" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ URL::asset('images/logo.png')}}" alt="" height="50">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ URL::asset('images/logo.png')}}" alt="" height="50">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="{" class="logo logo-light">
                    <span class="logo-sm">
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
            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link @if (Route::is('dashboard')) active @endif" href="">
                                <i class="mdi mdi-speedometer"></i> <span data-key="t-dashboards">Tableau de bord</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{route('annees.index')}}" data-bs-toggle=""
                                role="button" aria-expanded="false" aria-controls="sidebarReclamation">
                                <i class="mdi mdi-calendar-month"></i><span data-key="t-advance-ui">Année
                                    Académique</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{route('enseignants.index')}}" data-bs-toggle=""
                                role="button" aria-expanded="false" aria-controls="sidebarReclamation">
                                <i class="mdi mdi-account-tie"></i> <!-- Personne avec cravate --> <span
                                    data-key="t-advance-ui">Evaluations des cours</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{route('users.index')}}" data-bs-toggle=""
                                role="button" aria-expanded="false" aria-controls="sidebarReclamation">
                                <i class="mdi mdi-account-group"></i> <!-- Personne avec cravate --> <span
                                    data-key="t-advance-ui">Utilisateurs</span>
                            </a>
                        </li>

                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager') || Auth::check() && Auth::user()->hasRole('Chef de Département') || Auth::check() && Auth::user()->hasRole('Personnel'))
                            <li class="nav-item">
                                <a class="nav-link menu-link" href="#sidebarPersonnel" data-bs-toggle="collapse"
                                    role="button" aria-expanded="false" aria-controls="sidebarPersonnel">
                                    <i class="mdi mdi-school"></i> <span data-key="t-advance-ui"> Paramètres de base</span>
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarPersonnel">
                                    <ul class="nav nav-sm flex-column">
                                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager'))
                                            <li class="nav-item">
                                                <a href="{{route('enseignants.index')}}" class="nav-link"
                                                    data-key="t-sweet-alerts">Enseignants</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager') || Auth::check() && Auth::user()->hasRole('Personnel'))
                                            <li class="nav-item">
                                                <a href="{{ route('departements.index') }}" class="nav-link"
                                                    data-key="t-nestable-list">Départements</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager') || Auth::check() && Auth::user()->hasRole('Chef de Département') || Auth::check() && Auth::user()->hasRole('Personnel'))
                                            <li class="nav-item">
                                                <a href="{{ route('filieres.index') }}" class="nav-link"
                                                    data-key="t-sweet-alerts">Filières</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager'))
                                            <li class="nav-item">
                                                <a href="{{route('cycles.index')}}" class="nav-link"
                                                    data-key="t-sweet-alerts">Cycles</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager') || Auth::check() && Auth::user()->hasRole('Chef de Département') || Auth::check() && Auth::user()->hasRole('Personnel'))
                                            <li class="nav-item">
                                                <a href="{{ route('classes.index') }}" class="nav-link"
                                                    data-key="t-sweet-alerts">Classes</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager'))
                                            <li class="nav-item">
                                                <a href="{{route('salles.index')}}" class="nav-link"
                                                    data-key="t-sweet-alerts">Salles</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager'))
                                            <li class="nav-item">
                                                <a href="{{route('banques.index')}}" class="nav-link"
                                                    data-key="t-sweet-alerts">Banques</a>
                                            </li>
                                        @endif

                                    </ul>
                                </div>
                            </li>
                        @endif


                        {{-- @if (Auth::check() && Auth::user()->hasRole('Administrateur') || Auth::check() && Auth::user()->hasRole('Manager') || Auth::check() && Auth::user()->hasRole('Chef de Département') || Auth::check() && Auth::user()->hasRole('Personnel')) --}}
                            @if (Auth::check() && Auth::user()->hasRole('Administrateur'))
                                
                            @endif
                            
                            @if (Auth::check() && !Auth::user()->hasRole('Chef de Département') && !Auth::user()->hasRole('Personnel'))
                                {{-- <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{route('users_.index')}}" data-bs-toggle=""
                                        role="button" aria-expanded="false" aria-controls="sidebarReclamation">
                                        <i class="mdi mdi-account-group"></i> <!-- Personne avec cravate --> <span
                                            data-key="t-advance-ui">Gestion des utilisateurs</span>
                                    </a>
                                </li> --}}
<<<<<<< HEAD
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarGestionReclamations" data-bs-toggle="collapse" role="button"
                           aria-expanded="false" aria-controls="sidebarGestionReclamations">
                            <i class="mdi mdi-layers-triple-outline"></i> <span data-key="t-advance-ui">Gestion des réclamations</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarReclamation">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('formulaires.index') }}" class="nav-link"
                                       data-key="t-nestable-list">Formulaires</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('quittances.index') }}" class="nav-link"
                                       data-key="t-nestable-list">Quittances</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarPresences" data-bs-toggle="collapse" role="button"
                           aria-expanded="false" aria-controls="sidebarPresences">
                            <i class="ri-group-line"></i> <span data-key="t-presences">Gestion de suivi des présences</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarPresences">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('presences.index') }}" class="nav-link" data-key="t-liste-presences">
                                        Liste des présences
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('qrCode.form') }}" class="nav-link" data-key="t-liste-presences">
                                        Générer Qr Code
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('sessions.index') }}" class="nav-link" data-key="t-liste-presences">
                                        Sessions QR Code
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarEvaluationEnseignement" data-bs-toggle="collapse" role="button"
                           aria-expanded="false" aria-controls="sidebarEvaluationEnseignement">
                            <i class="mdi mdi-clipboard-text"></i> <span data-key="t-advance-ui">Évaluations des enseignements</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarEvaluationEnseignement">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('defauts.index') }}" class="nav-link"
                                       data-key="t-nestable-list">Formulaire d'évaluation des enseignements</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('evaluations.afficher') }}" class="nav-link"
                                       data-key="t-nestable-list">Voir</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarGestionDeliberation" data-bs-toggle="collapse" role="button"
                           aria-expanded="false" aria-controls="sidebarGestionDeliberation">
                            <i class="mdi mdi-television-guide"></i> <span data-key="t-advance-ui">Gestion des délibérations</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarGestionDeliberation">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('deliberations.index') }}" class="nav-link"
                                       data-key="t-nestable-list">Délibérations</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarUtiliateur" data-bs-toggle="collapse" role="button"
                           aria-expanded="false" aria-controls="sidebarUtiliateur">
                            <i class="mdi mdi-account-outline"></i> <span data-key="t-advance-ui">Utilisateurs </span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarUtiliateur">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('users.index') }}" class="nav-link"
                                       data-key="t-sweet-alerts">Liste utilisateurs</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('roles.index') }}" class="nav-link"
                                       data-key="t-nestable-list">Roles</a>
                                </li>
=======
>>>>>>> origin/aurel_jordy
                                
                            @endif

                        {{-- @endif --}}

                        <li class="nav-item">
                                    {{-- @if (Auth::check() && !Auth::user()->hasRole('Administrateur') && !Auth::user()->hasRole('Manager')) --}}
                                    <a class="nav-link menu-link" href="#sidebarGestionContrats" data-bs-toggle="collapse"
                                        role="button" aria-expanded="false" aria-controls="sidebarGestionContrats">
                                        <i class="mdi mdi-clipboard-text-outline"></i>
                                        <span data-key="t-advance-ui">Gestion des contrats</span>
                                    </a>

                                    <div class="collapse menu-dropdown" id="sidebarGestionContrats">
                                        <ul class="nav nav-sm flex-column">

                                            {{-- Pour Chef de Département --}}
                                            {{-- @if (Auth::check() && Auth::user()->hasRole('Chef de Département')) --}}
                                            <li class="nav-item">
                                                <a href="{{ route('cours_.index') }}" class="nav-link" data-key="t-nestable-list">Table de spécification</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('cours_.transmettre') }}" class="nav-link" data-key="t-nestable-list">Transféré les TS</a>
                                            </li>
                                            {{-- @endif --}}

                                            {{-- Pour Programmation --}}
                                            {{-- @if (Auth::check() && Auth::user()->hasRole('Programmation') || Auth::check() && Auth::user()->hasRole('Assistant Programmation')) --}}
                                            <li class="nav-item">
                                                <a href="{{ route('programmation.index') }}" class="nav-link" data-key="t-nestable-list">Programmations</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('programmation.evaluations') }}" class="nav-link" data-key="t-nestable-list">Evaluations</a>
                                            </li>
                                            {{-- @endif --}}

                                            {{-- Pour Personnel --}}
                                            {{-- @if (Auth::check() && Auth::user()->hasRole('Personnel') || Auth::check() && Auth::user()->hasRole('Assistant Personnel')) --}}
                                            <li class="nav-item">
                                                <a href="{{ route('contrats.index') }}" class="nav-link" data-key="t-nestable-list">Contrats</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('contrats.show') }}" class="nav-link" data-key="t-nestable-list">Imprimer des contrats</a>
                                            </li>
                                            {{-- @endif --}}

                                            {{-- Cahier et Nos cours (affiché uniquement si l'utilisateur a une classe) --}}
                                            <li class="nav-item">
                                                <a href="{{ route('cahier') }}" class="nav-link" data-key="t-nestable-list">Cahiers</a>
                                            </li>

                                            @php
                                                $user = Auth::user();
                                            @endphp

                                            @if ($user && $user->classe)
                                                <li class="nav-item">
                                                    <a href="{{ route('cahier.show', ['class_id' => encryptid($user->classe->id)]) }}"
                                                    class="nav-link" data-key="t-nestable-list">
                                                        Nos cours
                                                    </a>
                                                </li>
                                            @endif

                                        </ul>
                                    </div>
                                    {{-- @endif --}}
                                </li>




                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarReclamation" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarReclamation">
                                <i class="mdi mdi-layers-triple-outline"></i> <span data-key="t-advance-ui">Gestion des
                                    réclamations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarReclamation">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('formulaires.index') }}" class="nav-link"
                                            data-key="t-nestable-list">Formulaires</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('quittances.index') }}" class="nav-link"
                                            data-key="t-nestable-list">Quittances</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarPresences" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarPresences">
                                <i class="ri-group-line"></i> <span data-key="t-presences">Gestion de suivi des
                                    présences</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarPresences">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('presences.index') }}" class="nav-link"
                                            data-key="t-liste-presences">
                                            Liste des présences
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('qrCode.form') }}" class="nav-link"
                                            data-key="t-liste-presences">
                                            Générer Qr Code
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('sessions.index') }}" class="nav-link"
                                            data-key="t-liste-presences">
                                            Sessions QR Code
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarEvaluationEnseignement"
                                data-bs-toggle="collapse" role="button" aria-expanded="false"
                                aria-controls="sidebarEvaluationEnseignement">
                                <i class="mdi mdi-clipboard-text"></i> <span data-key="t-advance-ui">Évaluations des
                                    enseignements</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarEvaluationEnseignement">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('evaluations.index') }}" class="nav-link"
                                            data-key="t-nestable-list">Evaluations</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarGestionDeliberation" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarGestionDeliberation">
                                <i class="mdi mdi-television-guide"></i> <span data-key="t-advance-ui">Gestion des
                                    délibérations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarGestionDeliberation">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('deliberations.index') }}" class="nav-link"
                                            data-key="t-nestable-list">Délibérations</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarUtiliateur" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarUtiliateur">
                                <i class="mdi mdi-account-outline"></i> <span data-key="t-advance-ui">Utilisateurs
                                </span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarUtiliateur">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('users.index') }}" class="nav-link"
                                            data-key="t-sweet-alerts">Liste utilisateurs</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('roles.index') }}" class="nav-link"
                                            data-key="t-nestable-list">Roles</a>
                                    </li>


                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">


            <div class="page-content">

                <div id="year"></div>

                @fragment("year")

                    @if(isset($year))
                        <div id="successAlert"
                            class="alert alert-success alert-dismissible alert-label-icon label-arrow shadow fade show"
                            role="alert">
                            <i class="ri-check-double-line label-icon"></i>
                            <strong> Vous chargés désormais les données de {{ session()->get('year') }} </strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                @endfragment

                <div class="container-fluid">
                    <!-- end page title -->
                    @include('layouts.flash')
                    @yield('content')

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer absolute inset-x-0 bottom-0">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            &copy; {{ now()->year  }} ENEAM. Tous droits réservés
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Plateforme de Gestion de l'ENEAM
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

    <script type="text/javascript">

        document.body.addEventListener("year", function (event, de) {
            // console.log(e, de)
            Swal.fire({
                title: "Nouvelle année",
                text: `Vous charger désormais les données de l'année ${event.detail.year}`,
                icon: 'success',
                showCancelButton: false,
                confirmButtonText: "OK",
                confirmButtonColor: "#3085d6",
            }).then((answer) => {
                if (answer.isConfirmed) {
                    window.location.reload()
                }
            });
        })

    </script>

    <!-- Scripts spécifiques à chaque page -->
    @yield('scripts')

</body>

</html>