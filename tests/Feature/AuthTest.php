<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_registration_creates_client_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'client',
            'company_name' => 'Acme Ltd',
        ]);

        $response->assertRedirect('/requests');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('clients', ['company_name' => 'Acme Ltd']);
    }

    public function test_supplier_registration_needs_no_company(): void
    {
        $this->post('/register', [
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'supplier',
        ])->assertRedirect('/requests');

        $this->assertDatabaseCount('clients', 0);
    }

    public function test_client_registration_requires_company_name(): void
    {
        $this->post('/register', [
            'name' => 'Carol',
            'email' => 'carol@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'client',
        ])->assertSessionHasErrors('company_name');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'secret-password']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret-password',
        ])->assertRedirect('/requests');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
