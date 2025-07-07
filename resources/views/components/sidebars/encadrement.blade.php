<li class="nav-item">
    <a class="nav-link menu-link" href="#sidebarEncadrement" data-bs-toggle="collapse" role="button"
       aria-expanded="false" aria-controls="sidebarEncadrement">
       <i class="mdi mdi-human-queue fs-3"></i>  <span data-key="t-advance-ui">Encadrement</span>
    </a>
    <div class="collapse menu-dropdown" id="sidebarEncadrement">
        <ul class="nav nav-sm flex-column">
            <li class="nav-item">
                <a href="{{ route('encadrement-mesEtudiants') }}" class="nav-link"
                   data-key="t-sweet-alerts">Mes Étudiants</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('projets.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">PFE</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('memoires.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Mémoires</a>
            </li>
            
        </ul>
    </div>
</li>