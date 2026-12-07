<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

// Import des contrôleurs et composants Livewire
use App\Http\Controllers\Admin\DashboardController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\LockScreen;
use App\Livewire\Admin\{
    BranchManager, DepartmentManager, DesignationManager, StaffList,
    ContractManager, LeaveManager, ResignationManager, StaffPerformanceManager,
    VolunteerManager, VolunteerMissionManager, VolunteerTrainingManager,
    ProjectCategoryManager, ProjectManager, PartnerManager, DomainManager,
    SliderManager, PageManager, WorkshopManager, GalleryManager,
    ResourceManager, MeetingRoomManager, MeetingManager,
    PostManager, PostCategoryManager, CommentManager,
    AnnouncementManager, NewsletterManager, DonationManager,
    ProfileManager, SettingsManager, UserManager, AuditLogViewer, FaqManager
};

use App\Livewire\Front\{
    Home, About, Team, Gallery, Testimonials, 
    ContactForm, ObjectivesPage,     
};
use App\Livewire\Front\Blog\{
    BlogIndex, BlogShow, 
};
use App\Livewire\Front\Project\{
    ProjectIndex, ProjectShow,
};
use App\Livewire\Front\Domain\{
    DomainIndex, DomainShow,
};
use App\Livewire\Front\EventsIndex;
use App\Livewire\Front\DocumentsPage;
use App\Livewire\Front\{JobsIndex, JobDetails};
use App\Livewire\Front\{FaqPage, StaticPage, SitemapPage};
/*
|--------------------------------------------------------------------------
| Routes Front-end (Full Livewire 3)
|--------------------------------------------------------------------------
*/


// sitemap.xml dynamique (déclaré dans robots.txt)
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.xml');
// llms.txt : présentation du site pour les assistants IA (format llmstxt.org)
Route::get('/llms.txt', [\App\Http\Controllers\LlmsController::class, 'index'])->name('llms.txt');

// Images téléversées présentes dans storage/app/public mais absentes de public/storage (voir le contrôleur).
Route::get('/storage/{path}', [\App\Http\Controllers\PublicStorageController::class, 'show'])
    ->where('path', '.*')->name('public.storage');

// Anciens liens saisis dans les diaporamas de l'accueil (sliders.btn1_link / btn2_link) : redirections
// permanentes vers les vraies pages, pour qu'aucun bouton du hero ne mène à une 404.
Route::permanentRedirect('/contact', '/contactez-nous');
Route::permanentRedirect('/donations', '/nous-soutenir');
Route::permanentRedirect('/galerie', '/mediatheque');
Route::permanentRedirect('/volontariat', '/contactez-nous');

// Désinscription de la newsletter : liens signés (GET = confirmation, POST = désabonnement).
Route::get('/newsletter/desinscription/{token}', [\App\Http\Controllers\Front\NewsletterUnsubscribeController::class, 'show'])
    ->middleware(['signed', 'throttle:20,1'])->name('front.newsletter.unsubscribe');
Route::post('/newsletter/desinscription/{token}', [\App\Http\Controllers\Front\NewsletterUnsubscribeController::class, 'confirm'])
    ->middleware(['signed', 'throttle:10,1'])->name('front.newsletter.unsubscribe.confirm');

