<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Comment;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Commentaires - CNDD ONG')]
#[Layout('layouts.admin')]
class CommentManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'selectedCommentId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public string $filterStatus = '';
    public int $perPage = 10;

    public ?int $selectedCommentId = null;
    public string $replyText = ''; // Pour répondre depuis l'admin

    public function updateStatus(int $id, string $status): void
    {
        Comment::findOrFail($id)->update(['status' => $status]);
        $this->notify('success', 'Statut du commentaire mis à jour.');
    }

    public function openReplyModal(int $id): void
    {
        $this->selectedCommentId = $id;
        $this->replyText = '';
        $this->dispatch('openReplyModal');
    }

    public function sendReply(): void
    {
        $this->validate(['replyText' => 'required|min:2']);

        $parent = Comment::findOrFail($this->selectedCommentId);

        Comment::create([
            'post_id' => $parent->post_id,
            'parent_id' => $parent->id,
            'name' => auth()->user()->name . ' (Admin)',
            'email' => auth()->user()->email,
            'comment' => $this->replyText,
            'status' => 'approved',
        ]);

        $this->dispatch('closeReplyModal');
        $this->notify('success', 'Réponse envoyée et publiée.');
    }


    public function delete(): void
    {
        Comment::findOrFail($this->selectedCommentId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Commentaire supprimé.');
    }

    public function render()
    {
        $comments = Comment::with(['post', 'replies'])
            ->where('parent_id', null) // On liste les commentaires parents
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->where(fn($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('comment', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.comment-manager', [
            'comments' => $comments
        ])->layout('layouts.admin');
    }
}