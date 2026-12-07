<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\PhotoGallery;
use App\Models\Workshop;
use App\Models\MissionOrder;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Albums photo - CNDD ONG')]
#[Layout('layouts.admin')]
class GalleryManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'galleryId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Formulaire
    public ?int $galleryId = null;
    public string $title = '';
    public ?string $galleryable_type = null;
    public ?int $galleryable_id = null;
    public bool $is_public = true;

    // Médias
    public $new_images = []; // Upload temporaire
    #[Locked] public array $existing_images = []; // Chemins en base (verrouillé : le client ne peut pas les modifier)
    #[Locked] public array $removed_images = [];  // Retirés dans le formulaire, supprimés du disque à l'enregistrement

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:150',
            // Liste blanche : seuls les modèles auxquels une galerie peut être rattachée.
            'galleryable_type' => ['nullable', Rule::in(array_keys($this->galleryableTypes()))],
            'galleryable_id' => ['nullable', 'integer'],
            'new_images.*' => 'image|max:3072', // 3Mo max par photo
            'is_public' => 'boolean',
        ];
    }

    /** @return array<class-string, string> */
    protected function galleryableTypes(): array
    {
        return [Workshop::class => 'Atelier', MissionOrder::class => 'Mission'];
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'galleryable_type', 'galleryable_id', 'new_images', 'existing_images', 'removed_images', 'galleryId', 'isEdit', 'is_public']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $gallery = PhotoGallery::findOrFail($id);
        $this->galleryId = $gallery->id;
        $this->title = $gallery->title;
        $this->galleryable_type = $gallery->galleryable_type;
        $this->galleryable_id = $gallery->galleryable_id;
        $this->existing_images = $gallery->images ?? [];
        $this->is_public = (bool) $gallery->is_public;
        $this->isEdit = true;
    }

    /** Retire une photo du formulaire ; le fichier n'est supprimé qu'à l'enregistrement (l'annulation reste possible). */
    public function removeImage(int $index): void
    {
        if (!isset($this->existing_images[$index])) {
            return;
        }

        $this->removed_images[] = $this->existing_images[$index];
        unset($this->existing_images[$index]);
        $this->existing_images = array_values($this->existing_images);
    }

    public function save(): void
    {
        $this->validate();

        // Seules les photos réellement rattachées à cet album sont conservées.
        $current = $this->galleryId ? (PhotoGallery::findOrFail($this->galleryId)->images ?? []) : [];
        $allImages = array_values(array_intersect($this->existing_images, $current));
        foreach (array_intersect($this->removed_images, $current) as $gone) {
            Storage::disk('public')->delete($gone);
        }
        if ($this->new_images) {
            foreach ($this->new_images as $img) {
                $allImages[] = app(\App\Support\ImageOptimizer::class)->store($img, 'galleries', 1600);
            }
        }

        PhotoGallery::updateOrCreate(['id' => $this->galleryId], [
            'title' => $this->title,
            'slug' => \App\Support\Slug::stable(PhotoGallery::class, $this->galleryId ?: null, $this->title),
            'galleryable_type' => $this->galleryable_type ?: null,
            'galleryable_id' => $this->galleryable_id ?: null,
            'images' => $allImages,
            'is_public' => $this->is_public,
        ]);

        $this->notify('success', $this->isEdit ? 'Album mis à jour.' : 'Album photo créé avec succès.');

        $this->resetFields();
    }


    public function delete(): void
    {
        $gallery = PhotoGallery::findOrFail($this->galleryId);
        foreach ($gallery->images as $img) Storage::disk('public')->delete($img);
        $gallery->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Album supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.gallery-manager', [
            'galleries' => PhotoGallery::where('title', 'like', "%{$this->search}%")->latest()->paginate($this->perPage),
            'workshops' => Workshop::latest()->get(),
            'missions' => MissionOrder::latest()->get(),
        ])->layout('layouts.admin');
    }
}