<div id="scrollbar">
    <div class="container-fluid">

        <div id="two-column-menu"></div>

        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>

            <li class="nav-item">
                <a class="nav-link menu-link">
                    <i class="mdi mdi-speedometer"></i>
                    <span data-key="t-dashboards">Tableau de bord</span>
                </a>
            </li>

            <li class="nav-item">
                @php
                    $route = 'defauts.index';
                @endphp

                <a href="{{ route($route) }}"
                    class="nav-link {{ request()->routeIs($route) ? 'active text-primary fw-bold' : '' }}"
                    data-key="t-nestable-list">
                    <i class="mdi mdi-form-select {{ request()->routeIs($route) ? 'text-primary' : '' }}"></i>
                    <span data-key="t-dashboards">Formulaire d'évaluation des enseignements</span>
                </a>
            </li>

            <li class="nav-item">
                @php
                    $route = 'evaluations.afficher';
                @endphp

                <a href="{{ route($route) }}"
                    class="nav-link {{ request()->routeIs($route) ? 'active text-primary fw-bold' : '' }}"
                    data-key="t-nestable-list">
                    <i class="mdi mdi-eye-outline {{ request()->routeIs($route) ? 'text-primary' : '' }}"></i>
                    <span data-key="t-dashboards">Résultats d'évaluation</span>
                </a>
            </li>

            <li class="nav-item">
                @php
                    $route = 'evaluations.enseignant.detail';
                @endphp

                <a href="{{ route($route) }}"
                    class="nav-link {{ request()->routeIs($route) ? 'active text-primary fw-bold' : '' }}"
                    data-key="t-nestable-list">
                    <i
                        class="mdi mdi-account-search-outline {{ request()->routeIs($route) ? 'text-primary' : '' }}"></i>
                    <span data-key="t-dashboards">Voir enseignant</span>
                </a>
            </li>

            <li class="nav-item">
                @php
                    $route = 'evaluations.enseignants';
                @endphp

                <a href="{{ route($route) }}"
                    class="nav-link {{ request()->routeIs($route) ? 'active text-primary fw-bold' : '' }}"
                    data-key="t-nestable-list">
                    <i class="mdi mdi-account-tie {{ request()->routeIs($route) ? 'text-primary' : '' }}"></i>
                    <span data-key="t-dashboards">Liste des enseignants</span>
                </a>
            </li>

        </ul>
    </div>
</div>
