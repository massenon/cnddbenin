<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Candidate;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\Volunteer;
use Livewire\Component;

/**
 * Recherche globale de l'en-tête admin (modale). Ne renvoie que les modules que le rôle de l'utilisateur
 * peut ouvrir ; chaque résultat mène à la liste du module, déjà filtrée sur le terme (paramètre ?search=).
 */
class GlobalSearch extends Component
{
    public string $term = '';

    /** @return array<int, array{label: string, route: string, icon: string, items: array<int, string>}> */
    protected function results(): array
    {
        $term = trim($this->term);
        if (mb_strlen($term) < 2) {
            return [];
        }

        $user = auth()->user();
        $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $term) . '%';
        $groups = [];

        // [libellé, route, icône, rôles requis, requête]
        $sources = [
            ['Actualités', 'admin.posts.index', 'fi-rr-document', [], fn () => Post::where('title', 'like', $like)->limit(4)->pluck('title')],
            ['Projets', 'admin.projects.index', 'fi-rr-form', [], fn () => Project::where('title', 'like', $like)->limit(4)->pluck('title')],
            ['Événements', 'admin.events.index', 'fi-rr-calendar', [], fn () => Event::where('title', 'like', $like)->limit(4)->pluck('title')],
            ['Pages statiques', 'admin.pages.index', 'fi-rr-browser', [], fn () => Page::where('title', 'like', $like)->limit(4)->pluck('title')],
            ['Foire aux questions', 'admin.faqs.index', 'fi-rr-interrogation', [], fn () => Faq::where('question', 'like', $like)->limit(4)->pluck('question')],
            ['Partenaires', 'admin.partners.index', 'fi-rr-handshake', [], fn () => Partner::where('name', 'like', $like)->limit(4)->pluck('name')],
            ['Volontaires', 'admin.volunteers.index', 'fi-rr-heart', [], fn () => Volunteer::where('full_name', 'like', $like)->orWhere('email', 'like', $like)->limit(4)->pluck('full_name')],
            ['Personnel', 'admin.staff.index', 'fi-rr-users', ['manager'], fn () => TeamMember::where('full_name', 'like', $like)->limit(4)->pluck('full_name')],
            ['Candidats', 'admin.candidates.index', 'fi-rr-user-add', ['manager'], fn () => Candidate::where('full_name', 'like', $like)->orWhere('email', 'like', $like)->limit(4)->pluck('full_name')],
            ['Messages de contact', 'admin.contact.index', 'fi-rr-comment-alt', ['manager'], fn () => ContactMessage::where('name', 'like', $like)->orWhere('subject', 'like', $like)->limit(4)->pluck('subject')],
            ['Dons', 'admin.donations.index', 'fi-rr-hand-holding-heart', ['manager'], fn () => Donation::where('donor_name', 'like', $like)->limit(4)->pluck('donor_name')],
        ];

        foreach ($sources as [$label, $route, $icon, $roles, $query]) {
            // Les modules à rôle restreint ne sont proposés qu'aux rôles autorisés.
            if ($roles !== [] && !$user->hasRole(...$roles)) {
                continue;
            }

            $items = $query()->filter()->map(fn ($v) => (string) $v)->values()->all();
            if ($items !== []) {
                $groups[] = ['label' => $label, 'route' => $route, 'icon' => $icon, 'items' => $items];
            }
        }

        return $groups;
    }

    public function render()
    {
        return view('livewire.admin.global-search', ['groups' => $this->results()]);
    }
}
