@php
    $activeUfr = str_contains(request()->path(), 'departement') ||  str_contains(request()->path(), 'filiere') || str_contains(request()->path(), 'class')
@endphp
<div id="scrollbar">
    <div class="container-fluid">
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <i class="ri-dashboard-2-line"></i>  <span data-key="t-dashboards">Tableau de bord</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('lettres-mission.index') ? 'active' : ''  }}"
                    href="{{ route('lettres-mission.index') }}">
                    <i class="mdi mdi-file-document-outline"></i> <span data-key="t-authentication">Lettre de mission</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('programmation.index') ? 'active' : ''  }}"
                    href="{{ route('programmation.index')  }}">
                    <i class="mdi mdi-calendar-clock"></i>  <span data-key="t-authentication">Programmation</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ Route::is('programmation.evaluations') ? 'active' : ''  }}"
                    href="{{ route('programmation.evaluations')  }}">
                    <i class="mdi mdi-file-check"></i>  <span data-key="t-authentication">Évaluation</span>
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
                <a class="nav-link menu-link {{str_contains(request()->path(), 'enseignant') ? 'active' : '' }}" href="{{route('enseignants.index')}}" role="button" aria-expanded="false"
                    aria-controls="sidebarDashboards">
                    <i class="bx bx-task"></i> <span>
                        Enseignants
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#sidebarMultilevel" data-bs-toggle="collapse"
                    role="button" aria-expanded="{{ $activeUfr ? 'true' : 'false' }}" aria-controls="sidebarMultilevel">
                    <i class="ri-stack-line"></i> <span data-key="t-multi-level">Mon UFR</span>
                </a>
                <div class="collapse {{ $activeUfr ? 'show' : '' }} menu-dropdown" id="sidebarMultilevel">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('departements.index') }}" class="nav-link {{ str_contains(request()->path(), 'departement') ? 'active' : '' }}" data-key="t-level-1.1">Départements</a>
                        </li>
                    </ul>
                </div>

                <div class="collapse {{ $activeUfr ? 'show' : '' }} menu-dropdown" id="sidebarMultilevel">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('filieres.index') }}" class="nav-link {{ str_contains(request()->path(), 'filiere') ? 'active' : '' }}" data-key="t-level-1.1">Filières</a>
                        </li>
                    </ul>
                </div>

                <div class="collapse {{ $activeUfr ? 'show' : '' }} menu-dropdown" id="sidebarMultilevel">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('classes.index') }}" class="nav-link {{ str_contains(request()->path(), 'class') ? 'active' : '' }}" data-key="t-level-1.1">Classes</a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
    <!-- Sidebar -->
</div>