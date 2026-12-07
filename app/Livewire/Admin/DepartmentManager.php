<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Department;
use App\Models\Branch;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Départements - CNDD ONG')]
#[Layout('layouts.admin')]
class DepartmentManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'departmentId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Formulaire
    public ?int $departmentId = null;
    public string $name = '';
    public ?int $branch_id = null;
    public string $description = '';
    public bool $status = true;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'branch_id' => 'required|exists:branches,id',
            'description' => 'nullable|string|max:255',
            'status' => 'boolean',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'branch_id', 'description', 'status', 'departmentId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $dept = Department::findOrFail($id);
        $this->departmentId = $dept->id;
        $this->name = $dept->name;
        $this->branch_id = $dept->branch_id;
        $this->description = $dept->description ?? '';
        $this->status = (bool)$dept->status;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        Department::updateOrCreate(['id' => $this->departmentId], [
            'name' => $this->name,
            'branch_id' => $this->branch_id,
            'description' => $this->description,
            'status' => $this->status,
        ]);

        $this->notify('success', $this->isEdit ? 'Département mis à jour.' : 'Département créé avec succès.');

        $this->resetFields();
    }


    public function delete(): void
    {
        Department::findOrFail($this->departmentId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Département supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.department-manager', [
            'departments' => Department::with('branch')
                ->where('name', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage),
            'branches' => Branch::all()
        ])->layout('layouts.admin');
    }
}