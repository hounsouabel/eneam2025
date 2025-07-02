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
