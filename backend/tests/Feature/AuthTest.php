<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_and_login()
    {
        $resp = $this->postJson('/api/auth/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $resp->assertStatus(201)->assertJson(['success' => true]);

        $login = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $login->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_logout()
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $token = $user->createToken('test')->plainTextToken;

        $resp = $this->withHeaders(['Authorization' => 'Bearer ' . $token])->postJson('/api/auth/logout');
        $resp->assertStatus(200)->assertJson(['success' => true]);
    }
}