Route::name('front.')->middleware(\App\Http\Middleware\AllowBackForwardCache::class)->group(function () {
    
    // Pages Principales
    Route::get('/', Home::class)->name('home');
    Route::get('/notre-ong', About::class)->name('about');
    Route::get('/notre-equipe', Team::class)->name('team');
    Route::get('/nos-objectifs', ObjectivesPage::class)->name('objectives');
    
    // Domaines d'intervention
    Route::get('/nos-domaines', DomainIndex::class)->name('domains.index');
    Route::get('/domaine/{slug}', DomainShow::class)->name('domains.show');
    
    // Projets
    Route::get('/nos-projets', ProjectIndex::class)->name('projects.index');
    Route::get('/projet/{slug}', ProjectShow::class)->name('projects.show');
    
    // Actualités (Blog)
    Route::get('/actualites', BlogIndex::class)->name('blog.index');
    Route::get('/actualite/{slug}', BlogShow::class)->name('blog.show');
    
    // Médiathèque & Avis
    Route::get('/mediatheque', Gallery::class)->name('gallery');
    Route::get('/avis-communautaires', Testimonials::class)->name('testimonials');

    // Contact
    Route::get('/contactez-nous', ContactForm::class)->name('contact');

    Route::get('/nous-soutenir', \App\Livewire\Front\SupportPage::class)->name('donations');

    Route::get('/evenements', EventsIndex::class)->name('events.index');

    Route::get('/rapports-activites', DocumentsPage::class)
        ->defaults('type', 'rapports')
        ->name('reports');
        
    Route::get('/documents-legaux', DocumentsPage::class)
        ->defaults('type', 'legaux')
        ->name('legal');

    Route::get('/nos-partenaires', \App\Livewire\Front\PartnerPage::class)->name('partners');

    Route::get('/recrutement', JobsIndex::class)->name('jobs.index');
    // {slug} : slug de l'offre ; l'ancien id numérique est redirigé (301) vers l'URL à slug.
    Route::get('/recrutement/offre/{slug}', JobDetails::class)->name('jobs.show');

    Route::get('/foire-aux-questions', FaqPage::class)->name('faq');
    Route::get('/p/{slug}', StaticPage::class)->name('page.show');
    Route::get('/plan-du-site', SitemapPage::class)->name('sitemap');

});

