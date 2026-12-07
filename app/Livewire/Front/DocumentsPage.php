<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
class DocumentsPage extends Component
{
    use WithPagination;

    public string $type; // 'rapports' ou 'legaux'

    public function mount(string $type): void
    {
        $this->type = $type;
    }

    public function render()
    {
        $query = Document::where('is_public', true);

        if ($this->type === 'rapports') {
            $query->whereIn('type', ['rapport_activite', 'financier', 'strategique']);
            $title = "Rapports d'activités & Transparence";
        } else {
            $query->where('type', 'autre'); // Utilisé pour les statuts, règlements, etc.
            $title = "Documents Légaux & Institutionnels";
        }

        return view('livewire.front.documents-page', [
            'documents' => $query->latest()->paginate(9),
            'pageTitle' => $title
        ])->title($title);
    }
}