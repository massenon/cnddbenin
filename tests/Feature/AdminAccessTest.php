<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Accès à l'admin : authentification, matrice des rôles, verrouillage de session. */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, bool $active = true): User
    {
        return User::factory()->create(['role' => $role, 'status' => $active]);
    }

    public function test_admin_root_redirects(): void
    {
        $this->get('/admin')->assertRedirect('/admin/tableau-de-bord');
    }

    public function test_guest_is_redirected_to_login_on_every_protected_area(): void
    {
        foreach (['/admin/tableau-de-bord', '/admin/rh/personnel', '/admin/utilisateurs', '/admin/site/faq', '/admin/parametres-generaux'] as $uri) {
            $this->get($uri)->assertRedirect(route('admin.login'));
        }
    }

    public function test_login_page_is_reachable_and_not_indexable(): void
    {
        $this->get('/admin/connexion')->assertOk()->assertSee('noindex', false);
    }

    /** @return array<string, array{string, string, int}> */
    public static function roleMatrix(): array
    {
        return [
            'admin → utilisateurs' => ['admin', '/admin/utilisateurs', 200],
            'admin → journal' => ['admin', '/admin/journal-audit', 200],
            'admin → paramètres' => ['admin', '/admin/parametres-generaux', 200],
            'manager → personnel' => ['manager', '/admin/rh/personnel', 200],
            'manager → utilisateurs' => ['manager', '/admin/utilisateurs', 403],
            'manager → paramètres' => ['manager', '/admin/parametres-generaux', 403],
            'staff → personnel' => ['staff', '/admin/rh/personnel', 403],
            'staff → candidats' => ['staff', '/admin/recrutement/candidats', 403],
            'staff → dons' => ['staff', '/admin/comm/donations', 403],
            'staff → actualités' => ['staff', '/admin/comm/actualites-blog', 200],
            'staff → faq' => ['staff', '/admin/site/faq', 200],
            'volunteer_lead → utilisateurs' => ['volunteer_lead', '/admin/utilisateurs', 403],
        ];
    }

    #[DataProvider('roleMatrix')]
    public function test_role_matrix(string $role, string $uri, int $expected): void
    {
        $this->actingAs($this->user($role))->get($uri)->assertStatus($expected);
    }

    public function test_suspended_account_is_refused_on_role_protected_routes(): void
    {
        $this->actingAs($this->user('manager', active: false))->get('/admin/rh/personnel')->assertForbidden();
    }

    public function test_sidebar_only_shows_modules_the_role_can_open(): void
    {
        $staff = $this->actingAs($this->user('staff'))->get('/admin/tableau-de-bord')->assertOk();
        $staff->assertDontSee(route('admin.users.index'), false);
        $staff->assertDontSee(route('admin.staff.index'), false);

        $admin = $this->actingAs($this->user('admin'))->get('/admin/tableau-de-bord')->assertOk();
        $admin->assertSee(route('admin.users.index'), false);
        $admin->assertSee(route('admin.staff.index'), false);
    }

    public function test_locked_session_is_sent_to_the_lock_screen_until_unlocked(): void
    {
        $this->actingAs($this->user('admin'))
            ->withSession(['locked' => true])
            ->get('/admin/tableau-de-bord')
            ->assertRedirect(route('admin.lock'));
    }

    public function test_session_locks_itself_after_inactivity(): void
    {
        config(['admin.lock_after_minutes' => 30]);

        $this->actingAs($this->user('admin'))
            ->withSession(['last_activity' => time() - 31 * 60])
            ->get('/admin/tableau-de-bord')
            ->assertRedirect(route('admin.lock'));
    }

    public function test_lock_screen_unlocks_with_the_right_password_only(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'password' => 'Secret-pass-2026']);

        \Livewire\Livewire::actingAs($user)->test(\App\Livewire\Auth\LockScreen::class)
            ->set('password', 'mauvais')->call('unlock')->assertHasErrors('password')
            ->set('password', 'Secret-pass-2026')->call('unlock')->assertHasNoErrors();

        $this->assertFalse(session()->has('locked'));
    }

    public function test_private_files_require_authentication(): void
    {
        $this->get('/admin/fichiers-prives/cvs/exemple.pdf')->assertRedirect(route('admin.login'));
    }
}
