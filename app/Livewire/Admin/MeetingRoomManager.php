<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\MeetingRoom;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des salles de reunion - CNDD ONG')]
#[Layout('layouts.admin')]
class MeetingRoomManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'roomId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $roomId = null;
    public string $name = '';
    public string $location = ''; // Physique ou Virtuel
    public int $capacity = 1;
    public string $description = '';
    public bool $status = true;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'location' => 'required|string|max:150',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
            'status' => 'boolean',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'location', 'capacity', 'description', 'status', 'roomId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $room = MeetingRoom::findOrFail($id);
        $this->roomId = $room->id;
        $this->name = $room->name;
        $this->location = $room->location;
        $this->capacity = $room->capacity;
        $this->description = $room->description ?? '';
        $this->status = (bool)$room->status;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        MeetingRoom::updateOrCreate(['id' => $this->roomId], [
            'name' => $this->name,
            'location' => $this->location,
            'capacity' => $this->capacity,
            'description' => $this->description,
            'status' => $this->status,
        ]);

        $this->notify('success', $this->isEdit ? 'Salle mise à jour.' : 'Nouvelle salle ajoutée au catalogue.');

        $this->resetFields();
    }


    public function delete(): void
    {
        MeetingRoom::findOrFail($this->roomId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'La salle a été supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.meeting-room-manager', [
            'rooms' => MeetingRoom::where(fn ($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('location', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}