<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function userWithRole(UserRole $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->assignRole($role->value);

        return $user;
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_each_role_sees_its_own_dashboard(): void
    {
        foreach (UserRole::cases() as $role) {
            $this->actingAs($this->userWithRole($role))
                ->get('/dashboard')
                ->assertOk()
                ->assertSee($role->label().' Dashboard');
        }
    }

    public function test_user_without_a_role_is_forbidden_from_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_non_admins_cannot_reach_user_management(): void
    {
        foreach ([UserRole::Editor, UserRole::Reporter, UserRole::SubEditor, UserRole::Producer] as $role) {
            $this->actingAs($this->userWithRole($role))
                ->get(route('admin.users.index'))
                ->assertForbidden();
        }
    }

    public function test_admin_can_list_users(): void
    {
        $this->actingAs($this->userWithRole(UserRole::Admin))
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_admin_can_create_a_user_with_a_role(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New Reporter',
            'email' => 'new.reporter@bnmams.test',
            'password' => 'Str0ng-Passw0rd!',
            'password_confirmation' => 'Str0ng-Passw0rd!',
            'role' => UserRole::Reporter->value,
        ])->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'new.reporter@bnmams.test')->firstOrFail();
        $this->assertTrue($created->hasRole(UserRole::Reporter->value));
        $this->assertTrue($created->is_active);
    }

    public function test_admin_can_deactivate_another_user(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);
        $reporter = $this->userWithRole(UserRole::Reporter);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $reporter))
            ->assertSessionHasNoErrors();

        $this->assertFalse($reporter->fresh()->is_active);
    }

    public function test_admin_cannot_deactivate_themselves(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $admin))
            ->assertSessionHasErrors('user');

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_admin_cannot_remove_their_own_admin_role(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => UserRole::Reporter->value,
        ])->assertSessionHasErrors('role');

        $this->assertTrue($admin->fresh()->hasRole(UserRole::Admin->value));
    }

    public function test_deactivated_user_is_logged_out(): void
    {
        $user = $this->userWithRole(UserRole::Reporter, ['is_active' => false]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }
}
