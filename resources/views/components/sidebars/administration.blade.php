<li class="nav-item">
    <a class="nav-link menu-link" href="#sidebarAdministration" data-bs-toggle="collapse" role="button"
       aria-expanded="false" aria-controls="sidebarAdministration">
       <i class="mdi mdi-sitemap fs-3"></i>  <span data-key="t-advance-ui">Planification Soutenances</span>
    </a>
    <div class="collapse menu-dropdown" id="sidebarAdministration">
        <ul class="nav nav-sm flex-column">
            <li class="nav-item">
                <a href="{{ route('binomes.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Jurys</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('projets.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Encadreurs Attr.</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('memoires.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Planning</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('memoires.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Convocations</a>
            </li>
        </ul>
    </div>
</li>