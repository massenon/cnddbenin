<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\JobPost;
use App\Models\Department;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des offres - CNDD ONG')]
#[Layout('layouts.admin')]
class JobPostManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'jobId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['title', 'created_at'];

    protected $paginationTheme = 'bootstrap';

    // State Table
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $jobId = null;
    public string $title = '';
    public ?int $department_id = null;
    public string $job_type = 'full-time';
    public string $location = 'Cotonou, Bénin';
    public string $description = '';
    public string $status = 'draft';
    public string $deadline = '';

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:150',
            'department_id' => 'required|exists:departments,id',
            'job_type' => 'required|in:full-time,part-time,contract,internship',
            'location' => 'required|string|max:100',
            'description' => 'required|string|min:20',
            'status' => 'required|in:published,draft,closed',
            'deadline' => 'required|date|after:today',
        ];
    }


    public function resetFields(): void
    {
        $this->reset(['title', 'department_id', 'job_type', 'location', 'description', 'status', 'deadline', 'jobId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openJobModal', content: '');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $job = JobPost::findOrFail($id);
        $this->jobId = $job->id;
        $this->title = $job->title;
        $this->department_id = $job->department_id;
        $this->job_type = $job->job_type;
        $this->location = $job->location;
        $this->description = $job->description;
        $this->status = $job->status;
        $this->deadline = $job->deadline->format('Y-m-d');
        $this->isEdit = true;

        $this->dispatch('openJobModal', content: $this->description);
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'department_id' => $this->department_id,
            'job_type' => $this->job_type,
            'location' => $this->location,
            'description' => $this->description,
            'status' => $this->status,
            'deadline' => $this->deadline,
        ];

        // Slug d'URL stable et unique (colonne ajoutée par la migration add_slug_to_projects_and_job_posts).
        if (\Illuminate\Support\Facades\Schema::hasColumn('job_posts', 'slug')) {
            $data['slug'] = \App\Support\Slug::stable(JobPost::class, $this->jobId ?: null, $this->title);
        }

        JobPost::updateOrCreate(['id' => $this->jobId], $data);

        $this->dispatch('closeJobModal');
        $this->notify('success', $this->isEdit ? 'Offre mise à jour.' : 'Nouvelle offre publiée avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        JobPost::findOrFail($this->jobId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'L\'offre a été supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.job-post-manager', [
            'jobs' => JobPost::with('department')
                ->where('title', 'like', "%{$this->search}%")
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'departments' => Department::where('status', true)->get()
        ])->layout('layouts.admin');
    }
}