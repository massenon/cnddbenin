<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Objective;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class ObjectiveManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'objectiveId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $objectiveId = null;
    public string $content = '';
    public string $icon = 'fi-rr-bullseye';
    public int $order = 0;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'content' => 'required|string|min:10|max:500',
            'icon' => 'required|string',
            'order' => 'required|integer|min:0',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['content', 'icon', 'order', 'objectiveId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $obj = Objective::findOrFail($id);
        $this->objectiveId = $obj->id;
        $this->content = $obj->content;
        $this->icon = $obj->icon ?? 'fi-rr-bullseye';
        $this->order = $obj->order;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        Objective::updateOrCreate(['id' => $this->objectiveId], [
            'content' => $this->content,
            'icon' => $this->icon,
            'order' => $this->order,
        ]);

        $this->notify('success', $this->isEdit ? 'Objectif mis à jour.' : 'Nouvel objectif ajouté.');

        $this->resetFields();
    }


    public function delete(): void
    {
        Objective::findOrFail($this->objectiveId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'L\'objectif a été retiré.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.objective-manager', [
            'objectives' => Objective::where('content', 'like', "%{$this->search}%")
                ->orderBy('order', 'asc')
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}