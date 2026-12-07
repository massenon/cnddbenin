<aside class="app-menubar" id="appMenubar">
  <div class="app-navbar-brand">
    <a class="navbar-brand-logo" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('admin_assets/assets/images/logo.png') }}" alt="CNDD ONG" width="70" height="45"> <strong>CNDD ONG</strong>
    </a>
  </div>

  <nav class="app-navbar" data-simplebar>
    <ul class="menubar">
      <!-- DASHBOARD -->
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.dashboard') }}">
          <i class="fi fi-rr-apps"></i>
          <span class="menu-label">Vue d'ensemble</span>
        </a>
      </li>

      <!-- MODULE 1 & 2 : IMPACT -->
      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-form"></i>
          <span class="menu-label">Projets & Partenaires</span>
        </a>
        <ul class="menu-inner">
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.partners.index') }}"><span class="menu-label">Partenaires</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.projects.categories') }}"><span class="menu-label">Catégories Projets</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.projects.index') }}"><span class="menu-label">Liste des Projets</span></a></li>
        </ul>
      </li>

      <!-- SITE WEB -->
      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-browser"></i>
          <span class="menu-label">Site Web Vitrine</span>
        </a>
        <ul class="menu-inner">
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.domains.index') }}"><span class="menu-label">Domaines d'intervention</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.objectives.index') }}"><span class="menu-label">Objectifs Spécifiques</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.sliders.index') }}"><span class="menu-label">Sliders (Hero)</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.pages.index') }}"><span class="menu-label">Pages Statiques</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.faqs.index') }}"><span class="menu-label">Foire aux questions</span></a></li>
        </ul>
      </li>

      <!-- MODULE 3 : OPÉRATIONS -->
      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-backpack"></i>
          <span class="menu-label">Missions & Ateliers</span>
        </a>
        <ul class="menu-inner">
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.workshops.index') }}"><span class="menu-label">Ateliers & Événements</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.missions.orders') }}"><span class="menu-label">Ordres de Mission</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.missions.reports') }}"><span class="menu-label">Rapports de Missions</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.galleries.index') }}"><span class="menu-label">Galeries Photos</span></a></li>
        </ul>
      </li>

      @if(auth()->user()->hasRole('admin', 'manager'))
      <!-- MODULE 4, 6, 7 : RH -->
      <li class="menu-heading"><span class="menu-label">Gestion RH</span></li>
      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-users"></i>
          <span class="menu-label">Staff & Contrats</span>
        </a>
        <ul class="menu-inner">
         <li class="menu-item"><a class="menu-link" href="{{ route('admin.branches.index') }}"><span class="menu-label">Branches / Sites</span></a></li>
         <li class="menu-item"><a class="menu-link" href="{{ route('admin.departments.index') }}"><span class="menu-label">Départements</span></a></li>
         <li class="menu-item"><a class="menu-link" href="{{ route('admin.designations.index') }}"><span class="menu-label">Postes (Designations)</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.staff.index') }}"><span class="menu-label">Liste du Staff</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.performance.index') }}"><span class="menu-label">Performance du Staff</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.contracts.index') }}"><span class="menu-label">Contrats Employés</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.leaves.index') }}"><span class="menu-label">Congés (Leaves)</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.resignations.index') }}"><span class="menu-label">Démissions / Fins de contrat</span></a></li>
        </ul>
      </li>

      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-user-add"></i>
          <span class="menu-label">Recrutement</span>
        </a>
        <ul class="menu-inner">
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.jobs.index') }}"><span class="menu-label">Offres d'emploi</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.candidates.index') }}"><span class="menu-label">Liste des Candidats</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.interviews.index') }}"><span class="menu-label">Entretiens</span></a></li>
        </ul>
      </li>
      @endif

      <!-- MODULE 5 : VOLONTAIRES -->
      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-heart"></i>
          <span class="menu-label">Volontariat</span>
        </a>
        <ul class="menu-inner">
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.volunteers.index') }}"><span class="menu-label">Liste Volontaires</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.volunteers.missions') }}"><span class="menu-label">Missions attribuées</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.trainings.index') }}"><span class="menu-label">Formations</span></a></li>
        </ul>
      </li>

      <!-- MODULE 9, 12 : LOGISTIQUE -->
      <li class="menu-heading"><span class="menu-label">Administration</span></li>
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.resources.index') }}">
          <i class="fi fi-rr-box"></i>
          <span class="menu-label">Matériels & Stock</span>
        </a>
        @if(auth()->user()->hasRole('admin', 'manager'))
        <a class="menu-link" href="{{ route('admin.documents.index') }}">
          <i class="fi fi-rr-folder"></i>
          <span class="menu-label">Documents Admin</span>
        </a>
        @endif
      </li>
    
      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-video-camera"></i>
          <span class="menu-label">Réunions & Zoom</span>
        </a>
        <ul class="menu-inner">
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.rooms.index') }}"><span class="menu-label">Salles de réunion</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.meetings.index') }}"><span class="menu-label">Liste des Meetings</span></a></li>
        </ul>
      </li>

      <!-- MODULE 10, 11, 14 : COMMUNICATION -->
      <li class="menu-heading"><span class="menu-label">Communication</span></li>
      <li class="menu-item menu-arrow">
        <a class="menu-link" href="javascript:void(0);" role="button">
          <i class="fi fi-rr-document"></i>
          <span class="menu-label">Actualités (Blog)</span>
        </a>
        <ul class="menu-inner">
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.posts.categories') }}"><span class="menu-label">Categorie des Actualités</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.posts.index') }}"><span class="menu-label">Liste des Actualités</span></a></li>
          <li class="menu-item"><a class="menu-link" href="{{ route('admin.comments.index') }}"><span class="menu-label">Commentaires Actualités</span></a></li>
        </ul>
      </li>

      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.events.index') }}">
          <i class="fi fi-rr-calendar"></i>
          <span class="menu-label">Webinars & Events</span>
        </a>
      </li>
      @if(auth()->user()->hasRole('admin', 'manager'))
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.contact.index') }}">
          <i class="fi fi-rr-comment-alt"></i>
          <span class="menu-label">Messages de contact</span>
        </a>
      </li>
      @endif
      @if(auth()->user()->hasRole('admin', 'manager'))
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.newsletter.index') }}">
          <i class="fi fi-rr-envelope"></i>
          <span class="menu-label">Newsletter</span>
        </a>
      </li>
      @endif
      @if(auth()->user()->hasRole('admin', 'manager'))
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.donations.index') }}">
          <i class="fi fi-rr-hand-holding-heart"></i>
          <span class="menu-label">Donations</span>
        </a>
      </li>
      @endif

      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.testimonials.index') }}">
          <i class="fi fi-rr-star"></i>
          <span class="menu-label">Témoignages & Avis</span>
        </a>
      </li>

      <!-- CONFIG & SYSTÈME (administrateurs) -->
      @if(auth()->user()->hasRole('admin'))
      <li class="menu-heading"><span class="menu-label">Système</span></li>
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.users.index') }}">
          <i class="fi fi-rr-user-gear"></i>
          <span class="menu-label">Utilisateurs & rôles</span>
        </a>
      </li>
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.audit.index') }}">
          <i class="fi fi-rr-time-past"></i>
          <span class="menu-label">Journal d'audit</span>
        </a>
      </li>
      <li class="menu-item">
        <a class="menu-link" href="{{ route('admin.settings.index') }}">
          <i class="fi fi-rr-settings-sliders"></i>
          <span class="menu-label">Paramètres Généraux</span>
        </a>
      </li>
      @endif

    </ul>
  </nav>
  <!-- LOGOUT -->
  <div class="app-footer">
    <form id="logout-form-sidebar" action="{{ route('admin.logout') }}" method="POST" style="display: none;">@csrf</form>
    <a href="javascript:void(0);" class="btn btn-outline-light waves-effect btn-shadow btn-app-nav w-100" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
        <i class="fi fi-rs-exit text-primary"></i>
        <span class="nav-text">Déconnexion</span>
    </a>
    </div>
</aside>