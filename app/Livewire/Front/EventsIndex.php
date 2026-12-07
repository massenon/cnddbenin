<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Event;
use App\Support\Seo;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Événements et webinaires')]
class EventsIndex extends Component
{
    use WithPagination;

    public function render()
    {
        $events = Event::where('is_published', true)
            ->orderBy('event_date', 'asc')
            ->paginate(6);

        $pageUrl = rtrim((string) config('app.url'), '/') . route('front.events.index', [], false);
        $seo = app(Seo::class);
        foreach ($events as $event) {
            $seo->schema(Seo::eventSchema($event, $pageUrl));
        }

        return view('livewire.front.events-index', [
            'events' => $events
        ]);
    }
}