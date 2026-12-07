<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Objective;
use App\Support\SiteSettings;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Nos objectifs spécifiques')]
class ObjectivesPage extends Component
{
    public function render()
    {
        return view('livewire.front.objectives-page', [
            'objectives' => Objective::orderBy('order', 'asc')->get(),
            'global_objective' => SiteSettings::get('objectives')
        ]);
    }
}