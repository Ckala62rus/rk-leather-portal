<?php

namespace Tests\Feature;

use App\Contracts\LdapServiceInterface;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Tests\TestCase;

/**
 * Feature тесты для API авторизации
 * 
 * Тестирует HTTP endpoints для авторизации через Active Directory
 */
class AuthApiTest extends TestCase
{
    use RefreshDatabase;
    use MockeryPHPUnitIntegration;

    /**
     * Тест авторизации через LDAP
     * 
     * @return void
     */
    public function test_can_login_with_ldap(): void
    {

        $ldapUser = Mockery::mock(LdapUser::class);
        $user = User::factory()->create();

        $ldapService = Mockery::mock(LdapServiceInterface::class);
        $ldapService
            ->shouldReceive('authenticate')
            ->once()
            ->with(Mockery::on(fn ($dto) => $dto->username === 'testuser' && $dto->password === 'Test123!'))
            ->andReturn($ldapUser);
        $ldapService
            ->shouldReceive('syncUser')
            ->once()
            ->with($ldapUser)
            ->andReturn($user);

        $this->app->instance(LdapServiceInterface::class, $ldapService);


        $response = $this->postJson('/api/auth/login', [
            'username' => 'testuser',
            'password' => 'Test123!',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'user',
                    'access_token'
                ]
            ]);
    }

    /**
     * Тест получения информации о текущем пользователе
     * 
     * @return void
     */
    public function test_can_get_current_user(): void
    {
        $user = \App\Models\User::factory()->create();
        
        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/auth/me');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'user'
                ]
            ]);
    }
}
