<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// Checks the bugs that were fixed and the change password page
class UserAccountTest extends TestCase
{
    use RefreshDatabase;

    // Helper: create a user with a role and 2FA already enabled
    private function createUser(string $role, string $email): User
    {
        $this->seed();

        $user = User::factory()->create(['email' => $email]);
        $user->two_factor_secret = encrypt('secret');
        $user->two_factor_confirmed_at = now();
        $user->save();
        $user->assignRole($role);

        // Reload the user so default values such as is_active are included
        return $user->fresh();
    }

    // Without roles the command must stop and not save a user
    public function test_create_user_command_needs_roles_first(): void
    {
        $this->artisan('ims:create-user')->assertFailed();

        $this->assertSame(0, User::count());
    }

    // An email typed with capital letters must still work at login
    public function test_first_user_can_login_with_capital_letters_in_email(): void
    {
        $this->seed();

        $this->artisan('ims:create-user')
            ->expectsQuestion('Enter your full name', 'Admin')
            ->expectsQuestion('Enter your email address', 'Admin@Example.com')
            ->expectsQuestion('Enter your password', 'password12345')
            ->expectsQuestion('Confirm your password', 'password12345')
            ->assertSuccessful();

        $this->post('/login', [
            'email' => 'Admin@Example.com',
            'password' => 'password12345',
        ]);

        $this->assertAuthenticated();
    }

    // The same email in capital letters must show an error, not crash
    public function test_duplicate_email_with_capital_letters_is_rejected(): void
    {
        $admin = $this->createUser('Administrator', 'admin@example.com');
        $other = User::factory()->create(['email' => 'other@example.com']);

        $error = ['email' => 'The email has already been taken.'];

        $data = [
            'name' => 'Copy',
            'email' => 'ADMIN@example.com',
            'password' => 'password12345',
            'password_confirmation' => 'password12345',
            'role' => 'Storekeeper',
            'is_active' => 1,
        ];

        $this->actingAs($admin)
            ->withSession(['auth.password_confirmed_at' => time()]);

        // Create page
        $this->post('/users', $data)->assertSessionHasErrors($error);

        // Edit page
        $this->put("/users/{$other->id}", $data)->assertSessionHasErrors($error);
    }

    // A Storekeeper must see the View link in the subcategories list
    public function test_storekeeper_sees_subcategory_view_link(): void
    {
        $user = $this->createUser('Storekeeper', 'store@example.com');
        $category = Category::create(['name' => 'Food', 'is_active' => true]);
        $subcategory = Subcategory::create([
            'category_id' => $category->id,
            'name' => 'Rice',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/subcategories')
            ->assertSee(route('subcategories.show', $subcategory));
    }

    // A user can change their own password
    public function test_user_can_change_password(): void
    {
        $user = $this->createUser('Storekeeper', 'store@example.com');

        $this->actingAs($user)->get('/change-password')->assertOk();

        $this->put('/user/password', [
            'current_password' => 'password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }
}
