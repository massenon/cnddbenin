<?php

declare(strict_types=1);

namespace App\Livewire\Front\Domain;

use App\Support\SiteSettings;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Layout('layouts.app')]
#[Title('Nos domaines d\'intervention')]
class DomainIndex extends Component
{
    public function render()
    {
        return view('livewire.front.domains.index', [
            'domains' => SiteSettings::domains()
        ]);
    }
}