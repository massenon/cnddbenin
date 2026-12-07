<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\PhotoGallery;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Médiathèque photos')]
class Gallery extends Component
{
    use WithPagination;

    private const PER_PAGE = 12;

    public function render()
    {
        // Toutes les images des galeries publiques, puis pagination (12 par page) pour alléger le HTML et les requêtes d'images.
        $all = PhotoGallery::where('is_public', true)
            ->latest()
            ->get()
            ->pluck('images')
            ->flatten()
            ->values();

        $page = max(1, $this->getPage());
        $allImages = new LengthAwarePaginator(
            $all->forPage($page, self::PER_PAGE)->values(),
            $all->count(),
            self::PER_PAGE,
            $page,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        return view('livewire.front.gallery', compact('allImages'));
    }
}
