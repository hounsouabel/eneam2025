<div id="scrollbar">
    <div class="container-fluid">
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Tableau de bord</span>
                </a>
            </li>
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
                        <a class="nav-link menu-link {{ request()->is('*reclamations*') ? 'active' : '' }}" href="#sidebarGestionReclamations" data-bs-toggle="collapse" role="button"
                            aria-expanded="{{ request()->is('*reclamations*') ? 'true' : 'false' }}" aria-controls="sidebarGestionReclamations">
                            <i class="mdi mdi-file-document-edit-outline"></i> <span data-key="t-advance-ui">Gestion des réclamations</span>
                        </a>
                        <div class="collapse menu-dropdown {{ request()->is('*reclamations*') ? 'show' : '' }}" id="sidebarGestionReclamations">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ request()->is('*reclamations/formulaires*') ? 'active' : '' }}" href="{{ route('reclamations.formulaires.index') }}">
                                        <i class="mdi mdi-form-select"></i>
                                        <span data-key="t-nestable-list">Réclamations</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->is('*deliberations*') ? 'active' : '' }}" href="#sidebarGestionDeliberation" data-bs-toggle="collapse"
                            role="button" aria-expanded="{{ request()->is('*deliberations*') ? 'true' : 'false' }}" aria-controls="sidebarGestionDeliberation">
                            <i class="mdi mdi-television-guide"></i> <span data-key="t-advance-ui">Gestion des
                                délibérations</span>
                        </a>
                        <div class="collapse menu-dropdown {{ request()->is('*deliberations*') ? 'show' : '' }}" id="sidebarGestionDeliberation">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('deliberations.index') }}" class="nav-link {{ request()->routeIs('deliberations.index') ? 'active' : '' }}"
                                        data-key="t-nestable-list"><i class="mdi mdi-gavel"></i> Liste des délibérations</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('deliberations.create') }}" class="nav-link {{ request()->routeIs('deliberations.create') ? 'active' : '' }}"
                                        data-key="t-nestable-list"><i class="mdi mdi-plus-circle"></i> Nouvelle délibération</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('deliberations.import-multiple') }}" class="nav-link {{ request()->routeIs('deliberations.import-multiple') ? 'active' : '' }}"
                                        data-key="t-nestable-list"><i class="mdi mdi-upload-multiple"></i> Import multiple</a>
                                </li>
                            </ul>
                        </div>
                    </li>

        </ul>
    </div>
    <!-- Sidebar -->
</div>