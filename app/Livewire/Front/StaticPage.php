<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Page;
use App\Support\Seo;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class StaticPage extends Component
{
    public Page $page;

    public function mount(string $slug)
    {
        $this->page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    public function render()
    {
        $seo = $this->page->seo ?? [];
        app(Seo::class)->set([
            'title' => ! empty($seo['meta_title']) ? $seo['meta_title'] : $this->page->title,
            'description' => ! empty($seo['meta_description']) ? $seo['meta_description'] : Seo::excerpt($this->page->content, 155),
            'image' => $this->page->banner_image,
        ]);

        return view('livewire.front.static-page')->title($this->page->title);
    }
}