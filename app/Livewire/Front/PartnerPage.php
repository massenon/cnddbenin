<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Partner;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Nos partenaires et bailleurs')]
class PartnerPage extends Component
{
    public function render()
    {
        return view('livewire.front.partner-page', [
            'partners' => Partner::orderBy('name')->get()
        ])->layout('layouts.app');
    }
}