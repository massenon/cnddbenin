<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Testimonial;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Avis des communautés')]
class Testimonials extends Component
{
    public function render()
    {
        return view('livewire.front.testimonials', [
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(12)->get()
        ]);
    }
}