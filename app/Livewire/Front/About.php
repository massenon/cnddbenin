<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Objective;
use App\Support\SiteSettings;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Qui sommes-nous ? Vision, mission et valeurs')]
class About extends Component
{
    public function render()
    {
        return view('livewire.front.about', [
            'settings' => SiteSettings::all(),
            'objectives' => Objective::orderBy('order')->get()
        ])->layout('layouts.app');
    }
}