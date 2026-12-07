<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Testimonial;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Storage;

class TestimonialManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'testimonialId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    public ?int $testimonialId = null;
    public string $name = '', $position = '', $content = '';
    public int $rating = 5;
    public bool $is_active = true, $isEdit = false;
    public $photo;
    public ?string $existingPhoto = null;

    protected function rules(): array {
        return [
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'content' => 'required|string|max:500',
            'rating' => 'required|integer|min:1|max:5',
            'photo' => $this->isEdit ? 'nullable|image|max:1024' : 'nullable|image|max:1024',
        ];
    }

    public function resetFields(): void {
        $this->reset(['name', 'position', 'content', 'rating', 'is_active', 'photo', 'existingPhoto', 'testimonialId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void {
        $t = Testimonial::findOrFail($id);
        $this->testimonialId = $t->id;
        $this->name = $t->name;
        $this->position = $t->position;
        $this->content = $t->content;
        $this->rating = $t->rating;
        $this->is_active = (bool)$t->is_active;
        $this->existingPhoto = $t->photo;
        $this->isEdit = true;
    }

    public function save(): void {
        $this->validate();
        $path = $this->existingPhoto;
        if ($this->photo) {
            if ($this->existingPhoto) Storage::disk('public')->delete($this->existingPhoto);
            $path = app(\App\Support\ImageOptimizer::class)->store($this->photo, 'testimonials', 500);
        }

        Testimonial::updateOrCreate(['id' => $this->testimonialId], [
            'name' => $this->name, 'position' => $this->position, 'content' => $this->content,
            'rating' => $this->rating, 'is_active' => $this->is_active, 'photo' => $path
        ]);

        $this->notify('success', $this->isEdit ? 'Avis mis à jour.' : 'Témoignage ajouté.');
        $this->resetFields();
    }


    public function delete(): void {
        $t = Testimonial::findOrFail($this->testimonialId);
        if ($t->photo) Storage::disk('public')->delete($t->photo);
        $t->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Avis supprimé.');
        $this->resetFields();
    }

    public function render() {
        return view('livewire.admin.testimonial-manager', [
            'testimonials' => Testimonial::where('name', 'like', "%{$this->search}%")->latest()->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}