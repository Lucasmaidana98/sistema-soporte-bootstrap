<?php

namespace Tests\Unit;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_can_be_created(): void
    {
        $role = Role::create([
            'name' => 'admin',
            'description' => 'Administrator role',
            'active' => true,
        ]);

        $this->assertInstanceOf(Role::class, $role);
        $this->assertEquals('admin', $role->name);
        $this->assertEquals('Administrator role', $role->description);
        $this->assertTrue($role->active);
    }

    public function test_role_name_is_unique(): void
    {
        Role::create([
            'name' => 'admin',
            'description' => 'Administrator role',
            'active' => true,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Role::create([
            'name' => 'admin',
            'description' => 'Another admin role',
            'active' => true,
        ]);
    }

    public function test_role_has_default_active_true(): void
    {
        $role = new Role();
        $this->assertTrue($role->active);
    }

    public function test_active_scope_filters_active_roles(): void
    {
        Role::create(['name' => 'active-role', 'active' => true]);
        Role::create(['name' => 'inactive-role', 'active' => false]);

        $activeRoles = Role::active()->get();

        $this->assertCount(1, $activeRoles);
        $this->assertEquals('active-role', $activeRoles->first()->name);
    }

    public function test_role_belongs_to_many_users(): void
    {
        $role = Role::create(['name' => 'admin', 'active' => true]);
        $user = User::factory()->create();

        $role->users()->attach($user->id);

        $this->assertTrue($role->users->contains($user));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $role->users);
    }

    public function test_role_fillable_attributes(): void
    {
        $role = new Role();
        $expected = ['name', 'description', 'active'];
        
        $this->assertEquals($expected, $role->getFillable());
    }

    public function test_role_casts_active_to_boolean(): void
    {
        $role = Role::create([
            'name' => 'test-role',
            'active' => '1'
        ]);

        $this->assertIsBool($role->active);
        $this->assertTrue($role->active);
    }
}
