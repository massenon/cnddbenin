<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\FaqManager;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Gestion admin de la FAQ et rendu public. */
class FaqAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_create_validates_then_saves(): void
    {
        Livewire::actingAs($this->admin())->test(FaqManager::class)
            ->set('question', 'ab')->set('answer', '')->call('save')
            ->assertHasErrors(['question', 'answer'])
            ->set('question', 'Comment devenir volontaire ?')->set('answer', 'Écrivez-nous via le formulaire de contact.')
            ->call('save')->assertHasNoErrors()->assertDispatched('notify');

        $this->assertDatabaseHas('faqs', ['question' => 'Comment devenir volontaire ?', 'is_active' => 1]);
    }

    public function test_edit_toggle_and_delete(): void
    {
        $faq = Faq::create(['question' => 'Où êtes-vous ?', 'answer' => 'À Cotonou.', 'order' => 1, 'is_active' => true]);

        Livewire::actingAs($this->admin())->test(FaqManager::class)
            ->call('edit', $faq->id)->assertSet('question', 'Où êtes-vous ?')
            ->set('answer', 'À Cotonou et Parakou.')->call('save')
            ->call('toggle', $faq->id)
            ->call('confirmDelete', $faq->id)->assertDispatched('showDeleteModal')
            ->call('delete')->assertDispatched('hideDeleteModal');

        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }

    public function test_hidden_questions_are_not_shown_publicly(): void
    {
        Faq::create(['question' => 'Question visible', 'answer' => 'Oui.', 'order' => 1, 'is_active' => true]);
        Faq::create(['question' => 'Question masquée', 'answer' => 'Non.', 'order' => 2, 'is_active' => false]);

        $this->get('/foire-aux-questions')->assertOk()->assertSee('Question visible')->assertDontSee('Question masquée');
    }

    public function test_sort_is_restricted_to_the_whitelist_and_cannot_be_forged(): void
    {
        Livewire::actingAs($this->admin())->test(FaqManager::class)
            ->call('sortBy', 'password; drop table users')->assertSet('sortField', 'order')
            ->call('sortBy', 'question')->assertSet('sortField', 'question');
    }

    public function test_per_page_is_clamped_to_allowed_values(): void
    {
        Livewire::actingAs($this->admin())->test(FaqManager::class)
            ->set('perPage', 100000)->assertSet('perPage', 10);
    }
}
