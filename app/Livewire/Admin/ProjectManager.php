<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Project;
use App\Models\Category;
use App\Models\Partner;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Projets - CNDD ONG')]
#[Layout('layouts.admin')]
class ProjectManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'projectId';

    protected $paginationTheme = 'bootstrap';

    // Recherche et Table
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $projectId = null;
    public string $title = '';
    public string $project_number = '';
    public ?int $category_id = null;
    public float $amount_ht = 0;
    public float $amount_ttc = 0;
    public string $description = '';
    public string $objectives = '';
    public string $start_date = '';
    public string $end_date = '';
    public ?int $partner_id = null;
    public string $status = 'Plannifié';

    // Zones d'intervention
    public array $intervention_zones = [];
    public string $new_zone = '';

    // Médias
    public $thumbnail;
    public ?string $existingThumbnail = null;
    public $new_gallery = [];
    public array $existingGallery = [];

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:255',
            'project_number' => 'required|unique:projects,project_number,' . $this->projectId,
            'category_id' => 'required|exists:categories,id',
            'amount_ht' => 'required|numeric|min:0',
            'amount_ttc' => 'required|numeric|min:0',
            'description' => 'required|string',
            'objectives' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'partner_id' => 'nullable|exists:partners,id',
            'status' => 'required|in:Plannifié,En cours,Terminé,Suspendu',
            'thumbnail' => $this->isEdit ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->project_number = 'CNDD-PRJ-' . date('Y') . '-' . strtoupper(Str::random(4));
        $this->dispatch('openProjectModal');
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'project_number', 'category_id', 'amount_ht', 'amount_ttc', 'description', 'objectives', 'start_date', 'end_date', 'partner_id', 'status', 'intervention_zones', 'thumbnail', 'new_gallery', 'projectId', 'isEdit', 'existingThumbnail']);
        $this->resetErrorBag();
    }

    public function addZone(): void
    {
        if ($this->new_zone && !in_array($this->new_zone, $this->intervention_zones)) {
            $this->intervention_zones[] = $this->new_zone;
            $this->new_zone = '';
        }
    }

    public function removeZone(int $index): void
    {
        unset($this->intervention_zones[$index]);
        $this->intervention_zones = array_values($this->intervention_zones);
    }

    public function edit(int $id): void
    {
        $this->resetFields();
        $project = Project::findOrFail($id);
        $this->projectId = $project->id;
        $this->title = $project->title;
        $this->project_number = $project->project_number;
        $this->category_id = (int) $project->category_id;
        $this->amount_ht = (float) $project->amount_ht;
        $this->amount_ttc = (float) $project->amount_ttc;
        $this->description = $project->description;
        $this->objectives = $project->objectives;
        $this->start_date = $project->start_date->format('Y-m-d');
        $this->end_date = $project->end_date->format('Y-m-d');
        $this->partner_id = $project->partner_id;
        $this->status = $project->status;
        $this->intervention_zones = $project->intervention_zones ?? [];
        $this->existingThumbnail = $project->thumbnail;
        $this->existingGallery = $project->gallery ?? [];
        $this->isEdit = true;

        $this->dispatch('openProjectModal');
    }

    public function save(): void
    {
        $this->validate();

        $thumbnailPath = $this->existingThumbnail;
        if ($this->thumbnail) {
            if ($this->existingThumbnail) Storage::disk('public')->delete($this->existingThumbnail);
            $thumbnailPath = app(\App\Support\ImageOptimizer::class)->store($this->thumbnail, 'projects/thumbs', 1000);
        }

        $galleryPaths = $this->existingGallery;
        if ($this->new_gallery) {
            foreach ($this->new_gallery as $photo) {
                $galleryPaths[] = app(\App\Support\ImageOptimizer::class)->store($photo, 'projects/gallery', 1600);
            }
        }

        $data = [
            'title' => $this->title,
            'project_number' => $this->project_number,
            'category_id' => $this->category_id,
            'amount_ht' => $this->amount_ht,
            'amount_ttc' => $this->amount_ttc,
            'description' => $this->description,
            'objectives' => $this->objectives,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'partner_id' => $this->partner_id,
            'status' => $this->status,
            'intervention_zones' => $this->intervention_zones,
            'thumbnail' => $thumbnailPath,
            'gallery' => $galleryPaths,
        ];

        // Slug d'URL stable et unique (colonne ajoutée par la migration add_slug_to_projects_and_job_posts).
        if (\Illuminate\Support\Facades\Schema::hasColumn('projects', 'slug')) {
            $data['slug'] = \App\Support\Slug::stable(Project::class, $this->projectId ?: null, $this->title);
        }

        Project::updateOrCreate(['id' => $this->projectId], $data);

        $this->dispatch('closeProjectModal');
        $this->notify('success', $this->isEdit ? 'Projet mis à jour.' : 'Projet publié avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $project = Project::findOrFail($this->projectId);
        if ($project->thumbnail) Storage::disk('public')->delete($project->thumbnail);
        if ($project->gallery) {
            foreach ($project->gallery as $img) Storage::disk('public')->delete($img);
        }
        $project->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Projet supprimé définitivement.');
    }

    public function render()
    {
        return view('livewire.admin.project-manager', [
            'projects' => Project::with(['partner', 'category'])
                ->where(fn ($q) => $q
                    ->where('title', 'like', "%{$this->search}%")
                    ->orWhere('project_number', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate($this->perPage),
            'categories' => Category::where('type', 'project')->get(),
            'partners' => Partner::all(),
        ])->layout('layouts.admin');
    }
}