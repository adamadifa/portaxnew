<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_roles_index_page_can_be_rendered(): void
    {
        Role::create(['name' => 'manager', 'guard_name' => 'web']);

        $response = $this
            ->actingAs($this->user)
            ->get(route('roles.index'));

        $response->assertOk()
            ->assertSee('Roles &amp; Hak Akses', false)
            ->assertSee('manager');
    }

    public function test_new_role_can_be_created(): void
    {
        $response = $this
            ->actingAs($this->user)
            ->post(route('roles.store'), [
                'name' => 'staff-gudang',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('roles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('roles', [
            'name' => 'staff-gudang',
            'guard_name' => 'web',
        ]);
    }

    public function test_role_can_be_updated(): void
    {
        $role = Role::create(['name' => 'supervisor', 'guard_name' => 'web']);

        $response = $this
            ->actingAs($this->user)
            ->put(route('roles.update', $role), [
                'name' => 'senior-supervisor',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('roles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'senior-supervisor',
        ]);
    }

    public function test_role_can_be_deleted(): void
    {
        $role = Role::create(['name' => 'temporary-role', 'guard_name' => 'web']);

        $response = $this
            ->actingAs($this->user)
            ->delete(route('roles.destroy', $role));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('roles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('roles', [
            'id' => $role->id,
        ]);
    }

    public function test_role_permissions_setup_page_can_be_rendered(): void
    {
        $role = Role::create(['name' => 'sales-manager', 'guard_name' => 'web']);
        $group = PermissionGroup::create(['name' => 'Marketing']);
        $perm = Permission::create([
            'name' => 'penjualan.index',
            'guard_name' => 'web',
            'id_permission_group' => $group->id,
        ]);

        $response = $this
            ->actingAs($this->user)
            ->get(route('roles.create-permission', $role));

        $response->assertOk()
            ->assertSee('Set Hak Akses:')
            ->assertSee('Marketing');
    }

    public function test_role_permissions_can_be_synced(): void
    {
        $role = Role::create(['name' => 'finance-officer', 'guard_name' => 'web']);
        $group = PermissionGroup::create(['name' => 'Keuangan']);
        $perm1 = Permission::create(['name' => 'kas-besar.index', 'guard_name' => 'web', 'id_permission_group' => $group->id]);
        $perm2 = Permission::create(['name' => 'kas-kecil.index', 'guard_name' => 'web', 'id_permission_group' => $group->id]);

        $response = $this
            ->actingAs($this->user)
            ->post(route('roles.store-permission', $role), [
                'permission' => ['kas-besar.index'],
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('roles.create-permission', $role))
            ->assertSessionHas('success');

        $role->refresh();
        $this->assertTrue($role->hasPermissionTo('kas-besar.index'));
        $this->assertFalse($role->hasPermissionTo('kas-kecil.index'));
    }
}
