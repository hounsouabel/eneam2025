<div id="scrollbar">
    <div class="container-fluid">

        <div id="two-column-menu">
        </div>
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>
            <li class="nav-item">
                <a class="nav-link menu-link " href={{route('memoires.index')}}>
                    <i class="mdi mdi-book-open-page-variant-outline"></i> <span data-key="t-dashboards">Mémoires</span>
                </a>
            </li>
            {{-- @if(Auth::user()->hasRole('ROLE_PRODUCTION')) --}}
                {{-- <li class="nav-item">
                    <a class="nav-link menu-link {{ (request()->is('*presence*')) ? 'active' : ''  }}"
                        href="{{ route('presence.index')  }}">
                        <i class="mdi mdi-clock-outline"></i> <span data-key="t-authentication">Gestion des
                            présences</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ (request()->is('*productions*')) ? 'active' : ''  }}"
                        href="{{ route('productions.index')  }}">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-authentication">Production</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ (request()->is('*livraison*')) ? 'active' : ''  }}"
                        href="{{ route('livraisons.index')  }}">
                        <i class="mdi mdi-truck-minus"></i> <span data-key="t-authentication">Livraison</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*materiel*')) active @endif"
                        href="{{ route('materiel.index') }}">
                        <i class="mdi mdi-database-settings-outline"></i> Liste de matériel
                    </a>
                </li> --}}

            {{-- @endif --}}
            {{-- @if(Auth::user()->hasRole('ROLE_COMMERCIAL'))
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*clients*')) active @endif"
                        href="{{ route('clients.index') }}">
                        <i class="mdi mdi-person"></i> Clients
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*produits*')) active @endif"
                        href="{{ route('produits.index') }}">
                        <i class="bx bxs-dashboard"></i> Produits
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*produits*')) active @endif"
                        href="{{ route('commandes.index') }}">
                        <i class="mdi mdi-cart-outline"></i> Commandes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*produits*')) active @endif"
                        href="{{ route('admin.livraison') }}">
                        <i class="mdi mdi-truck-minus"></i> Livraison
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*fournisseurs*')) active @endif"
                        href="{{ route('fournisseurs.index') }}">
                        <i class="mdi mdi-book-settings-outline"></i> Fournisseurs
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasRole('ROLE_ACHAT'))
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*materiels*')) active @endif"
                        href="{{ route('materiel.index') }}">
                        <i class="mdi mdi-database-settings-outline"></i> Liste de matériel
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*achats*')) active @endif"
                        href="{{ route('achats.index') }}">
                        <i class="mdi mdi-dolly"></i> Achats
                    </a>
                </li>
            @endif
            @if(Auth::user()->hasRole('ROLE_ASSISTANT'))
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*courriers/arrivee*')) active @endif"
                        href="{{ route('courriers.index', 'arrivee')}}">
                        <i class="mdi mdi-email-open-outline"></i> Courriers arrivées
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*courriers/depart*')) active @endif"
                        href="{{ route('courriers.index', 'depart')}}">
                        <i class="mdi  mdi-email-outline"></i> Courriers départs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*clients*')) active @endif"
                        href="{{ route('clients.index') }}">
                        <i class="ri-customer-service-line"></i> Clients
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*fournisseurs*')) active @endif"
                        href="{{ route('fournisseurs.index') }}">
                        <i class="mdi mdi-book-settings-outline"></i> Fournisseurs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->is('*materiel*')) active @endif"
                        href="{{ route('materiel.index') }}">
                        <i class="mdi mdi-database-settings-outline"></i> Liste de matériel
                    </a>
                </li>
            @endif --}}
            {{-- <li class="nav-item">
                <a class="nav-link menu-link " href="">
                    <i class="mdi mdi-layers"></i> <span data-key="t-authentication">Demande d'achat</span>
                </a>
            </li> --}}

        </ul>
    </div>
    <!-- Sidebar -->
</div>