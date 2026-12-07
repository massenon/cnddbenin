<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\UserManager;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Comptes et rôles : règles de sécurité de l'administration des utilisateurs. */
class UserManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_open_the_component(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);

        Livewire::actingAs($manager)->test(UserManager::class)->assertForbidden();
    }

    public function test_admin_creates_a_user_with_a_hashed_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(UserManager::class)
            ->set('name', 'Nouvelle Recrue')->set('email', 'Recrue@Exemple.org')->set('role', 'manager')
            ->set('password', 'court')->call('save')->assertHasErrors('password')
            ->set('password', 'MotDePasse-2026')->call('save')->assertHasNoErrors();

        $user = User::where('email', 'recrue@exemple.org')->firstOrFail();
        $this->assertSame('manager', $user->role);
        $this->assertNotSame('MotDePasse-2026', $user->password);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('MotDePasse-2026', $user->password));
    }

    public function test_role_must_be_one_of_the_known_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(UserManager::class)
            ->set('name', 'X Y')->set('email', 'x@y.org')->set('role', 'superuser')->set('password', 'MotDePasse-2026')
            ->call('save')->assertHasErrors('role');
    }

    public function test_admin_cannot_demote_suspend_or_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(UserManager::class)
            ->call('edit', $admin->id)->set('role', 'staff')->call('save')->assertHasErrors('role')
            ->call('toggleStatus', $admin->id)->assertDispatched('notify')
            ->call('confirmDelete', $admin->id)->call('delete');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin', 'status' => 1]);
    }

    public function test_user_changes_are_written_to_the_audit_log_without_the_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $user = User::factory()->create(['role' => 'staff']);
        $user->update(['role' => 'manager', 'password' => 'Autre-mot-de-passe-1']);

        $log = AuditLog::where('model', User::class)->where('model_id', $user->id)->where('action', 'update')->latest('id')->firstOrFail();

        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame('manager', $log->new_values['role']);
        $this->assertSame('staff', $log->old_values['role']);
        $this->assertSame('[masqué]', $log->new_values['password']);
        $this->assertStringNotContainsString('Autre-mot-de-passe-1', json_encode($log->new_values));
    }

    public function test_deletion_is_audited(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $user = User::factory()->create();
        $user->delete();

        $this->assertDatabaseHas('audit_logs', ['model' => User::class, 'model_id' => $user->id, 'action' => 'delete']);
    }
}
