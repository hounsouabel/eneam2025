<div id="scrollbar">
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
            <li class="nav-item">
                <a class="nav-link menu-link " href="{{ route('cours_.index') }}">
                    <i class="mdi mdi-table-edit"></i> <span data-key="t-authentication">Tables de spécifications</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link " href="{{ route('cours_.transmettre') }}">
                    <i class="mdi mdi-upload"></i> <span data-key="t-authentication">Transféré les TS</span>
                </a>
            </li>

        </ul>
    </div>
    <!-- Sidebar -->
</div>