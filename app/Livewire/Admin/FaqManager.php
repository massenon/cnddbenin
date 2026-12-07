<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Faq;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Foire aux questions du site public (page /foire-aux-questions).
 */
#[Title('Foire aux questions - CNDD ONG')]
#[Layout('layouts.admin')]
class FaqManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'faqId';

    protected $paginationTheme = 'bootstrap';

    /** Colonnes triables (liste blanche utilisée par sortBy()). */
    protected array $sortableFields = ['order', 'question', 'created_at'];

    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'order';
    #[Locked] public string $sortDirection = 'asc';

    // Formulaire
    public ?int $faqId = null;
    public string $question = '';
    public string $answer = '';
    public int $order = 0;
    public bool $is_active = true;
    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'question' => 'required|string|min:5|max:255',
            'answer' => 'required|string|min:5|max:5000',
            'order' => 'required|integer|min:0|max:9999',
            'is_active' => 'boolean',
        ];
    }

    protected function messages(): array
    {
        return [
            'question.required' => 'La question est obligatoire.',
            'answer.required' => 'La réponse est obligatoire.',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['faqId', 'question', 'answer', 'order', 'is_active', 'isEdit']);
        $this->resetErrorBag();
    }

    public function create(): void
    {
        $this->resetFields();
        // Nouvelle question : placée à la suite des autres.
        $this->order = (int) Faq::max('order') + 1;
    }

    public function edit(int $id): void
    {
        $this->resetFields();
        $faq = Faq::findOrFail($id);
        $this->faqId = $faq->id;
        $this->question = (string) $faq->question;
        $this->answer = (string) $faq->answer;
        $this->order = (int) $faq->order;
        $this->is_active = (bool) $faq->is_active;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        Faq::updateOrCreate(['id' => $this->faqId], [
            'question' => trim($data['question']),
            // Texte brut : la page publique l'échappe à l'affichage.
            'answer' => trim($data['answer']),
            'order' => $data['order'],
            'is_active' => $data['is_active'],
        ]);

        $this->notifySuccess($this->isEdit ? 'Question mise à jour.' : 'Question ajoutée.');
        $this->resetFields();
    }

    public function toggle(int $id): void
    {
        $faq = Faq::findOrFail($id);
        $faq->update(['is_active' => !$faq->is_active]);
        $this->notifySuccess($faq->is_active ? 'Question publiée.' : 'Question masquée du site.');
    }

    public function delete(): void
    {
        Faq::findOrFail($this->faqId)->delete();

        $this->dispatch('hideDeleteModal');
        $this->notifySuccess('Question supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        $term = trim($this->search);

        return view('livewire.admin.faq-manager', [
            'faqs' => Faq::query()
                ->when($term !== '', fn ($q) => $q->where(fn ($w) => $w
                    ->where('question', 'like', "%{$term}%")
                    ->orWhere('answer', 'like', "%{$term}%")))
                ->orderBy($this->sortField, $this->sortDirection)
                ->orderBy('id')
                ->paginate($this->perPage),
        ])->layout('layouts.admin');
    }
}
