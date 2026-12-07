<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Meeting;
use App\Models\MeetingRoom;
use App\Models\TeamMember;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;

#[Title('Gestion des Réunions - CNDD ONG')]
#[Layout('layouts.admin')]
class MeetingManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'meetingId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['scheduled_at'];

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'scheduled_at';
    #[Locked] public string $sortDirection = 'asc';

    // Propriétés Formulaire
    public ?int $meetingId = null;
    public string $title = '';
    public ?int $meeting_room_id = null;
    public string $scheduled_at = '';
    public int $duration = 60; // en minutes
    public string $type = 'Interne'; // Interne, Recrutement, Partenaires
    public string $status = 'scheduled';
    public ?string $link = '';
    public string $description = '';

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:150',
            'meeting_room_id' => 'nullable|exists:meeting_rooms,id',
            'scheduled_at' => 'required|date|after:now',
            'duration' => 'required|integer|min:15',
            'type' => 'required|string',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
            'link' => 'nullable|url',
            'description' => 'nullable|string|max:500',
        ];
    }


    public function resetFields(): void
    {
        $this->reset(['title', 'meeting_room_id', 'scheduled_at', 'duration', 'type', 'status', 'link', 'description', 'meetingId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->scheduled_at = Carbon::now()->addHour()->format('Y-m-d\TH:i');
        $this->dispatch('openMeetingModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $m = Meeting::findOrFail($id);
        $this->meetingId = $m->id;
        $this->title = $m->title;
        $this->meeting_room_id = $m->meeting_room_id;
        $this->scheduled_at = $m->scheduled_at->format('Y-m-d\TH:i');
        $this->duration = (int)$m->duration;
        $this->type = $m->type;
        $this->status = $m->status;
        $this->link = $m->link ?? '';
        $this->description = $m->description ?? '';
        $this->isEdit = true;

        $this->dispatch('openMeetingModal');
    }

    public function save(): void
    {
        $this->validate();

        Meeting::updateOrCreate(['id' => $this->meetingId], [
            'title' => $this->title,
            'meeting_room_id' => $this->meeting_room_id,
            'scheduled_at' => $this->scheduled_at,
            'duration' => $this->duration,
            'type' => $this->type,
            'status' => $this->status,
            'link' => $this->link,
            'description' => $this->description,
        ]);

        $this->dispatch('closeMeetingModal');
        $this->notify('success', $this->isEdit ? 'Réunion mise à jour.' : 'Réunion planifiée avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        Meeting::findOrFail($this->meetingId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Réunion annulée et supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.meeting-manager', [
            'meetings' => Meeting::with('room')
                ->where('title', 'like', "%{$this->search}%")
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'rooms' => MeetingRoom::where('status', true)->get()
        ])->layout('layouts.admin');
    }
}