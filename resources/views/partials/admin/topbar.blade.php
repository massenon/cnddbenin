<header class="app-header">
  <div class="app-header-inner">
    <button class="app-toggler" type="button" aria-label="app toggler">
      <span></span>
      <span></span>
      <span></span>
    </button>
    <div class="app-header-start d-none d-md-flex">
      <form class="d-flex align-items-center h-100 w-lg-250px w-xxl-300px position-relative" role="search" onsubmit="return false">
        <i class="fi fi-rr-search position-absolute start-0 ms-3" aria-hidden="true"></i>
        <input type="search" class="form-control rounded-5 ps-5" placeholder="Rechercher…" aria-label="Recherche globale"
               readonly data-bs-toggle="modal" data-bs-target="#searchResultsModal">
      </form>
    </div>
    <div class="app-header-end">
      <div class="px-lg-3 px-2 ps-0 d-flex align-items-center">
        <div class="dropdown">
          <button class="btn btn-icon btn-action-gray rounded-circle waves-effect waves-light position-relative" id="ld-theme" type="button" data-bs-auto-close="outside" aria-expanded="false" data-bs-toggle="dropdown">
            <i class="fi fi-rr-brightness scale-1x theme-icon-active"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="light">
                <i class="fi fi-rr-brightness scale-1x"></i> Clair
              </button>
            </li>
            <li>
              <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="dark">
                <i class="fi fi-rr-moon scale-1x"></i> Sombre
              </button>
            </li>
            <li>
              <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="auto">
                <i class="fi fi-br-circle-half-stroke scale-1x"></i> Auto
              </button>
            </li>
          </ul>
        </div>
      </div>
      <div class="vr my-3"></div>
      <div class="d-flex align-items-center gap-sm-2 gap-0 px-lg-4 px-sm-2 px-1">
        @if(auth()->user()?->hasRole('admin', 'manager'))
        <a href="{{ route('admin.contact.index') }}" class="btn btn-icon btn-action-gray rounded-circle waves-effect waves-light position-relative" title="Messages de contact" aria-label="Messages de contact">
          <i class="fi fi-rr-envelope"></i>
        </a>
        @endif
        <div class="dropdown text-end">
          <button type="button" class="btn btn-icon btn-action-gray rounded-circle waves-effect waves-light" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="true">
            <i class="fi fi-rr-bell"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-lg-end p-0 w-300px mt-2">
            <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center">
              <h6 class="mb-0">Notifications <span class="badge badge-sm rounded-pill bg-primary ms-2">0</span></h6>
              <i class="bi bi-x-lg cursor-pointer"></i>
            </div>
            <div class="p-2" style="height: 300px;" data-simplebar>
              <ul class="list-group list-group-hover list-group-smooth list-group-unlined">
                                <li class="text-center py-5 text-muted small">Aucune nouvelle notification</li>
              </ul>
            </div>
          </div>
        </div>
        <a href="{{ route('admin.meetings.index') }}" class="btn btn-icon btn-action-gray rounded-circle waves-effect waves-light">
          <i class="fi fi-rr-calendar"></i>
        </a>
      </div>
      <div class="vr my-3"></div>
      <div class="dropdown text-end ms-sm-3 ms-2 ms-lg-4">
        <a href="#" class="d-flex align-items-center py-2" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="true">
          <div class="text-end me-2 d-none d-lg-inline-block">
            <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
            <small class="text-body d-block lh-sm">
              <i class="fi fi-rr-angle-down text-3xs me-1"></i> {{ strtoupper(auth()->user()->role) }}
            </small>
          </div>
          <div class="avatar avatar-sm rounded-circle avatar-status-success">
            <img src="{{ auth()->user()->teamMember?->photo ? asset('storage/'.auth()->user()->teamMember->photo) : asset('admin_assets/assets/images/avatar/avatar.png') }}" alt="User">
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end w-225px mt-1">
          <li class="d-flex align-items-center p-2">
            <div class="avatar avatar-sm rounded-circle">
              <img src="{{ auth()->user()->teamMember?->photo ? asset('storage/'.auth()->user()->teamMember->photo) : asset('admin_assets/assets/images/avatar/avatar.png') }}" alt="User">
            </div>
            <div class="ms-2">
              <div class="fw-bold text-dark">{{ auth()->user()->name }} </div>
              <small class="text-body d-block lh-sm">{{ auth()->user()->email }}</small>
            </div>
          </li>
          <li><div class="dropdown-divider my-1"></div></li>
          <li>
            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.profile') }}">
              <i class="fi fi-rr-user scale-1x"></i> Mon Profil
            </a>
          </li>
          @if(auth()->user()->hasRole('admin'))
          <li>
            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.settings.index') }}">
              <i class="fi fi-rr-settings scale-1x"></i> Paramètres
            </a>
          </li>
          @endif
          <li>
            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.lock') }}">
              <i class="fi fi-rr-lock scale-1x"></i> Verrouiller
            </a>
          </li>
          <li><div class="dropdown-divider my-1"></div></li>
          <li>
                        <form id="logout-form-top" action="{{ route('admin.logout') }}" method="POST" style="display: none;">@csrf</form>
            <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form-top').submit();">
              <i class="fi fi-sr-exit scale-1x"></i> Déconnexion
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</header>