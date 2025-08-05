<?php

namespace Tests\Unit;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_created(): void
    {
        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('John Doe', $user->name);
        $this->assertEquals('john@example.com', $user->email);
    }

    public function test_user_belongs_to_many_roles(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'active' => true]);

        $user->roles()->attach($role->id);

        $this->assertTrue($user->roles->contains($role));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $user->roles);
    }

    public function test_user_has_role_method(): void
    {
        $user = User::factory()->create();
        $adminRole = Role::create(['name' => 'admin', 'active' => true]);
        $inactiveRole = Role::create(['name' => 'inactive', 'active' => false]);

        $user->roles()->attach($adminRole->id);
        $user->roles()->attach($inactiveRole->id);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('inactive'));
        $this->assertFalse($user->hasRole('nonexistent'));
    }

    public function test_user_has_any_role_method(): void
    {
        $user = User::factory()->create();
        $adminRole = Role::create(['name' => 'admin', 'active' => true]);
        $userRole = Role::create(['name' => 'user', 'active' => true]);

        $user->roles()->attach($adminRole->id);

        $this->assertTrue($user->hasAnyRole(['admin', 'moderator']));
        $this->assertTrue($user->hasAnyRole(['user', 'admin']));
        $this->assertFalse($user->hasAnyRole(['moderator', 'guest']));
    }

    public function test_user_can_assign_role(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'active' => true]);

        $this->assertFalse($user->hasRole('admin'));

        $user->assignRole('admin');

        $this->assertTrue($user->hasRole('admin'));
    }

    public function test_user_cannot_assign_inactive_role(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'inactive', 'active' => false]);

        $user->assignRole('inactive');

        $this->assertFalse($user->hasRole('inactive'));
    }

    public function test_user_cannot_assign_duplicate_role(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'active' => true]);

        $user->assignRole('admin');
        $user->assignRole('admin');

        $this->assertCount(1, $user->roles);
    }

    public function test_user_can_remove_role(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'admin', 'active' => true]);
        $user->roles()->attach($role->id);

        $this->assertTrue($user->hasRole('admin'));

        $user->removeRole('admin');

        $this->assertFalse($user->hasRole('admin'));
    }

    public function test_user_fillable_attributes(): void
    {
        $user = new User();
        $expected = ['name', 'email', 'password'];
        
        $this->assertEquals($expected, $user->getFillable());
    }

    public function test_user_hidden_attributes(): void
    {
        $user = new User();
        $expected = ['password', 'remember_token'];
        
        $this->assertEquals($expected, $user->getHidden());
    }
}
