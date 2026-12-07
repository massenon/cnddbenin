<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Leave;
use App\Models\TeamMember;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Congés - CNDD ONG')]
#[Layout('layouts.admin')]
class LeaveManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'leaveId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Formulaire
    public ?int $leaveId = null;
    public ?int $team_member_id = null;
    public string $leave_type = 'Annuel';
    public string $start_date = '';
    public string $end_date = '';
    public string $reason = '';
    public string $status = 'en_attente';

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'team_member_id' => 'required|exists:team_members,id',
            'leave_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
            'status' => 'required|in:en_attente,approuve,rejete',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['team_member_id', 'leave_type', 'start_date', 'end_date', 'reason', 'status', 'leaveId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $leave = Leave::findOrFail($id);
        $this->leaveId = $leave->id;
        $this->team_member_id = $leave->team_member_id;
        $this->leave_type = $leave->leave_type;
        $this->start_date = $leave->start_date->format('Y-m-d');
        $this->end_date = $leave->end_date->format('Y-m-d');
        $this->reason = $leave->reason ?? '';
        $this->status = $leave->status;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        Leave::updateOrCreate(['id' => $this->leaveId], [
            'team_member_id' => $this->team_member_id,
            'leave_type' => $this->leave_type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'reason' => $this->reason,
            'status' => $this->status,
        ]);

        $this->notify('success', 'Demande de congé traitée.');
        $this->resetFields();
    }


    public function delete(): void
    {
        Leave::findOrFail($this->leaveId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Congé supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.leave-manager', [
            'leaves' => Leave::with('member')
                ->whereHas('member', fn($q) => $q->where('full_name', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate($this->perPage),
            'staff' => TeamMember::all()
        ])->layout('layouts.admin');
    }
}