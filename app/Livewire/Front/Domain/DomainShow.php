<?php

declare(strict_types=1);

namespace App\Livewire\Front\Domain;

use App\Models\InterventionDomain;
use App\Support\Seo;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Layout('layouts.app')]
class DomainShow extends Component
{
    public InterventionDomain $domain;

    public function mount(string $slug)
    {
        $this->domain = InterventionDomain::where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        app(Seo::class)->set([
            'title' => $this->domain->title,
            'description' => Seo::excerpt($this->domain->description, 155),
            'image' => $this->domain->image,
        ])->schema([
            // Schema.org « Service » : domaine d'intervention proposé par l'ONG.
            '@type' => 'Service',
            'name' => $this->domain->title,
            'description' => Seo::excerpt($this->domain->description, 300),
            'url' => url()->current(),
            'areaServed' => ['@type' => 'Country', 'name' => 'Bénin'],
            'provider' => Seo::organizationReference(),
        ]);

        return view('livewire.front.domains.show', [
            'otherDomains' => InterventionDomain::where('id', '!=', $this->domain->id)->get()
        ])->title($this->domain->title);
    }
}