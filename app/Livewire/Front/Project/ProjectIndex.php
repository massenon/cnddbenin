<?php

declare(strict_types=1);

namespace App\Livewire\Front\Project;

use App\Models\Project;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Layout('layouts.app')]
#[Title('Nos projets sur le terrain')]
class ProjectIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public int $perPage = 6;

    public function render()
    {
        return view('livewire.front.projects.index', [
            'projects' => Project::with('category')
                ->where('status', '!=', 'Plannifié')
                ->latest()
                ->paginate($this->perPage)
        ]);
    }
}