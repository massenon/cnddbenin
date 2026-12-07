<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Front\NewsletterForm;
use App\Models\Newsletter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

/** Formulaires publics : validation, anti-spam (honeypot, limitation), neutralité des réponses. */
class PublicFormsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('newsletter|127.0.0.1');
    }

    public function test_newsletter_requires_a_valid_email(): void
    {
        Livewire::test(NewsletterForm::class)->set('email', 'pas-un-email')->call('subscribe')->assertHasErrors('email');
    }

    public function test_newsletter_subscribes_once_and_stores_an_unsubscribe_token(): void
    {
        Livewire::test(NewsletterForm::class)->set('email', 'Lecteur@Exemple.org')->call('subscribe')->assertHasNoErrors();
        Livewire::test(NewsletterForm::class)->set('email', 'lecteur@exemple.org')->call('subscribe')->assertHasNoErrors();

        $this->assertSame(1, Newsletter::where('email', 'lecteur@exemple.org')->count());
        $this->assertNotEmpty(Newsletter::first()->token);
    }

    public function test_newsletter_answer_is_identical_for_new_and_known_addresses(): void
    {
        $first = Livewire::test(NewsletterForm::class)->set('email', 'a@exemple.org')->call('subscribe')->get('status');
        $second = Livewire::test(NewsletterForm::class)->set('email', 'a@exemple.org')->call('subscribe')->get('status');

        $this->assertNotEmpty($first);
        $this->assertSame($first, $second);
    }

    public function test_honeypot_is_silently_accepted_but_nothing_is_saved(): void
    {
        Livewire::test(NewsletterForm::class)->set('website', 'http://spam.example')->set('email', 'bot@exemple.org')->call('subscribe');

        $this->assertDatabaseMissing('newsletters', ['email' => 'bot@exemple.org']);
    }

    public function test_newsletter_is_rate_limited_per_ip(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Livewire::test(NewsletterForm::class)->set('email', "lecteur$i@exemple.org")->call('subscribe')->assertHasNoErrors();
        }

        Livewire::test(NewsletterForm::class)->set('email', 'lecteur6@exemple.org')->call('subscribe')->assertHasErrors('email');
        $this->assertDatabaseMissing('newsletters', ['email' => 'lecteur6@exemple.org']);
    }

    public function test_unsubscribe_link_must_be_signed(): void
    {
        $subscriber = Newsletter::create(['email' => 'x@exemple.org', 'token' => str_repeat('a', 40), 'is_active' => true]);

        $this->get('/newsletter/desinscription/' . $subscriber->token)->assertForbidden();
        $this->get(\Illuminate\Support\Facades\URL::signedRoute('front.newsletter.unsubscribe', ['token' => $subscriber->token]))->assertOk();
    }
}
