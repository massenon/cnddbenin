<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Announcement;
use App\Models\Department;
use App\Models\TeamMember;
use App\Mail\AnnouncementMail;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Layout;

#[Title('Gestion des Annonces - CNDD ONG')]
#[Layout('layouts.admin')]
class AnnouncementManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'announcementId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $announcementId = null;
    public string $title = '';
    public string $content = '';
    public string $target_type = 'all';
    public ?int $target_id = null;
    public string $priority = 'normal';
    public bool $send_email = false;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:200',
            'content' => 'required|string|min:10',
            'target_type' => 'required|in:all,department',
            'target_id' => 'required_if:target_type,department',
            'priority' => 'required|in:normal,urgent,critique',
            'send_email' => 'boolean',
        ];
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openAnnounceModal', content: '');
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'content', 'target_type', 'target_id', 'priority', 'send_email', 'announcementId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $ann = Announcement::findOrFail($id);
        $this->announcementId = $ann->id;
        $this->title = $ann->title;
        $this->content = $ann->content;
        $this->target_type = $ann->target_type;
        $this->target_id = $ann->target_id;
        $this->priority = $ann->priority;
        $this->send_email = (bool)$ann->send_email;
        $this->isEdit = true;

        $this->dispatch('openAnnounceModal', content: $this->content);
    }

    public function save(): void
    {
        $this->validate();

        $announcement = Announcement::updateOrCreate(['id' => $this->announcementId], [
            'user_id' => auth()->id(),
            'title' => $this->title,
            'content' => $this->content,
            'target_type' => $this->target_type,
            'target_id' => $this->target_id,
            'priority' => $this->priority,
            'send_email' => $this->send_email,
        ]);

        // LOGIQUE D'ENVOI D'EMAIL (Si coché)
        if ($this->send_email && !$this->isEdit) {
            $this->sendMassEmail($announcement);
        }

        $this->dispatch('closeAnnounceModal');
        $this->notify('success', $this->isEdit ? 'Annonce mise à jour.' : 'Annonce diffusée avec succès.');
        $this->resetFields();
    }

    private function sendMassEmail($announcement): void
    {
        $query = TeamMember::where('status', 'Active');
        
        if ($announcement->target_type === 'department') {
            $query->where('department_id', $announcement->target_id);
        }

        $emails = $query->pluck('email');

        foreach ($emails as $email) {
            Mail::to($email)->queue(new AnnouncementMail($announcement));
        }
    }


    public function delete(): void
    {
        Announcement::findOrFail($this->announcementId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Annonce supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.announcement-manager', [
            'announcements' => Announcement::with('user')
                ->where('title', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage),
            'departments' => Department::all()
        ])->layout('layouts.admin');
    }
}