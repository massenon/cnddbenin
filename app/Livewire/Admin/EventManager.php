<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Event;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Événements & Webinars - CNDD ONG')]
#[Layout('layouts.admin')]
class EventManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'eventId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['event_date', 'title'];

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url(history: true)]
    public string $search = '';
    #[Url(history: true)]
    public int $perPage = 10;
    #[Locked] public string $sortField = 'event_date';
    #[Locked] public string $sortDirection = 'desc';

    // Formulaire
    public ?int $eventId = null;
    public string $title = '';
    public string $description = '';
    public string $event_date = '';
    public string $location = '';
    public string $type = 'conference';
    public ?string $registration_link = '';
    public bool $is_published = true;
    public bool $isEdit = false; 

    // Média
    public $banner;
    public ?string $existingBanner = null;

    public bool $isEditMode = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:150',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'location' => 'required|string|max:100',
            'type' => 'required|in:conference,webinaire,commemoration,autre',
            'registration_link' => 'nullable|url',
            'banner' => $this->isEditMode ? 'nullable|image|max:2048' : 'required|image|max:2048',
            'is_published' => 'boolean',
        ];
    }


    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openEventModal');
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'description', 'event_date', 'location', 'type', 'registration_link', 'banner', 'existingBanner', 'eventId', 'isEdit', 'isEditMode', 'is_published']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {   
        $this->resetFields();
        $this->isEditMode = true;
        $event = Event::findOrFail($id);
        $this->eventId = $event->id;
        $this->title = $event->title;
        $this->description = $event->description;
        $this->event_date = $event->event_date->format('Y-m-d\TH:i');
        $this->location = $event->location;
        $this->type = $event->type;
        $this->registration_link = $event->registration_link;
        $this->existingBanner = $event->banner;
        $this->is_published = (bool) $event->is_published;

        $this->isEdit = true;
        $this->dispatch('openEventModal');
    }

    public function save(): void
    {
        $this->validate();

        $bannerPath = $this->existingBanner;
        if ($this->banner) {
            if ($this->existingBanner) Storage::disk('public')->delete($this->existingBanner);
            $bannerPath = app(\App\Support\ImageOptimizer::class)->store($this->banner, 'events', 1400);
        }

        Event::updateOrCreate(['id' => $this->eventId], [
            'title' => $this->title,
            'slug' => \App\Support\Slug::stable(Event::class, $this->eventId ?: null, $this->title),
            'description' => $this->description,
            'event_date' => $this->event_date,
            'location' => $this->location,
            'type' => $this->type,
            'registration_link' => $this->registration_link,
            'banner' => $bannerPath,
            'is_published' => $this->is_published,
        ]);

        $this->dispatch('closeEventModal');
        $this->notify('success', $this->isEditMode ? 'Événement mis à jour.' : 'Événement publié !');
        $this->resetFields();
    }

    public function delete(): void
    {
        $event = Event::findOrFail($this->eventId);
        if ($event->banner) Storage::disk('public')->delete($event->banner);
        $event->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Événement supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        $events = Event::where(fn ($q) => $q
            ->where('title', 'like', "%{$this->search}%")
            ->orWhere('location', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.event-manager', [
            'events' => $events
        ])->layout('layouts.admin');
    }
}