<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\TeamMember;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Notre équipe dirigeante')]
class Team extends Component
{
    public function render()
    {
        return view('livewire.front.team', [
            'members' => TeamMember::with('designation')
                ->where('status', 'Active')
                ->orderBy('id', 'asc')
                ->get()
        ])->layout('layouts.app');
    }
}