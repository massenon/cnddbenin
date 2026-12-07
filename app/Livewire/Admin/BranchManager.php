<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Branch;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Branches - CNDD ONG')]
#[Layout('layouts.admin')]
class BranchManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'branchId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Formulaire
    public ?int $branchId = null;
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $city = '';
    public string $address = '';
    public bool $status = true;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'status' => 'boolean',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'email', 'phone', 'city', 'address', 'status', 'branchId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $branch = Branch::findOrFail($id);
        $this->branchId = $branch->id;
        $this->name = $branch->name;
        $this->email = $branch->email ?? '';
        $this->phone = $branch->phone ?? '';
        $this->city = $branch->city ?? '';
        $this->address = $branch->address ?? '';
        $this->status = (bool)$branch->status;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        Branch::updateOrCreate(['id' => $this->branchId], [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'city' => $this->city,
            'address' => $this->address,
            'status' => $this->status,
        ]);

        $this->notify('success', $this->isEdit ? 'Branche mise à jour.' : 'Nouvelle branche enregistrée.');

        $this->resetFields();
    }


    public function delete(): void
    {
        Branch::findOrFail($this->branchId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Branche supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.branch-manager', [
            'branches' => Branch::where('name', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}