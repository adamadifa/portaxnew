<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_permissions_index_page_can_be_rendered(): void
    {
        $group = PermissionGroup::create(['name' => 'Data Master']);
        Permission::create([
            'name' => 'salesman.index',
            'guard_name' => 'web',
            'id_permission_group' => $group->id,
        ]);

        $response = $this
            ->actingAs($this->user)
            ->get(route('permissions.index'));

        $response->assertOk()
            ->assertSee('Daftar Hak Akses')
            ->assertSee('salesman.index');
    }

    public function test_new_permission_can_be_created(): void
    {
        $group = PermissionGroup::create(['name' => 'Data Master']);

        $response = $this
            ->actingAs($this->user)
            ->post(route('permissions.store'), [
                'name' => 'pelanggan.create',
                'id_permission_group' => $group->id,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('permissions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('permissions', [
            'name' => 'pelanggan.create',
            'id_permission_group' => $group->id,
            'guard_name' => 'web',
        ]);
    }

    public function test_permission_can_be_updated(): void
    {
        $group1 = PermissionGroup::create(['name' => 'Gudang']);
        $group2 = PermissionGroup::create(['name' => 'Marketing']);

        $perm = Permission::create([
            'name' => 'surat-jalan.index',
            'guard_name' => 'web',
            'id_permission_group' => $group1->id,
        ]);

        $response = $this
            ->actingAs($this->user)
            ->put(route('permissions.update', $perm), [
                'name' => 'surat-jalan.view',
                'id_permission_group' => $group2->id,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('permissions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('permissions', [
            'id' => $perm->id,
            'name' => 'surat-jalan.view',
            'id_permission_group' => $group2->id,
        ]);
    }

    public function test_permission_can_be_deleted(): void
    {
        $group = PermissionGroup::create(['name' => 'Gudang']);
        $perm = Permission::create([
            'name' => 'unused.permission',
            'guard_name' => 'web',
            'id_permission_group' => $group->id,
        ]);

        $response = $this
            ->actingAs($this->user)
            ->delete(route('permissions.destroy', $perm));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('permissions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('permissions', [
            'id' => $perm->id,
        ]);
    }
}
