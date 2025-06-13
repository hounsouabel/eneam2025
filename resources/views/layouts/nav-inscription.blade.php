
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
                            <a class="nav-link menu-link" href="#sidebarPresences" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarPresences">
                                <i class="ri-group-line"></i> <span data-key="t-presences">Gestion de suivi des
                                    présences</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarPresences">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('presences.index') }}" class="nav-link"
                                            data-key="t-liste-presences">
                                            Liste des présences
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('qrCode.form') }}" class="nav-link"
                                            data-key="t-liste-presences">
                                            Générer Qr Code
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarPresences" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarPresences">
                                <i class="ri-group-line"></i> <span data-key="t-presences">Gestion des Etudiants</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarPresences">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.etudiants.index') }}" class="nav-link"
                                            data-key="t-liste-presences">
                                            Etudiants
                                        </a>
                                    </li>
                            </div>
                        </li>
                

        </ul>
    </div>
    <!-- Sidebar -->
</div>