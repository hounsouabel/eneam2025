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
                <a class="nav-link menu-link {{ (request()->is('*presence*')) ? 'active' : ''  }}" href="{{ route('contrats.index') }}">
                    <i class="mdi mdi-file-document-outline"></i> <span data-key="t-authentication">Contrat</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link {{ (request()->is('*presence*')) ? 'active' : ''  }}" href="{{ route('contrats.show') }}">
                    <i class="mdi mdi-printer-outline"></i> <span data-key="t-authentication">Imprimer contrat</span>
                </a>
            </li>
            

        </ul>
    </div>
    <!-- Sidebar -->
</div>