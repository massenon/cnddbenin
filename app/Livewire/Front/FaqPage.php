<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\Faq;
use App\Support\Seo;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Questions fréquentes (FAQ)')]
class FaqPage extends Component
{
    public function render()
    {
        $faqs = Faq::where('is_active', true)->orderBy('order')->get();

        if ($faqs->isNotEmpty()) {
            app(Seo::class)->schema([
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => (string) $faq->question,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => Seo::excerpt((string) $faq->answer, 1000),
                    ],
                ])->values()->all(),
            ]);
        }

        return view('livewire.front.faq-page', [
            'faqs' => $faqs
        ]);
    }
}