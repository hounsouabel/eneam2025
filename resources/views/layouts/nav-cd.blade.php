<div id="scrollbar">
    <div class="container-fluid">
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ request()->is('admin') ? 'active' : '' }}" href="{{route('dashboard')}}">
                    <i class="mdi mdi-speedometer"></i> <span data-key="t-dashboards">Tableau de bord</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link" href="#sidebarMultilevel" data-bs-toggle="collapse"
                    role="button" aria-expanded="{{ (str_contains(request()->path(), 'filiere') or str_contains(request()->path(), 'classe') ) ? 'true' : 'false' }}" aria-controls="sidebarMultilevel">
                    <i class="ri-stack-line"></i> <span data-key="t-multi-level">Mon département</span>
                </a>

                <div class="collapse {{ (str_contains(request()->path(), 'filiere') or str_contains(request()->path(), 'classe') ) ? 'show' : '' }} menu-dropdown" id="sidebarMultilevel">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item ">
                            <a href="{{ route('filieres.index') }}" class="nav-link {{ str_contains(request()->path(), 'filiere') ? 'active' : '' }}" data-key="t-level-1.1">Filières</a>
                        </li>
                    </ul>
                </div>

                <div class="collapse {{ (str_contains(request()->path(), 'filiere') or str_contains(request()->path(), 'classe') ) ? 'show' : '' }}  menu-dropdown" id="sidebarMultilevel">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('classes.index') }}" class="nav-link {{ str_contains(request()->path(), 'classe') ? 'active' : '' }}" data-key="t-level-1.1">Classes</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('cours_.index') ? 'active' : '' }}" href="{{ route('cours_.index') }}">
                    <i class="mdi mdi-table-edit"></i> <span data-key="t-authentication">Tables de spécifications</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('cours_.transmettre') ? 'active' : '' }}" href="{{ route('cours_.transmettre') }}">
                    <i class="mdi mdi-transfer-right"></i> <span data-key="t-authentication">Transféré les TS</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('cahier') ? 'active' : '' }}" href="{{ route('cahier') }}">
                    <i class="mdi mdi-book-open-page-variant"></i> <span data-key="t-authentication">Cahiers</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('cahier.show') ? 'active' : '' }}" href="{{ route('cahier.show') }}">
                    <i class="mdi mdi-chart-line"></i> <span data-key="t-authentication">Nos cours</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('responsable.index') ? 'active' : '' }}" href="{{ route('responsable.index') }}">
                    <i class="mdi mdi-account-star"></i> <span data-key="t-authentication">Nommer un responsable</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('enseignants.index') ? 'active' : '' }}" href="{{route('enseignants.index')}}" role="button" aria-expanded="false"
                    aria-controls="sidebarDashboards">
                    <i class="mdi mdi-account-tie"></i> <span>
                        Enseignants
                    </span>
                </a>
            </li>
            <!-- -->
            <li class="nav-item">
                <a class="nav-link menu-link" href="#sidebarSoutenance" data-bs-toggle="collapse"
                    role="button" aria-expanded="{{ (str_contains(request()->path(), 'jury') or str_contains(request()->path(), 'soutenance') ) ? 'true' : 'false' }}" aria-controls="sidebarSoutenance">
                    <i class="ri-stack-line"></i> <span data-key="t-multi-level">Gestion des soutenances</span>
                </a>

                <div class="collapse {{ (str_contains(request()->path(), 'filiere') or str_contains(request()->path(), 'classe') ) ? 'show' : '' }} menu-dropdown" id="sidebarSoutenance">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item ">
                            <a href="{{ route('attribution.index') }}" class="nav-link {{ str_contains(request()->path(), 'attribution') ? 'active' : '' }}" data-key="t-level-1.1">Encadreurs</a>
                        </li>
                        <li class="nav-item ">
                            <a href="{{ route('jurys.index') }}" class="nav-link {{ str_contains(request()->path(), 'jury') ? 'active' : '' }}" data-key="t-level-1.1">Jurys</a>
                        </li>
                        <li class="nav-item ">
                            <a href="{{ route('soutenances.index') }}" class="nav-link {{ str_contains(request()->path(), 'jury') ? 'active' : '' }}" data-key="t-level-1.1">Soutenances</a>
                        </li>
                    </ul>
                </div>
            </li>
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
        </ul>
    </div>
    <!-- Sidebar -->
</div>