<!-- Pour le Chef Département -->
<li class="nav-item">
    <a class="nav-link menu-link" href="#sidebarSoutenances" data-bs-toggle="collapse" role="button"
       aria-expanded="false" aria-controls="sidebarSoutenances">
       <i class="mdi mdi-school-outline fs-3"></i>  <span data-key="t-advance-ui">Gestion des soutenances </span>
    </a>
    <div class="collapse menu-dropdown" id="sidebarSoutenances">
        <ul class="nav nav-sm flex-column">
            <li class="nav-item">
                <a href="{{ route('binomes.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Binômes</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('projets.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">PFE</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('memoires.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Mémoires</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('jurys.index') }}" class="nav-link"
                   data-key="t-nestable-list">Jurys</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('soutenances.index') }}" class="nav-link"
                   data-key="t-nestable-list">Soutenances</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('stages.index') }}" class="nav-link"
                   data-key="t-nestable-list">Stages</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('entreprises.index') }}" class="nav-link"
                   data-key="t-nestable-list">Entreprises</a>
            </li>
        </ul>
    </div>
</li>