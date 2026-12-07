<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\JobPost;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Recrutement et carrières')]
class JobsIndex extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.front.jobs-index', [
            'jobs' => JobPost::with('department')
                ->where('status', 'published')
                ->where('deadline', '>=', now())
                ->latest()
                ->paginate(6)
        ]);
    }
}