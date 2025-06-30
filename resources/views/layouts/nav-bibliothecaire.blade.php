<div id="scrollbar">
    <div class="container-fluid">

        <div id="two-column-menu">
        </div>
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title"><span data-key="t-menu">Menu</span></li>
            <li class="nav-item">
                <a class="nav-link menu-link " href={{route('memoires.index')}}>
                    <i class="mdi mdi-book-open-blank-variant"></i> <span data-key="t-dashboards">Mémoires</span>
                </a>
                <a class="nav-link menu-link " href={{route('memoires.soutenus')}}>
                    <i class="mdi mdi-book-edit-outline"></i> <span data-key="t-dashboards">Mémoires à valider</span>
                </a>
            </li>
            <li class="text-center fs-1 text-primary" style="position: absolute;bottom: 70px;left: 7rem">
                <span class="mdi mdi-feather"></span>
            </li>
        </ul>
    </div>
    <!-- Sidebar -->
</div>