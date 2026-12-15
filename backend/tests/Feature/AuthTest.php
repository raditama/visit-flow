<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'Test Sales',
            'email' => 'sales@test.com',
            'password' => 'password123',
            'role' => 'SALES',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'sales@test.com',
            'password' => 'password123',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Login berhasil.')
            ->assertJsonPath('data.user.id', $user->id);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::create([
            'name' => 'Test Sales',
            'email' => 'sales@test.com',
            'password' => 'password123',
            'role' => 'SALES',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'sales@test.com',
            'password' => 'wrongpassword',
        ]);

        $response
            ->assertUnauthorized()
            ->assertJsonPath(
                'message',
                'Email atau password salah.'
            );
    }
}
