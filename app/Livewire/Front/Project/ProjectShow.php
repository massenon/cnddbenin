<?php

declare(strict_types=1);

namespace App\Livewire\Front\Project;

use App\Models\Project;
use App\Support\Seo;
use Illuminate\Http\Exceptions\HttpResponseException;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Layout('layouts.app')]
class ProjectShow extends Component
{
    public Project $project;

    public function mount(string $slug): void
    {
        // Slug en priorité ; anciens identifiants (numéro de projet, id numérique) en repli.
        $project = Project::findByPublicSlug($slug);
        abort_if($project === null, 404);
        $this->project = $project;

        // Ancienne URL (numéro de projet ou id) : redirection permanente vers l'URL canonique (slug).
        $canonical = $project->public_slug;
        if ($canonical !== '' && $canonical !== $slug && ! empty($project->slug)) {
            throw new HttpResponseException(
                redirect()->route('front.projects.show', ['slug' => $canonical], 301)
            );
        }
    }

    public function render()
    {
        app(Seo::class)->set([
            'title' => $this->project->title,
            'description' => Seo::excerpt($this->project->description, 155),
            'image' => $this->project->thumbnail,
        ])->schema(array_filter([
            // Schema.org « Project » : projet mené par l'ONG (seuls les champs renseignés sont publiés).
            '@type' => 'Project',
            'name' => $this->project->title,
            'description' => Seo::excerpt($this->project->description, 300),
            'url' => url()->current(),
            'startDate' => $this->project->start_date?->toDateString(),
            'endDate' => $this->project->end_date?->toDateString(),
            'parentOrganization' => Seo::organizationReference(),
        ]));

        return view('livewire.front.projects.show')
            ->title($this->project->title);
    }
}