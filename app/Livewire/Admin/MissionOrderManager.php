<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\MissionOrder;
use App\Models\TeamMember;
use App\Models\Project;
use App\Models\Workshop;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Ordres de mission - CNDD ONG')]
#[Layout('layouts.admin')]
class MissionOrderManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'missionOrderId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $missionOrderId = null;
    public ?int $team_member_id = null;
    public ?int $project_id = null;
    public ?int $workshop_id = null;
    public string $destination = '';
    public string $purpose = '';
    public string $start_date = '';
    public string $end_date = '';
    public float $budget_allocated = 0;
    public string $status = 'pending';
    
    public $document;
    public ?string $existingDocument = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'team_member_id' => 'required|exists:team_members,id',
            'project_id' => 'nullable|exists:projects,id',
            'workshop_id' => 'nullable|exists:workshops,id',
            'destination' => 'required|string|max:200',
            'purpose' => 'required|string|max:500',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget_allocated' => 'required|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected,completed',
            'document' => $this->isEdit ? 'nullable|mimes:pdf,jpg,png|max:2048' : 'nullable|mimes:pdf,jpg,png|max:2048',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['team_member_id', 'project_id', 'workshop_id', 'destination', 'purpose', 'start_date', 'end_date', 'budget_allocated', 'status', 'document', 'existingDocument', 'missionOrderId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $order = MissionOrder::findOrFail($id);
        $this->missionOrderId = $order->id;
        $this->team_member_id = $order->team_member_id;
        $this->project_id = $order->project_id;
        $this->workshop_id = $order->workshop_id;
        $this->destination = $order->destination;
        $this->purpose = $order->purpose;
        $this->start_date = $order->start_date->format('Y-m-d');
        $this->end_date = $order->end_date->format('Y-m-d');
        $this->budget_allocated = (float) $order->budget_allocated;
        $this->status = $order->status;
        $this->existingDocument = $order->report_path; // On utilise le champ report_path pour stocker l'ordre
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        $path = $this->existingDocument;
        if ($this->document) {
            if ($this->existingDocument) \App\Services\PrivateFileStorage::delete($this->existingDocument);
            $path = \App\Services\PrivateFileStorage::store($this->document, 'missions/orders');
        }

        MissionOrder::updateOrCreate(['id' => $this->missionOrderId], [
            'team_member_id' => $this->team_member_id,
            'project_id' => $this->project_id,
            'workshop_id' => $this->workshop_id,
            'destination' => $this->destination,
            'purpose' => $this->purpose,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'budget_allocated' => $this->budget_allocated,
            'status' => $this->status,
            'report_path' => $path,
        ]);

        $this->notify('success', $this->isEdit ? 'Ordre de mission mis à jour.' : 'Ordre de mission enregistré.');

        $this->resetFields();
    }


    public function delete(): void
    {
        $order = MissionOrder::findOrFail($this->missionOrderId);
        if ($order->report_path) \App\Services\PrivateFileStorage::delete($order->report_path);
        $order->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Ordre de mission supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.mission-order-manager', [
            'orders' => MissionOrder::with(['member', 'project'])
                ->where(fn ($q) => $q
                    ->where('destination', 'like', "%{$this->search}%")
                    ->orWhereHas('member', fn($q) => $q->where('full_name', 'like', "%{$this->search}%")))
                ->latest()
                ->paginate($this->perPage),
            'staff' => TeamMember::orderBy('full_name')->get(),
            'projects' => Project::where('status', '!=', 'Terminé')->get(),
            'workshops' => Workshop::latest()->take(20)->get(),
        ])->layout('layouts.admin');
    }
}