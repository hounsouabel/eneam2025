<li class="nav-item">
    <a class="nav-link menu-link" href="#sidebarUtiliateur" data-bs-toggle="collapse" role="button"
       aria-expanded="false" aria-controls="sidebarUtiliateur">
        <i class="mdi mdi-account-outline"></i> <span data-key="t-advance-ui">Utilisateurs </span>
    </a>
    <div class="collapse menu-dropdown" id="sidebarUtiliateur">
        <ul class="nav nav-sm flex-column">
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link"
                   data-key="t-sweet-alerts">Liste utilisateurs</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('roles.index') }}" class="nav-link"
                   data-key="t-nestable-list">Roles</a>
            </li>
            
            
        </ul>
    </div>
</li>