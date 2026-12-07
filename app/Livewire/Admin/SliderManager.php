<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Slider;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion du Slider - CNDD ONG')]
#[Layout('layouts.admin')]
class SliderManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'sliderId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    public ?int $sliderId = null;
    public string $title = '';
    public ?string $subtitle = '';
    public ?string $description = '';
    public ?string $btn1_text = '';
    public ?string $btn1_link = '';
    public ?string $btn2_text = '';
    public ?string $btn2_link = '';
    public int $order = 0;
    public bool $is_active = true;
    
    public $image; 
    public ?string $existingImage = null;
    public bool $isEdit = false;

    // Suppression de 'url' pour permettre les liens internes comme '/contact'
    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:150',
            'subtitle' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:500',
            'btn1_text' => 'nullable|string|max:30',
            'btn1_link' => 'nullable|string', // Changé de 'url' à 'string'
            'btn2_text' => 'nullable|string|max:30',
            'btn2_link' => 'nullable|string', // Changé de 'url' à 'string'
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'image' => $this->isEdit ? 'nullable|image|max:3072' : 'required|image|max:3072',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'subtitle', 'description', 'btn1_text', 'btn1_link', 'btn2_text', 'btn2_link', 'order', 'is_active', 'image', 'existingImage', 'sliderId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetFields();
        $slider = Slider::findOrFail($id);
        $this->sliderId = $slider->id;
        $this->title = $slider->title;
        $this->subtitle = $slider->subtitle;
        $this->description = $slider->description;
        $this->btn1_text = $slider->btn1_text;
        $this->btn1_link = $slider->btn1_link;
        $this->btn2_text = $slider->btn2_text;
        $this->btn2_link = $slider->btn2_link;
        $this->order = $slider->order;
        $this->is_active = (bool)$slider->is_active;
        $this->existingImage = $slider->image;
        $this->isEdit = true;
    }

    public function save(): void
    {
        // Hors du try : une erreur de validation doit s'afficher sous les champs, pas dans un toast.
        $this->validate();

        try {
            $imagePath = $this->existingImage; 
            if ($this->image) { 
                if ($this->existingImage) {
                    Storage::disk('public')->delete($this->existingImage);
                }
                $imagePath = app(\App\Support\ImageOptimizer::class)->store($this->image, 'sliders', 1920); 
            }

                        $data = [
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'description' => $this->description,
                'btn1_text' => $this->btn1_text,
                'btn1_link' => $this->btn1_link,
                'btn2_text' => $this->btn2_text,
                'btn2_link' => $this->btn2_link,
                'order' => (int)$this->order,
                'is_active' => $this->is_active,
                'image' => $imagePath,
            ];

            if ($this->isEdit && $this->sliderId) {
                Slider::find($this->sliderId)->update($data);
                $message = 'Slider mis à jour avec succès.';
            } else {
                Slider::create($data);
                $message = 'Nouveau slider créé avec succès.';
            }

            $this->notify('success', $message);
            $this->resetFields();

        } catch (\Throwable $e) {
            // Le détail technique va dans les logs, jamais dans le navigateur (chemins, SQL, etc.).
            report($e);
            $this->notify('error', "Le slider n'a pas pu être enregistré. Réessayez ou contactez l'administrateur.");
        }
    }


    public function delete(): void
    {
        $slider = Slider::findOrFail($this->sliderId);
        if ($slider->image) Storage::disk('public')->delete($slider->image);
        $slider->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Slider supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.slider-manager', [
            'sliders' => Slider::where('title', 'like', "%{$this->search}%")
                ->orderBy('order', 'asc')
                ->paginate($this->perPage)
        ]);
    }
}