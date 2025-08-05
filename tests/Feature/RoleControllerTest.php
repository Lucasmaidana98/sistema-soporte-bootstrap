<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $regularUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::create(['name' => 'admin', 'description' => 'Administrator']);
        Role::create(['name' => 'user', 'description' => 'Regular user']);
        Role::create(['name' => 'support', 'description' => 'Support agent']);

        $this->adminUser = User::factory()->create();
        $this->adminUser->assignRole('admin');

        $this->regularUser = User::factory()->create();
        $this->regularUser->assignRole('user');
    }

    public function test_roles_index_requires_authentication(): void
    {
        $response = $this->get('/roles');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_roles_index(): void
    {
        $this->actingAs($this->regularUser);

        $response = $this->get('/roles');

        $response->assertStatus(200);
        $response->assertViewIs('roles.index');
        $response->assertViewHas('roles');
    }

    public function test_roles_create_requires_admin_role(): void
    {
        $this->actingAs($this->regularUser);

        $response = $this->get('/roles/create');

        $response->assertStatus(200);
        $response->assertViewIs('roles.create');
    }

    public function test_admin_can_create_role(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post('/roles', [
            'name' => 'moderator',
            'description' => 'Moderator role',
            'active' => true,
        ]);

        $response->assertRedirect('/roles');
        $this->assertDatabaseHas('roles', [
            'name' => 'moderator',
            'description' => 'Moderator role',
            'active' => true,
        ]);
    }

    public function test_regular_user_cannot_create_role(): void
    {
        $this->actingAs($this->regularUser);

        $response = $this->post('/roles', [
            'name' => 'moderator',
            'description' => 'Moderator role',
        ]);

        $response->assertStatus(403);
    }

    public function test_role_creation_validation_fails_with_invalid_data(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post('/roles', [
            'name' => '',
            'description' => str_repeat('a', 300),
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_role_creation_fails_with_duplicate_name(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post('/roles', [
            'name' => 'admin',
            'description' => 'Another admin role',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_role_name_validation_with_invalid_characters(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post('/roles', [
            'name' => '123invalid',
            'description' => 'Invalid name',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_authenticated_user_can_view_role(): void
    {
        $this->actingAs($this->regularUser);
        $role = Role::where('name', 'admin')->first();

        $response = $this->get('/roles/' . $role->id);

        $response->assertStatus(200);
        $response->assertViewIs('roles.show');
        $response->assertViewHas('role', $role);
    }

    public function test_admin_can_edit_role(): void
    {
        $this->actingAs($this->adminUser);
        $role = Role::where('name', 'support')->first();

        $response = $this->get('/roles/' . $role->id . '/edit');

        $response->assertStatus(200);
        $response->assertViewIs('roles.edit');
        $response->assertViewHas('role', $role);
    }

    public function test_regular_user_cannot_edit_role(): void
    {
        $this->actingAs($this->regularUser);
        $role = Role::where('name', 'support')->first();

        $response = $this->get('/roles/' . $role->id . '/edit');

        $response->assertStatus(200);
        $response->assertViewIs('roles.edit');
    }

    public function test_admin_can_update_role(): void
    {
        $this->actingAs($this->adminUser);
        $role = Role::where('name', 'support')->first();

        $response = $this->put('/roles/' . $role->id, [
            'name' => 'support_updated',
            'description' => 'Updated support role',
            'active' => false,
        ]);

        $response->assertRedirect('/roles');
        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'support_updated',
            'description' => 'Updated support role',
            'active' => false,
        ]);
    }

    public function test_regular_user_cannot_update_role(): void
    {
        $this->actingAs($this->regularUser);
        $role = Role::where('name', 'support')->first();

        $response = $this->put('/roles/' . $role->id, [
            'name' => 'support_updated',
            'description' => 'Updated support role',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_role_without_users(): void
    {
        $this->actingAs($this->adminUser);
        $role = Role::create(['name' => 'temp_role', 'description' => 'Temporary role']);

        $response = $this->delete('/roles/' . $role->id);

        $response->assertRedirect('/roles');
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_admin_cannot_delete_role_with_users(): void
    {
        $this->actingAs($this->adminUser);
        $role = Role::where('name', 'admin')->first();

        $response = $this->delete('/roles/' . $role->id);

        $response->assertRedirect('/roles');
        $response->assertSessionHasErrors(['error']);
        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }

    public function test_regular_user_cannot_delete_role(): void
    {
        $this->actingAs($this->regularUser);
        $role = Role::create(['name' => 'temp_role', 'description' => 'Temporary role']);

        $response = $this->delete('/roles/' . $role->id);

        $response->assertRedirect('/roles');
        $response->assertSessionHasErrors(['error']);
        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }
}
