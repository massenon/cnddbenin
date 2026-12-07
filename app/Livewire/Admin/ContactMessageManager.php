<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\ContactMessage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Messages de contact - CNDD ONG')]
#[Layout('layouts.admin')]
class ContactMessageManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'selectedId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public string $filter = ''; // '', 'unread', 'read'
    public int $perPage = 10;

    public ?int $selectedId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    /** Ouvre le message dans la modale et le marque comme lu. */
    public function show(int $id): void
    {
        $message = ContactMessage::findOrFail($id);

        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        $this->selectedId = $message->id;
        $this->dispatch('openMessageModal');
    }

    public function toggleRead(int $id): void
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => ! $message->is_read]);
    }


    public function delete(): void
    {
        ContactMessage::findOrFail($this->selectedId)->delete();
        $this->selectedId = null;
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Message supprimé.');
    }

    public function render()
    {
        $term = trim($this->search);

        $messages = ContactMessage::query()
            ->when($this->filter === 'unread', fn ($q) => $q->where('is_read', false))
            ->when($this->filter === 'read', fn ($q) => $q->where('is_read', true))
            ->when($term !== '', fn ($q) => $q->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('subject', 'like', "%{$term}%")
                    ->orWhere('message', 'like', "%{$term}%");
            }))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.contact-message-manager', [
            'messages' => $messages,
            'selected' => $this->selectedId ? ContactMessage::find($this->selectedId) : null,
            'unreadCount' => ContactMessage::where('is_read', false)->count(),
        ])->layout('layouts.admin');
    }
}
