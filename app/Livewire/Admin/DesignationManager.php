<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Designation;
use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Postes - CNDD ONG')]
#[Layout('layouts.admin')]
class DesignationManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'designationId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    public ?int $designationId = null;
    public string $name = '';
    public ?int $department_id = null;
    public string $description = '';
    public bool $status = true;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string|max:255',
            'status' => 'boolean',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'department_id', 'description', 'status', 'designationId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $desig = Designation::findOrFail($id);
        $this->designationId = $desig->id;
        $this->name = $desig->name;
        $this->department_id = $desig->department_id;
        $this->description = $desig->description ?? '';
        $this->status = (bool)$desig->status;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        Designation::updateOrCreate(['id' => $this->designationId], [
            'name' => $this->name,
            'department_id' => $this->department_id,
            'description' => $this->description,
            'status' => $this->status,
        ]);

        $this->notify('success', 'Poste enregistré.');
        $this->resetFields();
    }


    public function delete(): void
    {
        Designation::findOrFail($this->designationId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Poste supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.designation-manager', [
            'designations' => Designation::with('department')
                ->where('name', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage),
            'departments' => Department::all()
        ])->layout('layouts.admin');
    }
}