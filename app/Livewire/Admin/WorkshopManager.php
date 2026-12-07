<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Workshop;
use App\Models\InterventionDomain;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Ateliers & Missions - CNDD ONG')]
#[Layout('layouts.admin')]
class WorkshopManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'workshopId';

    protected $paginationTheme = 'bootstrap';

    // Table State
    #[Url] public string $search = '';
    public int $perPage = 10;

    // Form Properties
    public ?int $workshopId = null;
    public string $title = '';
    public string $description = '';
    public string $date_start = '';
    public string $location = '';
    public ?int $intervention_domain_id = null;
    
    // Gallery Properties
    public $new_photos = []; // Upload temporaire
    public array $existing_gallery = []; // Chemins en DB

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:200',
            'description' => 'required|string',
            'date_start' => 'required|date',
            'location' => 'required|string|max:150',
            'intervention_domain_id' => 'required|exists:intervention_domains,id',
            'new_photos.*' => 'image|max:2048', // 2Mo max par photo
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'description', 'date_start', 'location', 'intervention_domain_id', 'new_photos', 'existing_gallery', 'workshopId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openWorkshopModal', content: '');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $workshop = Workshop::findOrFail($id);
        $this->workshopId = $workshop->id;
        $this->title = $workshop->title;
        $this->description = $workshop->description;
        $this->date_start = $workshop->date_start->format('Y-m-d\TH:i');
        $this->location = $workshop->location;
        $this->intervention_domain_id = $workshop->intervention_domain_id;
        $this->existing_gallery = $workshop->gallery ?? [];
        $this->isEdit = true;

        $this->dispatch('openWorkshopModal', content: $this->description);
    }

    public function removeExistingPhoto(int $index): void
    {
        if (isset($this->existing_gallery[$index])) {
            Storage::disk('public')->delete($this->existing_gallery[$index]);
            unset($this->existing_gallery[$index]);
            $this->existing_gallery = array_values($this->existing_gallery);
            
            // Mise à jour immédiate en DB si on est en mode édition
            if ($this->workshopId) {
                Workshop::where('id', $this->workshopId)->update(['gallery' => $this->existing_gallery]);
            }
        }
    }

    public function save(): void
    {
        $this->validate();

        $gallery = $this->existing_gallery;
        if ($this->new_photos) {
            foreach ($this->new_photos as $photo) {
                $gallery[] = app(\App\Support\ImageOptimizer::class)->store($photo, 'workshops/gallery', 1600);
            }
        }

        Workshop::updateOrCreate(['id' => $this->workshopId], [
            'title' => $this->title,
            'description' => $this->description,
            'date_start' => $this->date_start,
            'location' => $this->location,
            'intervention_domain_id' => $this->intervention_domain_id,
            'gallery' => $gallery,
        ]);

        $this->dispatch('closeWorkshopModal');
        $this->notify('success', $this->isEdit ? 'Atelier mis à jour.' : 'Nouvel atelier publié avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $workshop = Workshop::findOrFail($this->workshopId);
        if ($workshop->gallery) {
            foreach ($workshop->gallery as $path) {
                Storage::disk('public')->delete($path);
            }
        }
        $workshop->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'L\'atelier a été supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.workshop-manager', [
            'workshops' => Workshop::with('domain')
                ->where('title', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage),
            'domains' => InterventionDomain::all()
        ])->layout('layouts.admin');
    }
}