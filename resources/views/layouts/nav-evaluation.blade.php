<div id="scrollbar">
    <div class="container-fluid">
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>

            <li class="nav-item">
                <a class="nav-link menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Tableau de bord</span>
                </a>
            </li>
            @if(Auth::user()->hasRole('ROLE_PRODUCTION'))
            <li class="nav-item">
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
                <a class="nav-link menu-link {{ (request()->is('livraisons*')) ? 'active' : ''  }}"
                    href="{{ route('livraisons.index')  }}">
                    <i class="mdi mdi-truck-minus"></i> <span data-key="t-authentication">Livraison</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link @if (request()->is('*materiel*')) active @endif"
                    href="{{ route('materiel.index') }}">
                    <i class="mdi mdi-database-settings-outline"></i> Liste de matériel
                </a>
            </li>

            @endif
            @if(Auth::user()->hasRole('ROLE_COMMERCIAL'))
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
                <a class="nav-link menu-link @if (request()->is('*commandes*')) active @endif"
                    href="{{ route('commandes.index') }}">
                    <i class="mdi mdi-cart-outline"></i> Commandes
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link @if (request()->is('admin/livraison*')) active @endif"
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
            @endif
            <li class="nav-item">
                <a href="{{ route('defauts.index') }}"
                    class="nav-link {{ request()->routeIs('defauts.index') ? 'active text-primary fw-bold' : '' }}"
                    data-key="t-nestable-list">
                    <i class="mdi mdi-form-select {{ request()->routeIs('defauts.index') ? 'text-primary' : '' }}"></i>
                    Formulaire d'évaluation des enseignements
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('evaluations.afficher') }}"
                    class="nav-link {{ request()->routeIs('evaluations.afficher') ? 'active text-primary fw-bold' : '' }}"
                    data-key="t-nestable-list">
                    <i
                        class="mdi mdi-eye-outline {{ request()->routeIs('evaluations.afficher') ? 'text-primary' : '' }}"></i>
                    Voir
                </a>
            </li>

        </ul>
    </div>
</div>
