<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TokenApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table): void {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('EmployeeTbl', function (Blueprint $table): void {
            $table->increments('empid');
        });

        User::query()->create([
            'name' => 'Test User',
            'email' => 'user@example.test',
            'password' => Hash::make('correct-password'),
        ]);
    }

    public function test_user_can_request_a_token_and_use_it_for_the_employee_api(): void
    {
        $response = $this->postJson('/api/token', [
            'email' => 'user@example.test',
            'password' => 'correct-password',
        ])->assertOk()
            ->assertJsonPath('token_type', 'Bearer');

        $token = $response->json('access_token');

        $this->withToken($token)
            ->getJson('/api/employees')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data', []);
    }

    public function test_invalid_password_does_not_issue_a_token(): void
    {
        $this->postJson('/api/token', [
            'email' => 'user@example.test',
            'password' => 'wrong-password',
        ])->assertUnauthorized()
            ->assertJsonPath('message', 'Invalid credentials.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
