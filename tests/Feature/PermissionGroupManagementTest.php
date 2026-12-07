<?php

namespace Tests\Feature;

use App\Models\PermissionGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionGroupManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_permission_groups_index_page_can_be_rendered(): void
    {
        PermissionGroup::create(['name' => 'Data Master']);

        $response = $this
            ->actingAs($this->user)
            ->get(route('permission-groups.index'));

        $response->assertOk()
            ->assertSee('Kelompok Izin')
            ->assertSee('Data Master');
    }

    public function test_new_permission_group_can_be_created(): void
    {
        $response = $this
            ->actingAs($this->user)
            ->post(route('permission-groups.store'), [
                'name' => 'Human Resources',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('permission-groups.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('permission_groups', [
            'name' => 'Human Resources',
        ]);
    }

    public function test_permission_group_can_be_updated(): void
    {
        $group = PermissionGroup::create(['name' => 'General Affairs']);

        $response = $this
            ->actingAs($this->user)
            ->put(route('permission-groups.update', $group), [
                'name' => 'General Affair & Maintenance',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('permission-groups.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('permission_groups', [
            'id' => $group->id,
            'name' => 'General Affair & Maintenance',
        ]);
    }

    public function test_permission_group_can_be_deleted(): void
    {
        $group = PermissionGroup::create(['name' => 'Unused Group']);

        $response = $this
            ->actingAs($this->user)
            ->delete(route('permission-groups.destroy', $group));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('permission-groups.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('permission_groups', [
            'id' => $group->id,
        ]);
    }
}
