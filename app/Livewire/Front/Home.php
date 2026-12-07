<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Slider;
use App\Models\InterventionDomain;
use App\Models\Post;
use App\Models\Project;
use App\Models\Event;
use App\Models\Testimonial;
use App\Support\SiteSettings;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('CNDD Bénin – Protéger la nature, améliorer la vie')]
class Home extends Component
{
    public function render()
    {
        // Le JSON-LD « Event » est posé dans la vue, sur les événements réellement affichés.
        return view('livewire.front.home', [
            'sliders' => Slider::where('is_active', true)->orderBy('order')->get(),
            'domains' => SiteSettings::domains(),
            'latestPosts' => Post::where('is_published', true)->latest()->take(3)->get(),
            'upcomingEvents' => Event::where('is_published', true)->where('event_date', '>=', now())->orderBy('event_date', 'asc')->take(3)->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(9)->get(),
            'projectsCount' => Project::count(),
            'settings' => SiteSettings::all(),
        ]);
    }
}