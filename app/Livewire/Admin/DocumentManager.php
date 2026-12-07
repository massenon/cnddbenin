<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Document;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Documents - CNDD ONG')]
#[Layout('layouts.admin')]
class DocumentManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'docId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['created_at', 'title'];

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $docId = null;
    public string $title = '';
    public string $type = 'Rapport Annuel';
    public bool $is_public = false;
    public $file;
    public ?string $existingFile = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:200',
            'type' => 'required|string',
            'is_public' => 'boolean',
            'file' => $this->isEdit ? 'nullable|mimes:pdf,jpg,png,docx|max:10240' : 'required|mimes:pdf,jpg,png,docx|max:10240',
        ];
    }


    public function resetFields(): void
    {
        $this->reset(['title', 'type', 'is_public', 'file', 'existingFile', 'docId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openDocModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $doc = Document::findOrFail($id);
        $this->docId = $doc->id;
        $this->title = $doc->title;
        $this->type = $doc->type;
        $this->is_public = (bool) $doc->is_public;
        $this->existingFile = $doc->file_path;
        $this->isEdit = true;

        $this->dispatch('openDocModal');
    }

    public function save(): void
    {
        $this->validate();

        // Un document public (affiché sur /rapports-activites ou /documents-legaux) reste sur le disque public ;
        // un document non public va sur le disque privé et n'est lisible que via la route authentifiée.
        $targetDisk = $this->is_public ? 'public' : 'local';

        $path = $this->existingFile;
        if ($this->file) {
            if ($this->existingFile) \App\Services\PrivateFileStorage::delete($this->existingFile);
            $path = $this->file->store('documents/admin', $targetDisk);
        } elseif ($this->existingFile) {
            // Visibilité modifiée sans nouveau fichier : déplacer le fichier vers le bon disque.
            $currentDisk = \App\Services\PrivateFileStorage::resolveDisk($this->existingFile);
            if ($currentDisk !== null && $currentDisk !== $targetDisk) {
                Storage::disk($targetDisk)->put($this->existingFile, Storage::disk($currentDisk)->get($this->existingFile));
                Storage::disk($currentDisk)->delete($this->existingFile);
            }
        }

        Document::updateOrCreate(['id' => $this->docId], [
            'title' => $this->title,
            'type' => $this->type,
            'is_public' => $this->is_public,
            'file_path' => $path,
        ]);

        $this->dispatch('closeDocModal');
        $this->notify('success', $this->isEdit ? 'Document mis à jour.' : 'Nouveau document archivé avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $doc = Document::findOrFail($this->docId);
        if ($doc->file_path) \App\Services\PrivateFileStorage::delete($doc->file_path);
        $doc->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Le document a été supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.document-manager', [
            'documents' => Document::where(fn ($q) => $q
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('type', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}