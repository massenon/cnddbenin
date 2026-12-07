<div class="app-sidebar-end">
  <ul class="sidebar-list">
    <!-- 1. Ateliers -->
    <li>
      <a href="{{ route('admin.workshops.index') }}" title="Gestion des Ateliers">
        <div class="avatar avatar-sm bg-warning shadow-sharp-warning rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-diploma"></i>
        </div>
        <span class="text-dark small">Ateliers</span>
      </a>
    </li>

    <!-- 2. Meetings -->
    <li>
      <a href="{{ route('admin.meetings.index') }}" title="Réunions & Zoom">
        <div class="avatar avatar-sm bg-info shadow-sharp-info rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-video-camera"></i>
        </div>
        <span class="text-dark small">Meetings</span>
      </a>
    </li>

    <!-- 3. Projets -->
    <li>
      <a href="{{ route('admin.projects.index') }}" title="Liste des Projets">
        <div class="avatar avatar-sm bg-success shadow-sharp-success rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-form"></i>
        </div>
        <span class="text-dark small">Projets</span>
      </a>
    </li>

    <!-- 4. Personnel (Staff) -->
    @if(auth()->user()->hasRole('admin', 'manager'))
    <li>
      <a href="{{ route('admin.staff.index') }}" title="Gestion du Personnel">
        <div class="avatar avatar-sm bg-gray shadow-sharp-gray rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-users"></i>
        </div>
        <span class="text-dark small">Staff</span>
      </a>
    </li>
    @endif

    <!-- 5. Volontaires -->
    <li>
      <a href="{{ route('admin.volunteers.index') }}" title="Liste des Volontaires">
        <div class="avatar avatar-sm bg-danger shadow-sharp-danger rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-heart"></i>
        </div>
        <span class="text-dark small">Bénévoles</span>
      </a>
    </li>

    <!-- 6. Actualités (Blog) -->
    <li>
      <a href="{{ route('admin.posts.index') }}" title="Rédiger un Article">
        <div class="avatar avatar-sm bg-info shadow-sharp-info rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-document"></i>
        </div>
        <span class="text-dark small">Blog</span>
      </a>
    </li>

    <!-- 7. Documents -->
    @if(auth()->user()->hasRole('admin', 'manager'))
    <li>
      <a href="{{ route('admin.documents.index') }}" title="Archives Documentaires">
        <div class="avatar avatar-sm bg-secondary shadow-sharp-secondary rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-folder"></i>
        </div>
        <span class="text-dark small">Docs</span>
      </a>
    </li>
    @endif

    <!-- 8. Configuration -->
    @if(auth()->user()->hasRole('admin'))
    <li>
      <a href="{{ route('admin.settings.index') }}" title="Paramètres Généraux">
        <div class="avatar avatar-sm bg-gray shadow-sharp-gray rounded-circle text-white mx-auto mb-2">
          <i class="fi fi-rr-settings"></i>
        </div>
        <span class="text-dark small">Config</span>
      </a>
    </li>
    @endif
  </ul>
</div>