/*
|--------------------------------------------------------------------------
| Routes Administration (ERP CNDD)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // --- AUTHENTIFICATION (GUEST) ---
    Route::middleware('guest')->group(function () {
        Route::get('/connexion', Login::class)->name('login');
        Route::get('/mot-de-passe-oublie', ForgotPassword::class)->name('password.request');
    });

    // --- ESPACE SÉCURISÉ (AUTH) ---
    // Écran de verrouillage et déconnexion : accessibles même session verrouillée.
    Route::middleware('auth')->group(function () {
        Route::get('/verrouillage', LockScreen::class)->name('lock');
        Route::post('/deconnexion', function () {
            auth()->logout();
            session()->invalidate();
            session()->regenerateToken();
            return redirect()->route('admin.login');
        })->name('logout');
    });

    // Tout le reste : authentifié ET session déverrouillée (voir EnsureUnlocked).
    Route::middleware(['auth', 'unlocked'])->group(function () {
        
        // Système
        Route::get('/tableau-de-bord', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/mon-profil', ProfileManager::class)->name('profile');
        Route::get('/parametres-generaux', SettingsManager::class)->name('settings.index')->middleware('role:admin');

        // Pôle Impact & Projets
        Route::get('/projets/categories', ProjectCategoryManager::class)->name('projects.categories');
        Route::get('/projets/liste', ProjectManager::class)->name('projects.index');
        Route::get('/partenaires', PartnerManager::class)->name('partners.index');

        // Pôle Site Web & Contenu
        Route::get('/site/domaines', DomainManager::class)->name('domains.index');
        Route::get('/site/sliders', SliderManager::class)->name('sliders.index');
        Route::get('/site/pages-statiques', PageManager::class)->name('pages.index');

        // Pôle Opérations Terrain
        Route::get('/operations/ateliers', WorkshopManager::class)->name('workshops.index');
        Route::get('/operations/ordres-mission', \App\Livewire\Admin\MissionOrderManager::class)->name('missions.orders');
        Route::get('/operations/rapports-mission', \App\Livewire\Admin\MissionReportManager::class)->name('missions.reports');
        Route::get('/operations/galeries-photos', GalleryManager::class)->name('galleries.index');

        // Pôle Ressources Humaines (RH)
        Route::get('/rh/personnel', StaffList::class)->name('staff.index')->middleware('role:admin,manager');
        Route::get('/rh/branches-sites', BranchManager::class)->name('branches.index')->middleware('role:admin,manager');
        Route::get('/rh/departements', DepartmentManager::class)->name('departments.index')->middleware('role:admin,manager');
        Route::get('/rh/postes-designations', DesignationManager::class)->name('designations.index')->middleware('role:admin,manager');
        Route::get('/rh/contrats', ContractManager::class)->name('contracts.index')->middleware('role:admin,manager');
        Route::get('/rh/conges-leaves', LeaveManager::class)->name('leaves.index')->middleware('role:admin,manager');
        Route::get('/rh/demissions-fins', ResignationManager::class)->name('resignations.index')->middleware('role:admin,manager');
        Route::get('/rh/performance', StaffPerformanceManager::class)->name('performance.index')->middleware('role:admin,manager');

        // Pôle Recrutement
        Route::get('/recrutement/offres', \App\Livewire\Admin\JobPostManager::class)->name('jobs.index')->middleware('role:admin,manager');
        Route::get('/recrutement/candidats', \App\Livewire\Admin\CandidateList::class)->name('candidates.index')->middleware('role:admin,manager');
        Route::get('/recrutement/entretiens', \App\Livewire\Admin\InterviewManager::class)->name('interviews.index')->middleware('role:admin,manager');

        // Pôle Volontariat
        Route::get('/volontariat/liste', VolunteerManager::class)->name('volunteers.index');
        Route::get('/volontariat/missions-attribuees', VolunteerMissionManager::class)->name('volunteers.missions');
        Route::get('/volontariat/formations', VolunteerTrainingManager::class)->name('trainings.index');

        // Pôle Logistique & Coordination
        Route::get('/logistique/inventaire-stock', ResourceManager::class)->name('resources.index');
        Route::get('/coordination/salles-reunion', MeetingRoomManager::class)->name('rooms.index');
        Route::get('/coordination/liste-meetings', MeetingManager::class)->name('meetings.index');

        // Pôle Communication & Marketing
        Route::get('/comm/actualites-blog', PostManager::class)->name('posts.index');
        Route::get('/comm/categories-blog', PostCategoryManager::class)->name('posts.categories');
        Route::get('/comm/commentaires', CommentManager::class)->name('comments.index');
        Route::get('/comm/evenements-webinaires', \App\Livewire\Admin\EventManager::class)->name('events.index');
        Route::get('/comm/annonces-masse', AnnouncementManager::class)->name('announcements.index')->middleware('role:admin,manager');
        Route::get('/comm/messages-contact', \App\Livewire\Admin\ContactMessageManager::class)->name('contact.index')->middleware('role:admin,manager');
        Route::get('/comm/newsletter', NewsletterManager::class)->name('newsletter.index')->middleware('role:admin,manager');
        Route::get('/comm/donations', DonationManager::class)->name('donations.index')->middleware('role:admin,manager');

        Route::get('/documents-administratifs', \App\Livewire\Admin\DocumentManager::class)->name('documents.index')->middleware('role:admin,manager');

        Route::get('/avis-communautaires', \App\Livewire\Admin\TestimonialManager::class)->name('testimonials.index');

        Route::get('/site/objectifs-specifiques', \App\Livewire\Admin\ObjectiveManager::class)->name('objectives.index');

        // Fichiers sensibles (CV, contrats, démissions, ordres de mission...) : téléchargement authentifié
        Route::get('/fichiers-prives/{path}', [\App\Http\Controllers\Admin\PrivateFileController::class, 'show'])
            ->where('path', '.*')
            ->name('files.private');

        // Administration du système (réservé aux administrateurs)
        Route::get('/utilisateurs', UserManager::class)->name('users.index')->middleware('role:admin');
        Route::get('/journal-audit', AuditLogViewer::class)->name('audit.index')->middleware('role:admin');

        // Contenu du site : foire aux questions
        Route::get('/site/faq', FaqManager::class)->name('faqs.index');
    });
});

// /admin seul renvoie vers le tableau de bord (la connexion s'impose si la session est fermée).
Route::redirect('/admin', '/admin/tableau-de-bord');


/*
| Réinitialisation du mot de passe admin.
| La route DOIT s'appeler exactement « password.reset » (sans préfixe « admin. ») :
| c'est ce nom que la notification native ResetPassword de Laravel utilise pour
| construire le lien envoyé par e-mail (paramètres : token + ?email=).
*/
Route::middleware('guest')
    ->get('/admin/reinitialiser/{token}', \App\Livewire\Auth\NewPassword::class)
    ->name('password.reset');

// Toute URL inconnue : 404. Le rendu (page publique ou page admin) est choisi dans
// bootstrap/app.php (withExceptions), ce qui couvre aussi les abort(404) / firstOrFail des pages de détail.
Route::fallback(function () {
    abort(404);
});