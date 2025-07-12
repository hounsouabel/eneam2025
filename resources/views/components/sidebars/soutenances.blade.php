<li class="nav-item">
    <a class="nav-link menu-link" href="#sidebarSoutenance" data-bs-toggle="collapse" role="button"
       aria-expanded="false" aria-controls="sidebarSoutenance">
       <i class="mdi mdi-presentation fs-3"></i>  <span data-key="t-advance-ui">Soutenances </span>
    </a>
    <div class="collapse menu-dropdown" id="sidebarSoutenance">
        <ul class="nav nav-sm flex-column">
            <li class="nav-item">
                <a href="{{ route('binomes.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Mon Planning</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('projets.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">PVs</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('memoires.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Convocations</a>
            </li>
            
        </ul>
    </div>
</li>